<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_method',
        'shipping_cost',
        'payment_method',
        'payment_status',
        'payment_proof',
        'payment_proof_uploaded_at',
        'status',
        'subtotal',
        'coupon_code',
        'discount_amount',
        'total_amount',
        'notes',
        'tracking_number',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'shipping_cost' => 'integer',
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'total_amount' => 'integer',
            'payment_proof_uploaded_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke pembeli (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke rincian barang yang dipesan (OrderItem).
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Label manusiawi untuk status pesanan.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'processing' => 'Sedang Diproses',
            'shipped' => 'Dalam Pengiriman',
            'completed', 'delivered' => 'Pesanan Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    /**
     * Label manusiawi untuk status pembayaran.
     */
    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'unpaid' => 'Belum Dibayar',
            'paid' => 'Lunas',
            'refunded' => 'Dikembalikan (Refund)',
            default => ucfirst($this->payment_status),
        };
    }

    /**
     * Label manusiawi untuk metode pembayaran.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'manual_bank_transfer' => 'Transfer Bank (BCA / Mandiri)',
            'qris' => 'QRIS (GoPay, OVO, Dana)',
            'cod' => 'Bayar di Tempat (COD)',
            default => ucfirst(str_replace('_', ' ', $this->payment_method)),
        };
    }
}
