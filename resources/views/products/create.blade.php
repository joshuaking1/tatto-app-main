<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">Add New Product</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('products.store') }}">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="name" :value="__('Product Name')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                            </div>
                            <div>
                                <x-input-label for="sku" :value="__('SKU (Stock Keeping Unit)')" />
                                <x-text-input id="sku" class="block mt-1 w-full" type="text" name="sku" :value="old('sku')" />
                            </div>
                            <div>
                                <x-input-label for="sale_price" :value="__('Sale Price ($)')" />
                                <x-text-input id="sale_price" class="block mt-1 w-full" type="number" step="0.01" name="sale_price" :value="old('sale_price')" required />
                            </div>
                            <div>
                                <x-input-label for="purchase_price" :value="__('Purchase Price ($)')" />
                                <x-text-input id="purchase_price" class="block mt-1 w-full" type="number" step="0.01" name="purchase_price" :value="old('purchase_price')" />
                            </div>
                            <div>
                                <x-input-label for="quantity" :value="__('Initial Quantity on Hand')" />
                                <x-text-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" :value="old('quantity', 0)" required />
                            </div>
                            <div>
                                <x-input-label for="reorder_threshold" :value="__('Low Stock Warning Level')" />
                                <x-text-input id="reorder_threshold" class="block mt-1 w-full" type="number" name="reorder_threshold" :value="old('reorder_threshold', 10)" required />
                            </div>
                            <div class="md:col-span-2">
                                <label for="is_for_sale" class="flex items-center">
                                    <input type="checkbox" id="is_for_sale" name="is_for_sale" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-indigo-400 dark:focus:border-indigo-500 dark:focus:ring-indigo-600">
                                    <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">This product is sold to customers</span>
                                </label>
                            </div>
                        </div>
                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>{{ __('Save Product') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>