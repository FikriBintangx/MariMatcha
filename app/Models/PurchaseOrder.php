<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'supplier_id',
        'order_number',
        'status',
        'expected_delivery_date',
        'subtotal',
        'tax',
        'shipping_estimate',
        'total_amount',
        'notes'
    ];

    protected $casts = [
        'expected_delivery_date' => 'datetime',
        'order_date' => 'datetime',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public static function generatePONumber()
    {
        $last = self::latest()->first();
        if (!$last)
            return 'PO-0001';
        $num = intval(substr($last->order_number, 3)) + 1;
        return 'PO-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
