<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'type',
        'value',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'min_purchase' => 'integer',
            'max_discount' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Validasi apakah kupon dapat digunakan untuk subtotal tertentu.
     */
    public function validateForSubtotal(int $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'Kode kupon ini sedang tidak aktif.';
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            return 'Kode kupon ini belum mulai berlaku.';
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return 'Kode kupon ini sudah kedaluwarsa.';
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'Kuota penggunaan kode kupon ini sudah habis.';
        }

        if ($subtotal < $this->min_purchase) {
            return 'Minimal belanja untuk kupon ini adalah Rp '.number_format($this->min_purchase, 0, ',', '.').'.';
        }

        return null;
    }

    /**
     * Hitung nominal potongan harga (IDR) berdasarkan subtotal.
     */
    public function calculateDiscount(int $subtotal): int
    {
        if ($this->type === 'percentage') {
            $discount = (int) floor(($subtotal * $this->value) / 100);
            if ($this->max_discount !== null) {
                $discount = min($discount, $this->max_discount);
            }
        } else {
            $discount = (int) $this->value;
        }

        return max(0, min($discount, $subtotal));
    }
}
