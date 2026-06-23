<x-app-layout>
    @section('title', 'Invoice: ' . $sale->invoice_no)

    <x-page-header title="Invoice {{ $sale->invoice_no }}">
        <x-slot name="actions">
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-2 print:hidden">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Print
            </button>
            <a href="{{ route('sales.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 print:hidden">
                Back to Sales
            </a>
        </x-slot>
    </x-page-header>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 print:shadow-none print:mb-0">
        <div class="p-8">
            <!-- Invoice Header -->
            <div class="flex justify-between border-b pb-6 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">StockPilot</h2>
                    <p class="text-sm text-gray-500 mt-1">123 Business Road, City</p>
                    <p class="text-sm text-gray-500">Phone: +1 234 567 890</p>
                    <p class="text-sm text-gray-500">Email: info@stockpilot.com</p>
                </div>
                <div class="text-right">
                    <h1 class="text-3xl font-bold text-indigo-600 uppercase tracking-wider mb-2">Invoice</h1>
                    <p class="text-sm text-gray-700"><span class="font-medium">Invoice No:</span> {{ $sale->invoice_no }}</p>
                    <p class="text-sm text-gray-700"><span class="font-medium">Date:</span> {{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y') }}</p>
                    <p class="text-sm text-gray-700 mt-2">
                        <span class="font-medium">Status:</span> 
                        <span class="uppercase font-bold {{ $sale->payment_status === 'paid' ? 'text-green-600' : ($sale->payment_status === 'partial' ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $sale->payment_status }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Bill To -->
            <div class="mb-8">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b pb-2 mb-3">Bill To</h3>
                @if($sale->customer)
                    <p class="text-lg font-medium text-gray-900">{{ $sale->customer->name }}</p>
                    <p class="text-sm text-gray-600">{{ $sale->customer->address }}</p>
                    <p class="text-sm text-gray-600">{{ $sale->customer->phone }}</p>
                    <p class="text-sm text-gray-600">{{ $sale->customer->email }}</p>
                @else
                    <p class="text-lg font-medium text-gray-500 italic">Walk-in Customer</p>
                @endif
            </div>

            <!-- Items Table -->
            <div class="mb-8">
                <table class="min-w-full divide-y divide-gray-200 border">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Item</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Price</th>
                            <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Qty</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($sale->items as $item)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $item->product->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 text-right">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 text-center">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 text-right">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="flex justify-end mb-8">
                <div class="w-1/2 md:w-1/3">
                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Subtotal:</th>
                                <td class="px-4 py-2 text-right text-sm text-gray-900">${{ number_format($sale->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Discount:</th>
                                <td class="px-4 py-2 text-right text-sm text-red-600">-${{ number_format($sale->discount, 2) }}</td>
                            </tr>
                            <tr>
                                <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Tax:</th>
                                <td class="px-4 py-2 text-right text-sm text-gray-900">${{ number_format($sale->tax, 2) }}</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-right text-base font-bold text-gray-900 border-t-2 border-gray-300">Total:</th>
                                <td class="px-4 py-3 text-right text-base font-bold text-indigo-600 border-t-2 border-gray-300">${{ number_format($sale->total, 2) }}</td>
                            </tr>
                            <tr>
                                <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Paid:</th>
                                <td class="px-4 py-2 text-right text-sm text-green-600">${{ number_format($sale->paid_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th class="px-4 py-2 text-right text-sm font-medium text-gray-500">Due:</th>
                                <td class="px-4 py-2 text-right text-sm font-bold {{ $sale->due_amount > 0 ? 'text-red-600' : 'text-gray-900' }}">${{ number_format($sale->due_amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Notes -->
            @if($sale->note)
                <div class="mt-8 border-t pt-6">
                    <h4 class="text-sm font-bold text-gray-900 mb-2">Notes</h4>
                    <p class="text-sm text-gray-600">{{ $sale->note }}</p>
                </div>
            @endif

            <div class="mt-12 text-center text-sm text-gray-500 print:mt-16">
                Thank you for your business!
            </div>
        </div>
    </div>
</x-app-layout>
