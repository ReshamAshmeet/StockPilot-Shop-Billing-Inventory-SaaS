<x-app-layout>
    @section('title', 'New Sale')

    <x-page-header title="New Sale">
        <x-slot name="actions">
            <a href="{{ route('sales.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                Cancel
            </a>
        </x-slot>
    </x-page-header>

    <div x-data="posApp()" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Side: POS Form & Cart -->
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Sale Information">
                <form id="sale-form" action="{{ route('sales.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="sale_date" class="block text-sm font-medium text-gray-700">Date <span class="text-red-500">*</span></label>
                            <input type="date" name="sale_date" id="sale_date" value="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                        </div>
                        <div>
                            <label for="customer_id" class="block text-sm font-medium text-gray-700">Customer</label>
                            <select name="customer_id" id="customer_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">Walk-in Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Hidden Inputs for JS Cart -->
                    <template x-for="(item, index) in cart" :key="index">
                        <div>
                            <input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id">
                            <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">
                            <input type="hidden" :name="`items[${index}][unit_price]`" :value="item.unit_price">
                        </div>
                    </template>
                    
                    <input type="hidden" name="discount" x-model="discount">
                    <input type="hidden" name="tax" x-model="tax">
                    <input type="hidden" name="paid_amount" x-model="paid_amount">
                    <input type="hidden" name="payment_method" x-model="payment_method">
                    <input type="hidden" name="note" x-model="note">

                </form>
            </x-card>

            <x-card title="Cart Items" padding="p-0">
                <div class="table-responsive">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price ($)</th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="(item, index) in cart" :key="index">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="item.name"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">
                                        <input type="number" step="0.01" min="0" x-model.number="item.unit_price" class="w-24 text-right rounded border-gray-300 shadow-sm sm:text-sm p-1">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <button type="button" @click="decrementQty(index)" class="text-gray-500 hover:text-gray-700 bg-gray-100 rounded px-2">-</button>
                                            <input type="number" min="1" x-model.number="item.quantity" class="w-16 text-center rounded border-gray-300 shadow-sm sm:text-sm p-1">
                                            <button type="button" @click="incrementQty(index)" class="text-gray-500 hover:text-gray-700 bg-gray-100 rounded px-2">+</button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right" x-text="(item.unit_price * item.quantity).toFixed(2)"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <button type="button" @click="removeFromCart(index)" class="text-red-600 hover:text-red-900">
                                            <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="cart.length === 0">
                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Cart is empty. Select products from the list.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Right Side: Products & Payment -->
        <div class="lg:col-span-1 space-y-6">
            <x-card title="Add Products" padding="p-4">
                <div class="mb-4">
                    <input type="text" x-model="searchQuery" placeholder="Search product..." class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div class="max-h-64 overflow-y-auto space-y-2">
                    @foreach($products as $product)
                        <div x-show="matchesSearch('{{ addslashes($product->name) }}', '{{ $product->sku }}')" class="flex justify-between items-center p-2 border border-gray-200 rounded hover:bg-gray-50 cursor-pointer transition" @click="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->selling_price }})">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">Stock: {{ $product->current_stock }} | ${{ number_format($product->selling_price, 2) }}</div>
                            </div>
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                    @endforeach
                </div>
            </x-card>

            <x-card title="Payment Details" padding="p-4">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="font-medium text-gray-500">Subtotal</dt>
                        <dd class="text-gray-900" x-text="`$${subtotal.toFixed(2)}`"></dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="font-medium text-gray-500">Discount</dt>
                        <dd><input type="number" step="0.01" min="0" x-model.number="discount" class="w-24 text-right rounded border-gray-300 shadow-sm sm:text-sm p-1"></dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="font-medium text-gray-500">Tax</dt>
                        <dd><input type="number" step="0.01" min="0" x-model.number="tax" class="w-24 text-right rounded border-gray-300 shadow-sm sm:text-sm p-1"></dd>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                        <dt class="text-base font-bold text-gray-900">Total</dt>
                        <dd class="text-base font-bold text-indigo-600" x-text="`$${total.toFixed(2)}`"></dd>
                    </div>
                    <div class="flex justify-between items-center pt-3">
                        <dt class="font-medium text-gray-500">Paid Amount</dt>
                        <dd><input type="number" step="0.01" min="0" x-model.number="paid_amount" class="w-24 text-right rounded border-gray-300 shadow-sm sm:text-sm p-1 bg-green-50"></dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="font-medium text-gray-500">Due Amount</dt>
                        <dd class="text-red-600 font-bold" x-text="`$${dueAmount.toFixed(2)}`"></dd>
                    </div>
                </dl>

                <div class="mt-4 pt-4 border-t border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                    <select x-model="payment_method" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-3">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>

                    <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                    <textarea x-model="note" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>

                <div class="mt-6">
                    <button type="button" @click="submitSale" :disabled="cart.length === 0" class="w-full inline-flex justify-center items-center px-4 py-3 bg-indigo-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150">
                        Complete Sale
                    </button>
                </div>
            </x-card>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('posApp', () => ({
                cart: [],
                searchQuery: '',
                discount: 0,
                tax: 0,
                paid_amount: 0,
                payment_method: 'cash',
                note: '',

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.unit_price * item.quantity), 0);
                },

                get total() {
                    return Math.max(0, this.subtotal - this.discount + this.tax);
                },

                get dueAmount() {
                    return Math.max(0, this.total - this.paid_amount);
                },

                matchesSearch(name, sku) {
                    if (this.searchQuery === '') return true;
                    const q = this.searchQuery.toLowerCase();
                    return name.toLowerCase().includes(q) || sku.toLowerCase().includes(q);
                },

                addToCart(id, name, price) {
                    const existingItem = this.cart.find(item => item.product_id === id);
                    if (existingItem) {
                        existingItem.quantity++;
                    } else {
                        this.cart.push({
                            product_id: id,
                            name: name,
                            unit_price: price,
                            quantity: 1
                        });
                    }
                    this.updatePaidAmount();
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                    this.updatePaidAmount();
                },

                incrementQty(index) {
                    this.cart[index].quantity++;
                    this.updatePaidAmount();
                },

                decrementQty(index) {
                    if (this.cart[index].quantity > 1) {
                        this.cart[index].quantity--;
                        this.updatePaidAmount();
                    }
                },

                updatePaidAmount() {
                    // Auto-fill paid amount if it was fully paid before
                    this.paid_amount = this.total;
                },

                submitSale() {
                    if (this.cart.length === 0) {
                        alert('Cart is empty!');
                        return;
                    }
                    // Trigger native form submission
                    document.getElementById('sale-form').submit();
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
