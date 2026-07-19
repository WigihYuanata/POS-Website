<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->exists ? __('product.edit') : __('product.add') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="p-6">
                    <form action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" method="POST" class="space-y-6">
                        @csrf
                        @if($product->exists)
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-bold text-gray-700 mb-1">{{ __('product.name') }} <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required 
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="md:col-span-2">
                                <label for="category_id" class="block text-sm font-bold text-gray-700 mb-1">{{ __('product.category') }} <span class="text-red-500">*</span></label>
                                <select name="category_id" id="category_id" required 
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">
                                    <option value="">{{ __('category.choose') }}</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-bold text-gray-700 mb-1">{{ __('product.price') }} (Rp) <span class="text-red-500">*</span></label>
                                <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required min="0" step="1"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">
                                @error('price')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Stock -->
                            <div>
                                <label for="stock" class="block text-sm font-bold text-gray-700 mb-1">{{ __('product.stock') }} <span class="text-red-500">*</span></label>
                                <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required min="0" step="1"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">
                                @error('stock')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Image URL -->
                            <div class="md:col-span-2">
                                <label for="image" class="block text-sm font-bold text-gray-700 mb-1">{{ __('product.image_url') }}</label>
                                <input type="url" name="image" id="image" value="{{ old('image', $product->image) }}" 
                                    placeholder="https://example.com/image.jpg"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">
                                @error('image')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-bold text-gray-700 mb-1">{{ __('product.description') }}</label>
                                <textarea name="description" id="description" rows="3" 
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold text-sm hover:bg-gray-200 transition-colors">
                                {{ __('ui.cancel') }}
                            </a>
                            <button type="submit" class="px-4 py-2 bg-brand-orange text-white rounded-lg font-bold text-sm shadow-sm hover:bg-[#E05A1F] transition-colors">
                                {{ $product->exists ? __('product.update') : __('product.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
