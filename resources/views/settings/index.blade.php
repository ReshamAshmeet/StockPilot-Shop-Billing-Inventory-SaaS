<x-app-layout>
    @section('title', 'Settings')

    <x-page-header title="Shop Settings">
        Manage your shop details, currency, and other configurations.
    </x-page-header>

    <x-card class="max-w-3xl">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <!-- Shop Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="shop_name" class="block text-sm font-medium text-gray-700">Shop Name</label>
                        <input type="text" name="shop_name" id="shop_name" value="{{ $settings['shop_name'] ?? 'StockPilot' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="shop_phone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" name="shop_phone" id="shop_phone" value="{{ $settings['shop_phone'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="shop_email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="shop_email" id="shop_email" value="{{ $settings['shop_email'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <div>
                    <label for="shop_address" class="block text-sm font-medium text-gray-700">Address</label>
                    <textarea name="shop_address" id="shop_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ $settings['shop_address'] ?? '' }}</textarea>
                </div>

                <div class="border-t border-gray-200 pt-6"></div>

                <!-- Formatting & Defaults -->
                <h4 class="text-md font-medium text-gray-900">Formatting & Defaults</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label for="currency_symbol" class="block text-sm font-medium text-gray-700">Currency Symbol</label>
                        <input type="text" name="currency_symbol" id="currency_symbol" value="{{ $settings['currency_symbol'] ?? '$' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="invoice_prefix" class="block text-sm font-medium text-gray-700">Invoice Prefix</label>
                        <input type="text" name="invoice_prefix" id="invoice_prefix" value="{{ $settings['invoice_prefix'] ?? 'INV-' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="default_low_stock" class="block text-sm font-medium text-gray-700">Global Low Stock Alert Level</label>
                        <input type="number" name="default_low_stock" id="default_low_stock" value="{{ $settings['default_low_stock'] ?? '5' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>

            </div>

            <x-slot name="footer">
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Settings
                    </button>
                </div>
            </x-slot>
        </form>
    </x-card>
</x-app-layout>
