<x-pos-layout>
    <div class="flex-1 w-full h-full bg-gray-100 flex flex-col items-center justify-start overflow-y-auto py-8">
        
        <!-- Action Buttons -->
        <div class="w-full max-w-[400px] flex justify-between items-center mb-6 px-4">
            <a href="{{ route('pos.index') }}" class="text-gray-500 hover:text-gray-900 font-bold text-sm flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                {{ __('pos.new_sale') }}
            </a>
            <button onclick="window.print()" class="bg-brand-orange text-white px-4 py-2 rounded-lg font-bold text-sm shadow-sm hover:bg-[#E05A1F] transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                {{ __('transaction.print_receipt') }}
            </button>
        </div>

        <!-- Simulated 80mm Receipt (approx 302px / 80mm) -->
        <div class="bg-white shadow-xl rounded-b flex flex-col mx-4" style="width: 320px; font-family: 'Courier New', Courier, monospace;">
            <!-- Receipt Header with ZigZag top -->
            <div class="relative w-full h-4 bg-white overflow-hidden rounded-t">
                 <div class="absolute inset-0" style="background-image: radial-gradient(circle at 10px 0, transparent 10px, white 11px); background-size: 20px 20px; background-position: -10px -10px;"></div>
            </div>
            
            <div class="px-6 py-4 flex flex-col">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-extrabold text-gray-900 mb-1">{{ \App\Models\Setting::get('store_name', 'Store Name') }}</h2>
                    <p class="text-xs text-gray-500 font-bold">{{ \App\Models\Setting::get('store_address', 'Store Address') }}</p>
                    <p class="text-xs text-gray-500 font-bold">{{ __('settings.tel', ['default' => 'Tel']) }}: {{ \App\Models\Setting::get('store_phone', '-') }}</p>
                </div>

                <div class="flex justify-between items-center border-b border-dashed border-gray-300 pb-3 mb-3 text-xs font-bold text-gray-600">
                    <div>
                        <p>{{ __('transaction.order') }} #{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</p>
                        <p>{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                        @if($transaction->customer)
                            <p class="text-brand-orange mt-1">{{ __('transaction.customer') }}: {{ $transaction->customer->name }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p>{{ __('transaction.cashier') }}: {{ $transaction->user->name ?? __('transaction.unknown') }}</p>
                        <p>{{ __('transaction.type') }} {{ $transaction->order_type }}</p>
                        <p>{{ __('transaction.payment') }} {{ $transaction->payment_method }}</p>
                    </div>
                </div>

                <!-- Items -->
                <div class="space-y-3 mb-4">
                    @foreach($transaction->items as $item)
                        <div class="flex justify-between items-start text-sm font-bold text-gray-900">
                            <div class="flex-1 pr-2">
                                <p class="leading-tight">{{ $item->product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <div>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>

                <!-- Totals -->
                <div class="border-t border-dashed border-gray-300 pt-3 space-y-2 mb-6">
                    <div class="flex justify-between items-center text-sm font-bold text-gray-600">
                        <span>{{ __('transaction.subtotal') }}</span>
                        <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm font-bold text-gray-600">
                        <span>{{ __('transaction.tax_10') }}</span>
                        <span>Rp {{ number_format($transaction->tax_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-lg font-extrabold text-gray-900 mt-2">
                        <span>{{ __('transaction.grand_total') }}</span>
                        <span>Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center text-xs font-bold text-gray-500 space-y-1">
                    <p>{{ \App\Models\Setting::get('receipt_footer', __('transaction.thank_you')) }}</p>
                </div>
            </div>
            
            <!-- Receipt Bottom ZigZag -->
            <div class="relative w-full h-4 bg-gray-100 mt-auto overflow-hidden">
                 <div class="absolute inset-0" style="background-image: radial-gradient(circle at 10px 10px, white 10px, transparent 11px); background-size: 20px 20px; background-position: -10px -10px;"></div>
            </div>
        </div>

    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .bg-white.shadow-xl, .bg-white.shadow-xl * {
                visibility: visible;
            }
            .bg-white.shadow-xl {
                position: absolute;
                left: 0;
                top: 0;
                width: 80mm !important; /* Standard thermal width */
                box-shadow: none !important;
                margin: 0 !important;
            }
            /* Hide the browser print headers/footers and margins */
            @page { margin: 0; }
        }
    </style>
</x-pos-layout>
