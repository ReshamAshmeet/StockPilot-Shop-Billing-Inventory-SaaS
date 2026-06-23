<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'expense_category_id', 'expense_date', 'amount', 'reference_no', 
        'note', 'attachment', 'created_by'
    ];

    public function category() { return $this->belongsTo(ExpenseCategory::class, 'expense_category_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
