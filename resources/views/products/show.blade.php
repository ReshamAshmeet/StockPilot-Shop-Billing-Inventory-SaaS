<x-app-layout>
    @section('title', 'Product Details')

    <x-page-header title="{{ $product->name }}">
        <x-slot name="actions">
            <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-2">
                Edit Product
            </a>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Back to Products
            </a>
        </x-slot>
    </x-page-header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <x-stats-card title="Current Stock" value="{{ $product->current_stock }}" color="{{ $product->current_stock <= $product->low_stock_alert ? 'red' : 'green' }}">
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </x-slot>
        </x-stats-card>

        <x-stats-card title="Selling Price" value="${{ number_format($product->selling_price, 2) }}" color="indigo">
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </x-slot>
        </x-stats-card>
        
        <x-card padding="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Quick Actions</h3>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'adjust-stock')" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-50 border border-indigo-200 rounded-md font-semibold text-xs text-indigo-700 uppercase tracking-widest hover:bg-indigo-100 transition ease-in-out duration-150">
                Manual Stock Adjustment
            </button>
        </x-card>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <x-card title="Product Information" padding="p-0">
                <dl class="divide-y divide-gray-200">
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Category</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->category->name ?? 'N/A' }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Brand</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->brand->name ?? 'N/A' }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Unit</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->unit->name ?? 'N/A' }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">SKU / Barcode</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->sku }} <br> {{ $product->barcode ?: 'No Barcode' }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Cost Price</dt>
                        <dd class="mt-1 text-sm text-gray-900">${{ number_format($product->cost_price, 2) }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Low Stock Alert</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->low_stock_alert }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->description ?: 'No description provided.' }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        <div class="md:col-span-2">
            <x-card title="Stock Ledger" padding="p-0">
                <div class="table-responsive">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">In/Out</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Note</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">By</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($product->stockLogs()->latest()->get() as $log)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <span class="capitalize">{{ $log->type }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium {{ $log->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $log->quantity > 0 ? '+' : '' }}{{ $log->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">{{ $log->after_stock }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $log->note }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->creator->name ?? 'System' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No stock logs available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Manual Stock Adjustment Modal -->
    <x-modal name="adjust-stock" maxWidth="md">
        <form action="{{ route('products.adjustStock', $product) }}" method="POST" class="p-6">
            @csrf
            <h2 class="text-lg font-medium text-gray-900 mb-4">Manual Stock Adjustment</h2>
            
            <p class="text-sm text-gray-600 mb-4">
                Current Stock: <span class="font-bold text-gray-900">{{ $product->current_stock }}</span>
            </p>

            <div class="mb-4">
                <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity to Adjust <span class="text-red-500">*</span></label>
                <input type="number" name="quantity" id="quantity" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g. 5 or -3" required>
                <p class="text-xs text-gray-500 mt-1">Use negative values to deduct stock.</p>
            </div>

            <div class="mb-4">
                <label for="note" class="block text-sm font-medium text-gray-700">Reason / Note</label>
                <input type="text" name="note" id="note" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g. Found extra in warehouse">
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="mr-3 inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Cancel</button>
                <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Apply Adjustment</button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
