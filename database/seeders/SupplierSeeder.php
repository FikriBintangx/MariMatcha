<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\PurchaseOrder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $s1 = Supplier::create([
            'name' => 'Uji Premium Matcha',
            'contact_person' => 'Hiroshi Tanaka',
            'category' => 'Matcha Powder',
            'email' => 'hiroshi@uji.jp',
            'phone' => '+81 75-123-4567',
            'status' => 'active',
            'address' => '21 Uji-cha St, Uji, Kyoto 611-0021, Japan',
        ]);

        $s2 = Supplier::create([
            'name' => 'Kyoto Tea Tools',
            'contact_person' => 'Akiko Sato',
            'category' => 'Tea Tools',
            'email' => 'contact@kyototools.com',
            'phone' => '+81 75-987-6543',
            'status' => 'active',
            'address' => '45 Gion District, Kyoto 605-0073, Japan',
        ]);

        $s3 = Supplier::create([
            'name' => 'EcoPack Solutions',
            'contact_person' => 'James Chen',
            'category' => 'Packaging',
            'email' => 'j.chen@ecopack.com',
            'phone' => '+1 415-555-0123',
            'status' => 'inactive',
            'address' => '101 Industrial Way, San Francisco, CA 94103, USA',
        ]);

        $s4 = Supplier::create([
            'name' => 'Shizuoka Harvest',
            'contact_person' => 'Kenji Mori',
            'category' => 'Matcha Powder',
            'email' => 'mori@shizuoka.jp',
            'phone' => '+81 54-222-1111',
            'status' => 'active',
            'address' => '88 Tea Hill, Shizuoka 420-0001, Japan',
        ]);

        // Sample PO
        $po = PurchaseOrder::create([
            'supplier_id' => $s1->id,
            'order_number' => 'PO-0001',
            'status' => 'sent',
            'expected_delivery_date' => now()->addDays(14),
            'subtotal' => 940,
            'tax' => 94,
            'shipping_estimate' => 35,
            'total_amount' => 1069,
            'notes' => 'Urgent replenishment for seasonal sale.',
        ]);

        $po->items()->createMany([
            ['product_name' => 'Ceremonial Grade Matcha 100g', 'quantity' => 20, 'unit_price' => 24.50, 'subtotal' => 490],
            ['product_name' => 'Handmade Chawan Bowl', 'quantity' => 10, 'unit_price' => 45.00, 'subtotal' => 450],
        ]);
    }
}
