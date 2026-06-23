<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\InventoryService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index()
    {
        $products = Product::with(['category', 'brand', 'unit'])->latest()->paginate(15);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', true)->get();
        $brands = Brand::where('status', true)->get();
        $units = Unit::where('status', true)->get();
        
        return view('products.create', compact('categories', 'brands', 'units'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']) . '-' . time();
        $data['created_by'] = Auth::id();

        // Handle image upload later if needed
        // $data['image'] = ...
        
        $openingStock = $data['opening_stock'] ?? 0;
        
        $product = Product::create($data);

        // Initialize stock if provided
        if ($openingStock > 0) {
            $this->inventoryService->setOpeningStock($product, $openingStock);
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'unit', 'stockLogs.creator']);
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', true)->get();
        $brands = Brand::where('status', true)->get();
        $units = Unit::where('status', true)->get();
        
        return view('products.edit', compact('product', 'categories', 'brands', 'units'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        if ($data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']) . '-' . time();
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    // Manual stock adjustment
    public function adjustStock(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|not_in:0',
            'note' => 'nullable|string|max:255'
        ]);

        try {
            $this->inventoryService->adjustStock(
                $product,
                $request->quantity,
                'adjustment',
                $request->note
            );

            return redirect()->back()->with('success', 'Stock adjusted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
