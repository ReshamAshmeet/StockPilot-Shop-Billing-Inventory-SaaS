<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'invoice_no', 'sale_date', 'customer_id', 'subtotal', 'discount', 'tax', 
        'total', 'paid_amount', 'due_amount', 'payment_status', 'payment_method', 
        'note', 'created_by'
    ];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function items() { return $this->hasMany(SaleItem::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
