<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Services\SaleService;
use App\Http\Requests\StoreSaleRequest;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    public function index()
    {
        $sales = Sale::with('customer')->latest()->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::where('status', true)->get();
        // Load active products with positive stock
        $products = Product::where('status', true)->where('current_stock', '>', 0)->get();
        
        return view('sales.create', compact('customers', 'products'));
    }

    public function store(StoreSaleRequest $request)
    {
        $data = $request->validated();
        
        try {
            $saleData = [
                'sale_date' => $data['sale_date'],
                'customer_id' => $data['customer_id'] ?? null,
                'discount' => $data['discount'] ?? 0,
                'tax' => $data['tax'] ?? 0,
                'paid_amount' => $data['paid_amount'] ?? 0,
                'payment_method' => $data['payment_method'] ?? null,
                'note' => $data['note'] ?? null,
            ];

            $sale = $this->saleService->createSale($saleData, $data['items']);

            return redirect()->route('sales.show', $sale)->with('success', 'Sale created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'items.product', 'creator']);
        return view('sales.show', compact('sale'));
    }
}
