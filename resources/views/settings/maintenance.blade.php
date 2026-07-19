<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('settings.maintenance_title', ['default' => 'Maintenance (Developer)']) }}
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
                    
                    <div class="flex items-start gap-4 mb-6">
                        <div class="p-3 bg-red-100 rounded-full">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ __('settings.reset_demo_data', ['default' => 'Reset Demo Data']) }}</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('settings.reset_demo_desc', ['default' => 'Fitur ini akan MENGHAPUS SELURUH riwayat transaksi dan item pesanan. Data master (Kategori, Produk, Pelanggan) TIDAK akan terhapus.']) }}
                            </p>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-8">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">
                                    {{ __('settings.warning_title', ['default' => 'Peringatan Produksi']) }}
                                </h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>
                                        {{ __('settings.warning_desc', ['default' => 'Fitur ini HANYA diperuntukkan untuk kebutuhan demo / template. Harap nonaktifkan fitur ini pada mode Production (Produksi Nyata).']) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('settings.resetDemoData') }}" class="max-w-xl bg-gray-50 p-6 rounded-xl border border-gray-200">
                        @csrf
                        
                        <div class="space-y-6">
                            <div>
                                <label for="password" class="block text-sm font-bold text-gray-700 mb-1">
                                    {{ __('transaction.password') }} <span class="text-red-500">*</span>
                                </label>
                                <input id="password" name="password" type="password" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm" placeholder="{{ __('transaction.password_placeholder') }}">
                                @error('password')
                                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="confirm_text" class="block text-sm font-bold text-gray-700 mb-1">
                                    {{ __('settings.type_reset', ['default' => 'Ketik "RESET" untuk mengonfirmasi']) }} <span class="text-red-500">*</span>
                                </label>
                                <input id="confirm_text" name="confirm_text" type="text" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm" placeholder="RESET">
                                @error('confirm_text')
                                    <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-red-600 text-white font-bold rounded-lg shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    {{ __('settings.execute_reset', ['default' => 'Eksekusi Reset Demo Data']) }}
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
