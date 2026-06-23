<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'category_id', 'brand_id', 'unit_id', 'name', 'slug', 'sku', 'barcode',
        'image', 'cost_price', 'selling_price', 'opening_stock', 'current_stock',
        'low_stock_alert', 'description', 'status', 'created_by'
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function brand() { return $this->belongsTo(Brand::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function stockLogs() { return $this->hasMany(ProductStockLog::class); }
}
