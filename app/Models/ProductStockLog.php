<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductStockLog extends Model
{
    protected $fillable = [
        'product_id', 'type', 'quantity', 'before_stock', 'after_stock',
        'reference_type', 'reference_id', 'note', 'created_by'
    ];

    public function product() { return $this->belongsTo(Product::class); }
    public function reference() { return $this->morphTo(); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
