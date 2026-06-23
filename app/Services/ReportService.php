<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getProfitLossReport($startDate, $endDate)
    {
        $sales = Sale::whereBetween('sale_date', [$startDate, $endDate])->sum('total');
        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])->sum('amount');
        
        // For accurate profit we also need Cost of Goods Sold (COGS) which we can get from sale items
        $cogs = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.sale_date', [$startDate, $endDate])
            ->whereNull('sales.deleted_at')
            ->sum(DB::raw('sale_items.quantity * products.cost_price'));

        $grossProfit = $sales - $cogs;
        $netProfit = $grossProfit - $expenses;

        return [
            'total_sales' => $sales,
            'total_cogs' => $cogs,
            'gross_profit' => $grossProfit,
            'total_expenses' => $expenses,
            'net_profit' => $netProfit,
        ];
    }
}
