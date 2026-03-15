<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promo;
use App\Models\StockHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(['email' => 'admin@marimatcha.com'], [
            'name' => 'Alex Rivera',
            'email' => 'admin@marimatcha.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Categories
        $categories = [
            ['name' => 'Matcha Powder', 'slug' => 'matcha-powder', 'description' => 'Premium grade matcha powder from Uji, Japan', 'is_active' => true],
            ['name' => 'Accessories', 'slug' => 'accessories', 'description' => 'Traditional matcha tools and accessories', 'is_active' => true],
            ['name' => 'Tea Bags', 'slug' => 'tea-bags', 'description' => 'Convenient matcha tea bags', 'is_active' => true],
            ['name' => 'Gift Sets', 'slug' => 'gift-sets', 'description' => 'Premium matcha gift sets', 'is_active' => true],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $matcha = Category::where('slug', 'matcha-powder')->first();
        $accessories = Category::where('slug', 'accessories')->first();
        $teabags = Category::where('slug', 'tea-bags')->first();
        $gifts = Category::where('slug', 'gift-sets')->first();

        // Products
        $products = [
            [
                'category_id' => $matcha->id,
                'name' => 'Ceremonial Grade Matcha',
                'sku' => 'MM-TEA-001',
                'description' => 'Sourced directly from the rolling hills of Uji, Japan. This ceremonial grade matcha boasts a vibrant emerald green color and a complex, nutrient-rich profile.',
                'price' => 45.00,
                'stock' => 85,
                'min_stock' => 15,
                'is_active' => true,
                'is_featured' => true,
                'is_best_seller' => true,
                'sold_count' => 234,
                'weight' => 30,
                'unit' => 'g',
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Bamboo Whisk (Chasen)',
                'sku' => 'MM-ACC-042',
                'description' => '100-prong hand-carved bamboo whisk for perfect matcha preparation.',
                'price' => 18.50,
                'stock' => 5,
                'min_stock' => 10,
                'is_active' => true,
                'is_featured' => false,
                'is_best_seller' => false,
                'sold_count' => 89,
                'unit' => 'pcs',
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Ceramic Matcha Bowl',
                'sku' => 'MM-ACC-015',
                'description' => 'Authentic Japanese ceramic bowl for traditional matcha ceremonies.',
                'price' => 32.00,
                'stock' => 45,
                'min_stock' => 10,
                'is_active' => true,
                'is_best_seller' => false,
                'sold_count' => 156,
                'unit' => 'pcs',
            ],
            [
                'category_id' => $matcha->id,
                'name' => 'Culinary Grade Matcha (1kg)',
                'sku' => 'MM-TEA-009',
                'description' => 'Perfect for lattes, smoothies, and baking. Bold flavor at great value.',
                'price' => 89.00,
                'stock' => 8,
                'min_stock' => 15,
                'is_active' => true,
                'is_best_seller' => true,
                'sold_count' => 427,
                'weight' => 1000,
                'unit' => 'g',
            ],
            [
                'category_id' => $matcha->id,
                'name' => 'Matcha Oat Latte',
                'sku' => 'MM-TEA-005',
                'description' => 'Premium blend ready to brew. Just add oat milk!',
                'price' => 8.50,
                'stock' => 120,
                'min_stock' => 20,
                'is_active' => true,
                'is_best_seller' => true,
                'sold_count' => 312,
                'unit' => 'pcs',
            ],
            [
                'category_id' => $gifts->id,
                'name' => 'MariMatcha Starter Gift Set',
                'sku' => 'MM-GIFT-001',
                'description' => 'Everything you need to start your matcha journey. Includes ceremonial matcha, chasen, and bowl.',
                'price' => 79.00,
                'stock' => 22,
                'min_stock' => 5,
                'is_active' => true,
                'is_featured' => true,
                'is_best_seller' => false,
                'sold_count' => 67,
                'unit' => 'set',
            ],
            [
                'category_id' => $teabags->id,
                'name' => 'Organic Matcha Tea Bags',
                'sku' => 'MM-BAG-001',
                'description' => '20 individually wrapped organic matcha tea bags.',
                'price' => 14.00,
                'stock' => 0,
                'min_stock' => 15,
                'is_active' => true,
                'is_best_seller' => false,
                'sold_count' => 198,
                'unit' => 'box',
            ],
        ];

        foreach ($products as $prod) {
            Product::firstOrCreate(['sku' => $prod['sku']], $prod);
        }

        // Customers
        $customers = [
            ['name' => 'Sarah Connor', 'email' => 'sarah.c@email.com', 'phone' => '+1 555-0101', 'city' => 'San Francisco', 'total_orders' => 5, 'total_spent' => 234.50],
            ['name' => 'David Miller', 'email' => 'david.m@email.com', 'phone' => '+1 555-0102', 'city' => 'New York', 'total_orders' => 3, 'total_spent' => 189.00],
            ['name' => 'Elena Jenkins', 'email' => 'elena.j@email.com', 'phone' => '+1 555-0103', 'city' => 'Chicago', 'total_orders' => 8, 'total_spent' => 456.00],
            ['name' => 'Lisa Wang', 'email' => 'lisa.w@email.com', 'phone' => '+1 555-0104', 'city' => 'Seattle', 'total_orders' => 12, 'total_spent' => 687.20],
            ['name' => 'Jane Cooper', 'email' => 'jane.cooper@example.com', 'phone' => '(270) 555-0117', 'city' => 'Manchester', 'total_orders' => 6, 'total_spent' => 342.00],
        ];

        foreach ($customers as $cust) {
            Customer::firstOrCreate(['email' => $cust['email']], $cust);
        }

        // Orders
        $customerIds = Customer::pluck('id')->toArray();
        $productList = Product::all();

        $statuses = ['completed', 'completed', 'completed', 'shipped', 'processing', 'pending', 'cancelled'];
        $paymentMethods = ['credit_card', 'bank_transfer', 'e_wallet'];

        $orderNumbers = ['MM-8492', 'MM-8491', 'MM-8490', 'MM-8489', 'MM-8488', 'MM-8487'];
        $orderData = [
            ['customer_name' => 'Sarah Connor', 'customer_email' => 'sarah.c@email.com', 'status' => 'pending', 'payment_status' => 'unpaid'],
            ['customer_name' => 'David Miller', 'customer_email' => 'david.m@email.com', 'status' => 'processing', 'payment_status' => 'paid'],
            ['customer_name' => 'Elena Jenkins', 'customer_email' => 'elena.j@email.com', 'status' => 'shipped', 'payment_status' => 'paid'],
            ['customer_name' => 'Lisa Wang', 'customer_email' => 'lisa.w@email.com', 'status' => 'completed', 'payment_status' => 'paid'],
            ['customer_name' => 'Jane Cooper', 'customer_email' => 'jane.cooper@example.com', 'status' => 'completed', 'payment_status' => 'paid'],
            ['customer_name' => 'Alex Green', 'customer_email' => 'alex.green@email.com', 'status' => 'completed', 'payment_status' => 'paid'],
        ];

        foreach ($orderNumbers as $i => $orderNum) {
            if (!Order::where('order_number', $orderNum)->exists()) {
                $data = $orderData[$i];
                $customer = Customer::where('email', $data['customer_email'])->first();

                $order = Order::create([
                    'order_number' => $orderNum,
                    'customer_id' => $customer?->id,
                    'customer_name' => $data['customer_name'],
                    'customer_email' => $data['customer_email'],
                    'customer_phone' => '+1 555-' . rand(1000, 9999),
                    'shipping_address' => rand(100, 999) . ' Matcha Street',
                    'city' => 'San Francisco',
                    'postal_code' => '9410' . rand(1, 9),
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'shipping_method' => 'FedEx Priority Overnight',
                    'subtotal' => $sub = rand(2800, 12400) / 100,
                    'shipping_cost' => 12.50,
                    'tax' => round($sub * 0.08, 2),
                    'discount' => 0,
                    'total' => $sub + 12.50 + round($sub * 0.08, 2),
                    'status' => $data['status'],
                    'payment_status' => $data['payment_status'],
                    'paid_at' => $data['payment_status'] === 'paid' ? now()->subDays(rand(1, 30)) : null,
                    'created_at' => now()->subDays(rand(0, 30)),
                ]);

                // Add order items
                $prod1 = $productList->random();
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $prod1->id,
                    'product_name' => $prod1->name,
                    'product_sku' => $prod1->sku,
                    'price' => $prod1->price,
                    'quantity' => rand(1, 3),
                    'subtotal' => $prod1->price * rand(1, 3),
                ]);
            }
        }

        // Promos
        $promos = [
            [
                'name' => 'Welcome Discount',
                'code' => 'WELCOME15',
                'description' => '15% off your first order',
                'type' => 'percentage',
                'value' => 15,
                'min_purchase' => 20,
                'valid_from' => now()->subMonth(),
                'valid_until' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'name' => 'Spring Sale',
                'code' => 'SPRING10',
                'description' => '$10 off orders over $50',
                'type' => 'fixed',
                'value' => 10,
                'min_purchase' => 50,
                'valid_from' => now()->subDays(15),
                'valid_until' => now()->addDays(15),
                'is_active' => true,
            ],
            [
                'name' => 'VIP Member',
                'code' => 'VIP20',
                'description' => '20% off for VIP members',
                'type' => 'percentage',
                'value' => 20,
                'min_purchase' => 0,
                'valid_from' => now()->subMonths(2),
                'valid_until' => now()->addMonths(6),
                'is_active' => true,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::firstOrCreate(['code' => $promo['code']], $promo);
        }

        $this->call([
            SupplierSeeder::class,
        ]);

        $this->command->info('✅ MariMatcha database seeded successfully!');
    }
}
