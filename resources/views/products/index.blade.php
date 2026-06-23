<x-app-layout>
    @section('title', 'Products')

    <x-page-header title="Products" buttonText="Add Product" buttonUrl="{{ route('products.create') }}" />

    <x-card padding="p-0">
        <!-- Top Controls Row -->
        <div class="px-6 md:px-8 py-5 border-b border-gray-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative w-full sm:w-72 lg:w-96">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" placeholder="Search products..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors">
            </div>
            <div class="flex items-center gap-3">
                <button class="inline-flex items-center px-4 py-2.5 border border-gray-200 rounded-xl bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Add Filter
                    <svg class="ml-2 -mr-1 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="px-6 md:px-8 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider w-10">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        </th>
                        <th class="px-6 md:px-8 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Product Name</th>
                        <th class="px-6 md:px-8 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Category</th>
                        <th class="px-6 md:px-8 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Price</th>
                        <th class="px-6 md:px-8 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Stock</th>
                        <th class="px-6 md:px-8 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 md:px-8 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($products as $product)
                        <tr class="table-row-hover transition-colors group">
                            <td class="px-6 md:px-8 py-4 whitespace-nowrap w-10">
                                <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            </td>
                            <td class="px-6 md:px-8 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <!-- Soft Thumbnail -->
                                    <div class="h-12 w-12 rounded-2xl flex-shrink-0 flex items-center justify-center font-bold text-lg {{ ['bg-blue-100 text-blue-600', 'bg-orange-100 text-orange-600', 'bg-green-100 text-green-600', 'bg-purple-100 text-purple-600', 'bg-pink-100 text-pink-600'][$loop->index % 5] }}">
                                        {{ substr($product->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-800">
                                            <a href="{{ route('products.show', $product) }}" class="hover:text-blue-600 transition-colors">{{ $product->name }}</a>
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5 tracking-wide">SKU: {{ $product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 md:px-8 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                {{ $product->category->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 md:px-8 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                                ${{ number_format($product->selling_price, 2) }}
                            </td>
                            <td class="px-6 md:px-8 py-4 whitespace-nowrap">
                                @if($product->current_stock <= $product->low_stock_alert)
                                    <x-badge type="danger">{{ $product->current_stock }} (Low)</x-badge>
                                @else
                                    <x-badge type="gray">{{ $product->current_stock }}</x-badge>
                                @endif
                            </td>
                            <td class="px-6 md:px-8 py-4 whitespace-nowrap text-center">
                                @if($product->status)
                                    <x-badge type="success">Available</x-badge>
                                @else
                                    <x-badge type="danger">Disabled</x-badge>
                                @endif
                            </td>
                            <td class="px-6 md:px-8 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('products.edit', $product) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                <button class="p-2 text-gray-400 md:hidden"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/></svg></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 md:px-8 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    <p class="text-sm font-medium text-gray-500">No products found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
    </x-card>

    @if ($products->hasPages())
    <div class="mt-6 px-2">
        {{ $products->links() }}
    </div>
    @endif
</x-app-layout>
