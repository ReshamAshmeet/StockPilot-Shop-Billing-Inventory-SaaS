<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\ExpenseCategory;
use App\Models\Expense;
use App\Models\Setting;
use App\Services\InventoryService;
use App\Services\SaleService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@stockpilot.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Settings
        Setting::updateOrCreate(['key' => 'shop_name'], ['value' => 'StockPilot Demo Shop']);
        Setting::updateOrCreate(['key' => 'currency_symbol'], ['value' => '$']);
        Setting::updateOrCreate(['key' => 'tax_rate'], ['value' => '5']);

        // 3. Units
        $pcs = Unit::firstOrCreate(['short_name' => 'pcs'], ['name' => 'Pieces']);
        $kg = Unit::firstOrCreate(['short_name' => 'kg'], ['name' => 'Kilogram']);

        // 4. Categories
        $electronics = Category::firstOrCreate(['name' => 'Electronics'], ['slug' => Str::slug('Electronics')]);
        $clothing = Category::firstOrCreate(['name' => 'Clothing'], ['slug' => Str::slug('Clothing')]);
        $groceries = Category::firstOrCreate(['name' => 'Groceries'], ['slug' => Str::slug('Groceries')]);

        // 5. Brands
        $apple = Brand::firstOrCreate(['name' => 'Apple']);
        $samsung = Brand::firstOrCreate(['name' => 'Samsung']);
        $nike = Brand::firstOrCreate(['name' => 'Nike']);

        // 6. Products
        $inventoryService = app(InventoryService::class);

        $prod1 = Product::firstOrCreate(
            ['sku' => 'ELEC-001'],
            [
                'name' => 'iPhone 15 Pro',
                'slug' => Str::slug('iPhone 15 Pro'),
                'category_id' => $electronics->id,
                'brand_id' => $apple->id,
                'unit_id' => $pcs->id,
                'cost_price' => 800,
                'selling_price' => 1099,
                'low_stock_alert' => 5,
            ]
        );
        if ($prod1->current_stock == 0) {
            $inventoryService->adjustStock($prod1, 50, 'initial_stock', 'Initial demo stock');
        }

        $prod2 = Product::firstOrCreate(
            ['sku' => 'ELEC-002'],
            [
                'name' => 'Samsung Galaxy S24',
                'slug' => Str::slug('Samsung Galaxy S24'),
                'category_id' => $electronics->id,
                'brand_id' => $samsung->id,
                'unit_id' => $pcs->id,
                'cost_price' => 700,
                'selling_price' => 999,
                'low_stock_alert' => 10,
            ]
        );
        if ($prod2->current_stock == 0) {
            $inventoryService->adjustStock($prod2, 40, 'initial_stock', 'Initial demo stock');
        }

        // 7. Customers & Suppliers
        $customer1 = Customer::firstOrCreate(
            ['email' => 'john.doe@example.com'],
            ['name' => 'John Doe', 'phone' => '1234567890', 'address' => '123 Main St']
        );
        
        $supplier1 = Supplier::firstOrCreate(
            ['email' => 'contact@techsuppliers.com'],
            ['name' => 'Jane Smith', 'company_name' => 'Tech Suppliers Inc.', 'phone' => '0987654321']
        );

        // 8. Expense Categories
        $rent = ExpenseCategory::firstOrCreate(['name' => 'Rent']);
        $utilities = ExpenseCategory::firstOrCreate(['name' => 'Utilities']);

        // 9. Expenses
        Expense::firstOrCreate(
            ['reference_no' => 'EXP-001'],
            [
                'expense_category_id' => $rent->id,
                'expense_date' => Carbon::now()->subDays(5),
                'amount' => 1500,
                'note' => 'Office rent for the month',
            ]
        );

        // 10. Demo Sales
        $saleService = app(SaleService::class);
        
        // We only create demo sales if there are none to avoid duplicates on multiple runs
        if (\App\Models\Sale::count() == 0) {
            auth()->login($admin);
            
            $saleService->createSale(
                [
                    'sale_date' => Carbon::now()->subDays(2),
                    'customer_id' => $customer1->id,
                    'discount' => 50,
                    'tax' => 0,
                    'paid_amount' => 1049,
                    'payment_method' => 'card'
                ],
                [
                    [
                        'product_id' => $prod1->id,
                        'unit_price' => 1099,
                        'quantity' => 1
                    ]
                ]
            );

            $saleService->createSale(
                [
                    'sale_date' => Carbon::now(),
                    'customer_id' => null, // Walk-in
                    'discount' => 0,
                    'tax' => 0,
                    'paid_amount' => 1998,
                    'payment_method' => 'cash'
                ],
                [
                    [
                        'product_id' => $prod2->id,
                        'unit_price' => 999,
                        'quantity' => 2
                    ]
                ]
            );
            
            auth()->logout();
        }
    }
}
