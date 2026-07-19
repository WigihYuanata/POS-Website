<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->exists ? __('category.edit') : __('category.add') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="p-6">
                    <form action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" method="POST" class="space-y-6">
                        @csrf
                        @if($category->exists)
                            @method('PUT')
                        @endif

                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-700 mb-1">{{ __('category.name') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required 
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-bold text-gray-700 mb-1">{{ __('category.description') }}</label>
                            <textarea name="description" id="description" rows="4" 
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm transition-colors">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold text-sm hover:bg-gray-200 transition-colors">
                                {{ __('ui.cancel') }}
                            </a>
                            <button type="submit" class="px-4 py-2 bg-brand-orange text-white rounded-lg font-bold text-sm shadow-sm hover:bg-[#E05A1F] transition-colors">
                                {{ $category->exists ? __('category.update') : __('category.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
