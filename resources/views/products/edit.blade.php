<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Edit Product: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('products.update', $product) }}">
                        @csrf
                        @method('PUT') {{-- Important for updates --}}

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Product Name -->
                            <div>
                                <x-input-label for="name" :value="__('Product Name')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $product->name)" required autofocus />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- SKU -->
                            <div>
                                <x-input-label for="sku" :value="__('SKU (Stock Keeping Unit)')" />
                                <x-text-input id="sku" class="block mt-1 w-full" type="text" name="sku" :value="old('sku', $product->sku)" />
                                <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                            </div>

                            <!-- Sale Price -->
                            <div>
                                <x-input-label for="sale_price" :value="__('Sale Price ($)')" />
                                <x-text-input id="sale_price" class="block mt-1 w-full" type="number" step="0.01" name="sale_price" :value="old('sale_price', $product->sale_price)" required />
                                <x-input-error :messages="$errors->get('sale_price')" class="mt-2" />
                            </div>

                            <!-- Purchase Price -->
                            <div>
                                <x-input-label for="purchase_price" :value="__('Purchase Price ($)')" />
                                <x-text-input id="purchase_price" class="block mt-1 w-full" type="number" step="0.01" name="purchase_price" :value="old('purchase_price', $product->purchase_price)" />
                                <x-input-error :messages="$errors->get('purchase_price')" class="mt-2" />
                            </div>

                            <!-- Quantity -->
                            <div>
                                <x-input-label for="quantity" :value="__('Current Quantity on Hand')" />
                                <x-text-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" :value="old('quantity', $product->quantity)" required />
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <!-- Reorder Threshold -->
                            <div>
                                <x-input-label for="reorder_threshold" :value="__('Low Stock Warning Level')" />
                                <x-text-input id="reorder_threshold" class="block mt-1 w-full" type="number" name="reorder_threshold" :value="old('reorder_threshold', $product->reorder_threshold)" required />
                                <x-input-error :messages="$errors->get('reorder_threshold')" class="mt-2" />
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <!-- Status Checkboxes -->
                            <div class="md:col-span-2 space-y-4">
                                <div>
                                    <label for="is_for_sale" class="flex items-center">
                                        <input type="checkbox" id="is_for_sale" name="is_for_sale" value="1" {{ old('is_for_sale', $product->is_for_sale) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-indigo-400 dark:focus:border-indigo-500 dark:focus:ring-indigo-600">
                                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">This product is sold to customers</span>
                                    </label>
                                </div>
                                
                                <div>
                                    <label for="is_active" class="flex items-center">
                                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-indigo-400 dark:focus:border-indigo-500 dark:focus:ring-indigo-600">
                                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">This product is active</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6 space-x-4">
                            <a href="{{ route('products.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancel</a>
                            <x-primary-button>
                                {{ __('Update Product') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
