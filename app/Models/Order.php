<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number',
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'postal_code',
        'payment_method',
        'shipping_method',
        'subtotal',
        'shipping_cost',
        'tax',
        'discount',
        'total',
        'tax_amount',
        'platform_fee',
        'status',
        'payment_status',
        'notes',
        'paid_at',
        'tracking_number',
        'shipping_status',
        'discount_amount',
        'coupon_code'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => '<span class="badge badge-pending">PENDING</span>',
            'processing' => '<span class="badge badge-processing">PROCESSING</span>',
            'shipped' => '<span class="badge badge-shipped">SHIPPED</span>',
            'completed' => '<span class="badge badge-completed">COMPLETED</span>',
            'cancelled' => '<span class="badge badge-cancelled">CANCELLED</span>',
            default => '<span class="badge">UNKNOWN</span>',
        };
    }

    public static function generateOrderNumber(): string
    {
        return 'MM-' . str_pad(mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    }
}
