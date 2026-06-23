<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SaleService
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Create a new sale with items and stock deduction
     *
     * @param array $saleData
     * @param array $itemsData
     * @return Sale
     * @throws \Exception
     */
    public function createSale(array $saleData, array $itemsData)
    {
        return DB::transaction(function () use ($saleData, $itemsData) {
            // Generate unique invoice number
            $saleData['invoice_no'] = $this->generateInvoiceNo();
            $saleData['created_by'] = Auth::id() ?? null;
            
            // Calculate totals from items
            $subtotal = 0;
            foreach ($itemsData as $item) {
                $subtotal += ($item['unit_price'] * $item['quantity']);
            }
            
            $saleData['subtotal'] = $subtotal;
            $discount = $saleData['discount'] ?? 0;
            $tax = $saleData['tax'] ?? 0;
            
            $total = $subtotal - $discount + $tax;
            $saleData['total'] = $total;
            
            $paidAmount = $saleData['paid_amount'] ?? 0;
            $dueAmount = $total - $paidAmount;
            $saleData['due_amount'] = $dueAmount;
            
            if ($paidAmount >= $total) {
                $saleData['payment_status'] = 'paid';
            } elseif ($paidAmount > 0) {
                $saleData['payment_status'] = 'partial';
            } else {
                $saleData['payment_status'] = 'unpaid';
            }

            // Create Sale record
            $sale = Sale::create($saleData);

            // Update Customer Due if there is due amount
            if ($sale->customer_id && $dueAmount > 0) {
                // Lock customer for update
                $customer = Customer::where('id', $sale->customer_id)->lockForUpdate()->first();
                $customer->current_due += $dueAmount;
                $customer->save();
            }

            // Process Items
            foreach ($itemsData as $item) {
                $itemSubtotal = $item['unit_price'] * $item['quantity'];
                
                // Create Sale Item
                $saleItem = new SaleItem([
                    'product_id' => $item['product_id'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal,
                ]);
                $sale->items()->save($saleItem);

                // Deduct Inventory using InventoryService (pessimistic lock happens inside)
                $product = $saleItem->product;
                $this->inventoryService->adjustStock(
                    $product,
                    -$item['quantity'], // Negative for deduction
                    'sale',
                    'Sale Invoice: ' . $sale->invoice_no,
                    $sale
                );
            }

            return $sale;
        });
    }

    private function generateInvoiceNo()
    {
        $prefix = 'INV-';
        $latestSale = Sale::withTrashed()->latest('id')->first();
        if ($latestSale) {
            $number = intval(substr($latestSale->invoice_no, 4)) + 1;
        } else {
            $number = 1000; // Start from 1000
        }
        return $prefix . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}
