<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('settings.general_settings', ['default' => 'General Settings']) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-4 font-semibold text-sm border-l-4 border-green-500 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            
            @if ($errors->any())
                <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-4 font-semibold text-sm border-l-4 border-red-500 shadow-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    <form method="POST" action="{{ route('settings.update') }}" class="max-w-2xl">
                        @csrf
                        
                        <div class="space-y-6">
                            <div>
                                <label for="store_name" class="block text-sm font-bold text-gray-700 mb-1">
                                    {{ __('settings.store_name', ['default' => 'Store Name']) }} <span class="text-red-500">*</span>
                                </label>
                                <input id="store_name" name="store_name" type="text" required value="{{ old('store_name', $settings['store_name'] ?? '') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange sm:text-sm">
                                @error('store_name')
                                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="store_address" class="block text-sm font-bold text-gray-700 mb-1">
                                    {{ __('settings.store_address', ['default' => 'Store Address']) }} <span class="text-red-500">*</span>
                                </label>
                                <textarea id="store_address" name="store_address" required rows="3" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange sm:text-sm">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
                                @error('store_address')
                                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="store_phone" class="block text-sm font-bold text-gray-700 mb-1">
                                    {{ __('settings.store_phone', ['default' => 'Store Phone']) }} <span class="text-red-500">*</span>
                                </label>
                                <input id="store_phone" name="store_phone" type="text" required value="{{ old('store_phone', $settings['store_phone'] ?? '') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange sm:text-sm">
                                @error('store_phone')
                                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="receipt_footer" class="block text-sm font-bold text-gray-700 mb-1">
                                    {{ __('settings.receipt_footer', ['default' => 'Receipt Footer Message']) }}
                                </label>
                                <input id="receipt_footer" name="receipt_footer" type="text" value="{{ old('receipt_footer', $settings['receipt_footer'] ?? '') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange sm:text-sm">
                                @error('receipt_footer')
                                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tax_rate" class="block text-sm font-bold text-gray-700 mb-1">
                                    {{ __('settings.tax_rate', ['default' => 'Tax Rate (%)']) }} <span class="text-red-500">*</span>
                                </label>
                                <input id="tax_rate" name="tax_rate" type="number" step="0.01" min="0" max="100" required value="{{ old('tax_rate', $settings['tax_rate'] ?? '10') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange sm:text-sm">
                                @error('tax_rate')
                                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-4 border-t border-gray-200">
                                <button type="submit" class="px-6 py-2 bg-brand-orange text-white font-bold rounded-lg shadow-sm hover:bg-[#E05A1F] transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    {{ __('ui.save', ['default' => 'Save']) }}
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
