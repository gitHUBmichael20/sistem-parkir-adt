<?php

namespace App\Http\Controllers;

use App\Models\ParkingTicket;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ExitController extends Controller
{
    public function __construct(protected MidtransService $midtrans) {}

    /**
     * Gate exit landing — shows the barcode input screen.
     */
    public function index()
    {
        return view('exit.index');
    }

    /**
     * Lookup ticket and start the payment flow.
     * Called via AJAX from the exit gate screen.
     */
    public function lookup(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $code   = strtoupper(trim($request->code));
        $ticket = ParkingTicket::where('code', $code)->first();

        if (!$ticket) {
            return response()->json(['error' => 'Tiket tidak ditemukan.'], 404);
        }

        if ($ticket->status === 'paid') {
            return response()->json(['error' => 'Tiket ini sudah dibayar.'], 422);
        }

        $exitTime        = now();
        $durationMinutes = (int) $ticket->entry_time->diffInMinutes($exitTime);

        // Allow optional override amount (e.g., for quick fixed-price QRIS)
        $requestedAmount = $request->input('amount');
        if ($requestedAmount !== null) {
            $requestedAmount = (int) $requestedAmount;
            // basic validation: positive and reasonable
            if ($requestedAmount <= 0) {
                return response()->json(['error' => 'Amount tidak valid.'], 422);
            }
            $amount = $requestedAmount;
        } else {
            $amount = ParkingTicket::calculatePrice($durationMinutes);
        }

        // Create QRIS charge
        try {
            $charge = $this->midtrans->createQrisCharge($ticket, $amount);
        } catch (\Exception $e) {
            Log::error('QRIS charge failed', ['error' => $e->getMessage(), 'code' => $code]);
            return response()->json(['error' => 'Gagal membuat QRIS: ' . $e->getMessage()], 500);
        }

        return response()->json([
            'ticket'           => [
                'code'             => $ticket->code,
                'entry_time'       => $ticket->entry_time->format('d/m/Y H:i'),
                'duration_minutes' => $durationMinutes,
                'amount'           => $amount,
                'amount_formatted' => 'Rp ' . number_format($amount, 0, ',', '.'),
            ],
            'payment' => [
                'order_id'    => $charge['order_id'],
                'qr_string'   => $charge['qr_string'],
                'expire_time' => $charge['expire_time'],
            ],
        ]);
    }

    /**
     * Poll payment status.
     * Frontend calls this every 3 seconds.
     */
    public function checkPayment(Request $request)
    {
        $request->validate(['order_id' => 'required|string']);

        $ticket = ParkingTicket::where('midtrans_order_id', $request->order_id)->first();

        if (!$ticket) {
            return response()->json(['error' => 'Transaksi tidak ditemukan.'], 404);
        }

        // If already paid in our DB, return success immediately
        if ($ticket->status === 'paid') {
            return response()->json(['status' => 'paid', 'ticket_code' => $ticket->code]);
        }

        // Check with Midtrans
        try {
            $status = $this->midtrans->checkStatus($request->order_id);
        } catch (\Exception $e) {
            return response()->json(['status' => 'pending', 'message' => $e->getMessage()]);
        }

        $transactionStatus = $status['transaction_status'] ?? 'pending';
        $fraudStatus       = $status['fraud_status'] ?? '';

        if (MidtransService::isSettled($transactionStatus, $fraudStatus)) {
            // Mark ticket as paid
            $exitTime        = now();
            $durationMinutes = (int) $ticket->entry_time->diffInMinutes($exitTime);
            $amount          = ParkingTicket::calculatePrice($durationMinutes);

            $ticket->update([
                'exit_time'              => $exitTime,
                'duration_minutes'       => $durationMinutes,
                'total_price'            => $amount,
                'status'                 => 'paid',
                'payment_method'         => 'qris',
                'midtrans_transaction_id' => $status['transaction_id'] ?? null,
                'payment_status'         => 'settlement',
            ]);

            return response()->json(['status' => 'paid', 'ticket_code' => $ticket->code]);
        }

        if (in_array($transactionStatus, ['expire', 'cancel', 'deny'])) {
            $ticket->update(['payment_status' => $transactionStatus]);
            return response()->json(['status' => $transactionStatus]);
        }

        return response()->json(['status' => 'pending']);
    }

    /**
     * Midtrans webhook notification handler.
     * POST /exit/webhook — Midtrans calls this after payment.
     */
    public function webhook(Request $request)
    {
        $data = $request->all();

        Log::info('Midtrans webhook received', $data);

        // Verify signature
        if (!$this->midtrans->verifyWebhookSignature($data)) {
            Log::warning('Midtrans webhook signature mismatch', $data);
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        $orderId           = $data['order_id'] ?? '';
        $transactionStatus = $data['transaction_status'] ?? '';
        $fraudStatus       = $data['fraud_status'] ?? '';
        $transactionId     = $data['transaction_id'] ?? null;

        $ticket = ParkingTicket::where('midtrans_order_id', $orderId)->first();

        if (!$ticket) {
            return response()->json(['error' => 'Ticket not found'], 404);
        }

        if (MidtransService::isSettled($transactionStatus, $fraudStatus) && $ticket->status !== 'paid') {
            $exitTime        = now();
            $durationMinutes = (int) $ticket->entry_time->diffInMinutes($exitTime);
            $amount          = ParkingTicket::calculatePrice($durationMinutes);

            $ticket->update([
                'exit_time'               => $exitTime,
                'duration_minutes'        => $durationMinutes,
                'total_price'             => $amount,
                'status'                  => 'paid',
                'payment_method'          => 'qris',
                'midtrans_transaction_id' => $transactionId,
                'payment_status'          => 'settlement',
            ]);

            Log::info('Ticket paid via webhook', ['code' => $ticket->code]);
        } elseif (in_array($transactionStatus, ['expire', 'cancel', 'deny'])) {
            $ticket->update(['payment_status' => $transactionStatus]);
        }

        return response()->json(['ok' => true]);
    }
}
