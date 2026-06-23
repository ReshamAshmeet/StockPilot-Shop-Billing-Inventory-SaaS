<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Customer;
use Carbon\Carbon;

class DashboardService
{
    public function getStats()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        return [
            'today_sales' => Sale::whereDate('sale_date', $today)->sum('total'),
            'today_expenses' => Expense::whereDate('expense_date', $today)->sum('amount'),
            'monthly_sales' => Sale::whereBetween('sale_date', [$startOfMonth, $today])->sum('total'),
            'monthly_expenses' => Expense::whereBetween('expense_date', [$startOfMonth, $today])->sum('amount'),
            'total_customers' => Customer::count(),
            'total_products' => Product::count(),
            'low_stock_products' => Product::whereColumn('current_stock', '<=', 'low_stock_alert')->count(),
            'total_receivables' => Customer::sum('current_due'),
        ];
    }

    public function getRecentSales()
    {
        return Sale::with('customer')->latest()->take(5)->get();
    }
}
