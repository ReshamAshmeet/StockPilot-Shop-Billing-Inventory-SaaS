<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductStockLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryService
{
    /**
     * Adjust stock for a product
     *
     * @param Product $product
     * @param int $quantity Change in quantity (positive for addition, negative for deduction)
     * @param string $type Type of adjustment ('opening', 'sale', 'adjustment', 'purchase')
     * @param string|null $note Optional note
     * @param mixed $reference Optional reference model (e.g. Sale)
     * @return ProductStockLog
     * @throws \Exception
     */
    public function adjustStock(Product $product, int $quantity, string $type, string $note = null, $reference = null)
    {
        return DB::transaction(function () use ($product, $quantity, $type, $note, $reference) {
            // Pessimistic lock on product to prevent race conditions
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->first();

            $beforeStock = $lockedProduct->current_stock;
            $afterStock = $beforeStock + $quantity;

            if ($afterStock < 0) {
                throw new \Exception("Insufficient stock for product: {$lockedProduct->name}. Available: {$beforeStock}, Requested deduction: " . abs($quantity));
            }

            // Update current stock
            $lockedProduct->current_stock = $afterStock;
            $lockedProduct->save();

            // Create stock log
            $logData = [
                'product_id' => $lockedProduct->id,
                'type' => $type,
                'quantity' => $quantity,
                'before_stock' => $beforeStock,
                'after_stock' => $afterStock,
                'note' => $note,
                'created_by' => Auth::id() ?? null,
            ];

            if ($reference) {
                $logData['reference_type'] = get_class($reference);
                $logData['reference_id'] = $reference->id;
            }

            return ProductStockLog::create($logData);
        });
    }

    /**
     * Set initial opening stock
     */
    public function setOpeningStock(Product $product, int $quantity)
    {
        if ($quantity > 0 && $product->opening_stock == 0 && $product->current_stock == 0) {
            DB::transaction(function () use ($product, $quantity) {
                $product->opening_stock = $quantity;
                $product->save();
                
                $this->adjustStock($product, $quantity, 'opening', 'Opening stock initialized');
            });
        }
    }
}
