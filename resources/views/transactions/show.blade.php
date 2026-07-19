<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('transactions.index') }}" class="text-gray-500 hover:text-gray-900 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('transaction.title') }} #{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <!-- Header Info -->
                    <div class="flex flex-col sm:flex-row justify-between mb-8 pb-8 border-b border-gray-200">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ __('transaction.receipt_summary') }}</h3>
                            <p class="text-sm text-gray-500 mb-1">{{ $transaction->created_at->format('l, d F Y - H:i') }}</p>
                            @if($transaction->customer)
                                <p class="text-sm text-brand-orange font-bold">{{ __('transaction.customer') }}: {{ $transaction->customer->name }}</p>
                            @endif
                        </div>
                        <div class="mt-4 sm:mt-0 sm:text-right">
                            <p class="text-sm text-gray-500 mb-1">{{ __('transaction.served_by') }}: <span class="font-bold text-gray-900">{{ $transaction->user ? $transaction->user->name : __('transaction.unknown') }}</span></p>
                            <p class="text-sm text-gray-500 mb-1">{{ __('transaction.order_type') }}: <span class="font-bold text-gray-900">{{ $transaction->order_type }}</span></p>
                            <p class="text-sm text-gray-500">{{ __('transaction.payment') }}: <span class="font-bold text-brand-orange">{{ $transaction->payment_method }}</span></p>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="mb-8 space-y-4">
                        @foreach ($transaction->items as $item)
                        <div class="flex justify-between items-center py-2 border-b border-dashed border-gray-200">
                            <div class="flex items-start gap-4">
                                <div class="bg-gray-50 rounded-lg p-2 w-12 h-12 flex items-center justify-center font-bold text-gray-700">
                                    {{ $item->quantity }}x
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $item->product ? $item->product->name : __('transaction.unknown_product') }}</p>
                                    <p class="text-xs text-gray-500">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="font-bold text-gray-900 text-right">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Totals -->
                    <div class="space-y-3 pt-4 lg:w-1/2 lg:ml-auto">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 font-medium">{{ __('transaction.subtotal') }}</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 font-medium">{{ __('transaction.tax_10') }}</span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($transaction->tax_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-gray-200 mt-2">
                            <span class="text-base font-bold text-gray-900">{{ __('transaction.grand_total') }}</span>
                            <span class="text-2xl font-extrabold text-brand-orange">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="mt-12 flex justify-end gap-4">
                        <a href="{{ url('/receipt/'.$transaction->id) }}" target="_blank" class="px-6 py-2.5 bg-gray-900 text-white font-bold text-sm rounded-lg shadow-sm hover:bg-gray-800 transition-colors">
                            {{ __('transaction.print_receipt') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
