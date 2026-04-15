<?php

namespace App\Services;

use App\Models\ParkingTicket;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool   $isProduction;
    protected string $baseUrl;

    public function __construct()
    {
        $this->serverKey = trim((string) config('services.midtrans.server_key'));
        $this->clientKey = trim((string) config('services.midtrans.client_key'));

        // Use FILTER_VALIDATE_BOOLEAN to correctly interpret string 'false' from env files
        $this->isProduction = (bool) filter_var(
            config('services.midtrans.is_production', false),
            FILTER_VALIDATE_BOOLEAN
        );

        $this->baseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Create a QRIS charge for a parking ticket.
     * Returns array with qr_string, order_id, and expire_time.
     */
    public function createQrisCharge(ParkingTicket $ticket, int $amount): array
    {
        // Detect dummy/unconfigured key
        if (empty($this->serverKey) || str_contains($this->serverKey, 'XXXXXXX')) {
            throw new \Exception(
                'MIDTRANS_SERVER_KEY belum dikonfigurasi. ' .
                'Isi dengan Server Key asli dari dashboard.midtrans.com di file .env'
            );
        }

        $orderId = $ticket->generateMidtransOrderId();

        $payload = [
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $amount,
            ],
            'qris' => [
                'acquirer' => 'gopay',
            ],
            'item_details' => [
                [
                    'id'       => $ticket->code,
                    'price'    => $amount,
                    'quantity' => 1,
                    'name'     => 'Parkir ' . $ticket->code,
                ],
            ],
            'customer_details' => [
                'first_name' => 'Pelanggan',
                'last_name'  => 'Parkir',
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->withHeaders(["Accept" => "application/json", "Content-Type" => "application/json"])
            ->post("{$this->baseUrl}/charge", $payload);

        if (!$response->successful()) {
            $body = $response->body();
            Log::error('Midtrans charge failed', [
                'status'   => $response->status(),
                'body'     => $body,
                'order_id' => $orderId,
            ]);

            // Provide a clearer message for authentication issues
            if ($response->status() === 401) {
                throw new \Exception('Unauthorized (401) dari Midtrans: periksa MIDTRANS_SERVER_KEY dan apakah mode sandbox/production sesuai. Response: ' . $body);
            }

            throw new \Exception('Gagal membuat transaksi QRIS: ' . $body);
        }

        $data = $response->json();

        // Save midtrans_order_id to ticket
        $ticket->update([
            'midtrans_order_id' => $orderId,
            'payment_status'    => 'pending',
        ]);

        return [
            'order_id'    => $orderId,
            'qr_string'   => $data['qr_string'] ?? null,
            'expire_time' => $data['expiry_time'] ?? now()->addMinutes(15)->toIso8601String(),
            'raw'         => $data,
        ];
    }

    /**
     * Check transaction status from Midtrans.
     */
    public function checkStatus(string $orderId): array
    {
        $response = Http::withBasicAuth($this->serverKey, '')
            ->get("{$this->baseUrl}/{$orderId}/status");

        if (!$response->successful()) {
            throw new \Exception('Gagal mengecek status transaksi');
        }

        return $response->json();
    }

    /**
     * Verify webhook signature from Midtrans.
     */
    public function verifyWebhookSignature(array $data): bool
    {
        $orderId           = $data['order_id'] ?? '';
        $statusCode        = $data['status_code'] ?? '';
        $grossAmount       = $data['gross_amount'] ?? '';
        $receivedSignature = $data['signature_key'] ?? '';

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expectedSignature, $receivedSignature);
    }

    /**
     * Determine if a Midtrans transaction status means "paid/settled".
     */
    public static function isSettled(string $transactionStatus, string $fraudStatus = ''): bool
    {
        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
            return true;
        }

        return $transactionStatus === 'settlement';
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }
}
