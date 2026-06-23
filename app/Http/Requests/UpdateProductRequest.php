<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku,' . $this->route('product')->id],
            'barcode' => ['nullable', 'string', 'max:50', 'unique:products,barcode,' . $this->route('product')->id],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'low_stock_alert' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['boolean'],
        ];
    }
}
