<x-app-layout>
    @section('title', 'Suppliers')

    <x-page-header title="Suppliers">
        <x-slot name="actions">
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'create-supplier')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Add Supplier
            </button>
        </x-slot>
    </x-page-header>

    <x-card padding="p-0">
        <div class="table-responsive">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Due</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <a href="{{ route('suppliers.show', $supplier) }}" class="hover:text-indigo-600">{{ $supplier->name }}</a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $supplier->company_name ?: 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $supplier->phone }} <br>
                                <span class="text-xs">{{ $supplier->email }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $supplier->current_due > 0 ? 'text-red-600' : 'text-gray-900' }}">
                                ${{ number_format($supplier->current_due, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($supplier->status)
                                    <x-badge type="success">Active</x-badge>
                                @else
                                    <x-badge type="gray">Inactive</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'edit-supplier-{{ $supplier->id }}')" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <x-modal name="edit-supplier-{{ $supplier->id }}" maxWidth="md">
                            <form action="{{ route('suppliers.update', $supplier) }}" method="POST" class="p-6">
                                @csrf
                                @method('PUT')
                                <h2 class="text-lg font-medium text-gray-900 mb-4">Edit Supplier</h2>
                                
                                <div class="mb-4">
                                    <label for="name_{{ $supplier->id }}" class="block text-sm font-medium text-gray-700">Contact Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" id="name_{{ $supplier->id }}" value="{{ $supplier->name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                </div>

                                <div class="mb-4">
                                    <label for="company_name_{{ $supplier->id }}" class="block text-sm font-medium text-gray-700">Company Name</label>
                                    <input type="text" name="company_name" id="company_name_{{ $supplier->id }}" value="{{ $supplier->company_name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>

                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label for="phone_{{ $supplier->id }}" class="block text-sm font-medium text-gray-700">Phone</label>
                                        <input type="text" name="phone" id="phone_{{ $supplier->id }}" value="{{ $supplier->phone }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    </div>
                                    <div>
                                        <label for="email_{{ $supplier->id }}" class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" name="email" id="email_{{ $supplier->id }}" value="{{ $supplier->email }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="address_{{ $supplier->id }}" class="block text-sm font-medium text-gray-700">Address</label>
                                    <textarea name="address" id="address_{{ $supplier->id }}" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ $supplier->address }}</textarea>
                                </div>

                                <div class="mb-4">
                                    <label for="status_{{ $supplier->id }}" class="block text-sm font-medium text-gray-700">Status</label>
                                    <select name="status" id="status_{{ $supplier->id }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="1" {{ $supplier->status ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ !$supplier->status ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <div class="mt-6 flex justify-end">
                                    <button type="button" x-on:click="$dispatch('close')" class="mr-3 inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Cancel</button>
                                    <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Save</button>
                                </div>
                            </form>
                        </x-modal>

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-200">
            {{ $suppliers->links() }}
        </div>
    </x-card>

    <!-- Create Modal -->
    <x-modal name="create-supplier" maxWidth="md">
        <form action="{{ route('suppliers.store') }}" method="POST" class="p-6">
            @csrf
            <h2 class="text-lg font-medium text-gray-900 mb-4">Add New Supplier</h2>
            
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Contact Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
            </div>

            <div class="mb-4">
                <label for="company_name" class="block text-sm font-medium text-gray-700">Company Name</label>
                <input type="text" name="company_name" id="company_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" name="phone" id="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea name="address" id="address" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
            </div>
            
            <div class="mb-4">
                <label for="current_due" class="block text-sm font-medium text-gray-700">Initial Due (if any)</label>
                <input type="number" step="0.01" name="current_due" id="current_due" value="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="mr-3 inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Cancel</button>
                <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:text-sm">Create</button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
