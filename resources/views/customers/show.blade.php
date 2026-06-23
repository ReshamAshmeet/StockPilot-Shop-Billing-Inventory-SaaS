<x-app-layout>
    @section('title', 'Customer Details')

    <x-page-header title="{{ $customer->name }}">
        <x-slot name="actions">
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'edit-customer-{{ $customer->id }}')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-2">
                Edit Customer
            </button>
            <a href="{{ route('customers.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Back to Customers
            </a>
        </x-slot>
    </x-page-header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <x-stats-card title="Current Due" value="${{ number_format($customer->current_due, 2) }}" color="{{ $customer->current_due > 0 ? 'red' : 'green' }}">
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </x-slot>
        </x-stats-card>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <x-card title="Customer Information" padding="p-0">
                <dl class="divide-y divide-gray-200">
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $customer->phone ?: 'N/A' }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $customer->email ?: 'N/A' }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Address</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $customer->address ?: 'N/A' }}</dd>
                    </div>
                    <div class="px-6 py-4">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($customer->status)
                                <x-badge type="success">Active</x-badge>
                            @else
                                <x-badge type="gray">Inactive</x-badge>
                            @endif
                        </dd>
                    </div>
                </dl>
            </x-card>
        </div>

        <div class="md:col-span-2">
            <x-card title="Recent Sales" padding="p-0">
                <div class="p-6 text-center text-sm text-gray-500">
                    Sale records will appear here after the Sales module is implemented.
                </div>
            </x-card>
        </div>
    </div>

    <!-- Edit Modal -->
    <x-modal name="edit-customer-{{ $customer->id }}" maxWidth="md">
        <form action="{{ route('customers.update', $customer) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-medium text-gray-900 mb-4">Edit Customer</h2>
            
            <div class="mb-4">
                <label for="name_{{ $customer->id }}" class="block text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name_{{ $customer->id }}" value="{{ $customer->name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="phone_{{ $customer->id }}" class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" name="phone" id="phone_{{ $customer->id }}" value="{{ $customer->phone }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label for="email_{{ $customer->id }}" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email_{{ $customer->id }}" value="{{ $customer->email }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div class="mb-4">
                <label for="address_{{ $customer->id }}" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea name="address" id="address_{{ $customer->id }}" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ $customer->address }}</textarea>
            </div>

            <div class="mb-4">
                <label for="status_{{ $customer->id }}" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status_{{ $customer->id }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="1" {{ $customer->status ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ !$customer->status ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="mr-3 inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Cancel</button>
                <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Save</button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
