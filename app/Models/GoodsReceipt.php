<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsReceipt extends Model
{
    protected $fillable = ['purchase_order_id', 'receipt_number', 'status', 'total_items_received', 'notes'];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function items()
    {
        return $this->hasMany(GoodsReceiptItem::class);
    }

    public static function generateGRNumber()
    {
        $last = self::latest()->first();
        if (!$last)
            return 'GR-2023-0001';
        $num = intval(substr($last->receipt_number, 8)) + 1;
        return 'GR-2023-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
