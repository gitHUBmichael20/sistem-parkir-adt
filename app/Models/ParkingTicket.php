<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class ParkingTicket extends Model
{
    protected $fillable = [
        'code',
        'entry_time',
        'exit_time',
        'duration_minutes',
        'total_price',
        'status',
        'payment_method',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'payment_status',
    ];

    protected $casts = [
        'entry_time' => 'datetime',
        'exit_time'  => 'datetime',
    ];

    public static function calculatePrice(int $durationMinutes): int
    {
        $ratePerHour = (int) config('services.parking.rate_per_hour', 2000);
        $maxRate     = (int) config('services.parking.max_rate', 20000);

        if ($durationMinutes <= 0) return $ratePerHour;

        $hours = (int) ceil($durationMinutes / 60);
        $price = $hours * $ratePerHour;

        return min($price, $maxRate);
    }

    public static function generateCode(): string
    {
        do {
            $date   = now()->format('Ymd');
            $random = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 4));
            $code   = "PKR-{$date}-{$random}";
        } while (self::where('code', $code)->exists());

        return $code;
    }

    // Scopes
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }

    public function scopePaid(Builder $query): void
    {
        $query->where('status', 'paid');
    }

    // Helper for live price
    public function getCurrentPriceAttribute(): int
    {
        if ($this->status === 'paid') {
            return $this->total_price ?? 0;
        }

        $durationMinutes = (int) $this->entry_time->diffInMinutes(now());
        return self::calculatePrice($durationMinutes);
    }

    // Generate Midtrans order ID
    public function generateMidtransOrderId(): string
    {
        return 'PARKIR-' . $this->code . '-' . now()->timestamp;
    }
}

