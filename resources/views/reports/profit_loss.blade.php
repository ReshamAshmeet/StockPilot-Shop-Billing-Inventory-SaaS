<x-app-layout>
    @section('title', 'Profit & Loss Report')

    <x-page-header title="Profit & Loss Report">
        <x-slot name="actions">
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 print:hidden">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Print
            </button>
        </x-slot>
    </x-page-header>

    <x-card padding="p-6" class="mb-6 print:hidden">
        <form action="{{ route('reports.profit_loss') }}" method="GET" class="flex items-end space-x-4">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Filter
                </button>
            </div>
        </form>
    </x-card>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print:shadow-none print:border-none">
        <div class="p-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Profit & Loss Statement</h2>
                <p class="text-sm text-gray-500 mt-1">For the period from {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
            </div>

            <div class="max-w-3xl mx-auto">
                <table class="min-w-full divide-y divide-gray-200 border-b">
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- Revenue -->
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">Revenue</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-gray-900"></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 pl-10">Total Sales</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900">${{ number_format($report['total_sales'], 2) }}</td>
                        </tr>

                        <!-- Cost of Goods Sold -->
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">Cost of Goods Sold (COGS)</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-gray-900"></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 pl-10">Total COGS (from Sales)</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-red-600">-${{ number_format($report['total_cogs'], 2) }}</td>
                        </tr>

                        <!-- Gross Profit -->
                        <tr class="bg-indigo-50">
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-indigo-900 uppercase">Gross Profit</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-indigo-900">${{ number_format($report['gross_profit'], 2) }}</td>
                        </tr>

                        <!-- Expenses -->
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">Operating Expenses</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-gray-900"></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 pl-10">Total Expenses</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-red-600">-${{ number_format($report['total_expenses'], 2) }}</td>
                        </tr>

                        <!-- Net Profit -->
                        <tr class="{{ $report['net_profit'] >= 0 ? 'bg-green-50 text-green-900' : 'bg-red-50 text-red-900' }}">
                            <td class="px-6 py-4 whitespace-nowrap font-bold uppercase text-lg">Net Profit / Loss</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-lg">${{ number_format($report['net_profit'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="mt-8 text-sm text-gray-500 text-center">
                    This report calculates gross profit as (Total Sales - COGS) and Net Profit as (Gross Profit - Operating Expenses).
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
