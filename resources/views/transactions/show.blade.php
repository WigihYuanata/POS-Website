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
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-bold text-gray-900">{{ __('transaction.receipt_summary') }}</h3>
                                @php
                                    $statusColors = [
                                        'Paid' => 'bg-green-100 text-green-800',
                                        'Completed' => 'bg-blue-100 text-blue-800',
                                        'Draft' => 'bg-gray-100 text-gray-800',
                                        'Pending' => 'bg-yellow-100 text-yellow-800',
                                        'Cancelled' => 'bg-red-100 text-red-800',
                                        'Refunded' => 'bg-purple-100 text-purple-800',
                                        'Voided' => 'bg-red-100 text-red-800',
                                    ];
                                    $color = $statusColors[$transaction->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-full {{ $color }}">
                                    {{ $transaction->status }}
                                </span>
                            </div>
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
                    <div class="mt-12 border-t border-gray-200 pt-6">
                        <h4 class="text-sm font-bold text-gray-900 mb-4">{{ __('transaction.actions') }}</h4>
                        
                        <div class="flex flex-wrap gap-3">
                            <form action="{{ route('transactions.duplicate', $transaction) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-brand-orange text-white text-sm font-bold rounded-lg hover:bg-[#E05A1F] transition-colors shadow-sm">
                                    {{ __('transaction.duplicate') }}
                                </button>
                            </form>

                            @if(in_array($transaction->status, ['Paid', 'Completed']))
                                <form action="{{ route('transactions.void', $transaction) }}" method="POST" onsubmit="return confirm('{{ __('transaction.confirm_void', ['default' => 'Void this transaction?']) }}');">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white text-sm font-bold rounded-lg hover:bg-yellow-600 transition-colors shadow-sm">
                                        {{ __('transaction.void') }}
                                    </button>
                                </form>
                                <form action="{{ route('transactions.refund', $transaction) }}" method="POST" onsubmit="return confirm('{{ __('transaction.confirm_refund', ['default' => 'Refund this transaction?']) }}');">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white text-sm font-bold rounded-lg hover:bg-purple-700 transition-colors shadow-sm">
                                        {{ __('transaction.refund') }}
                                    </button>
                                </form>
                            @endif
                            
                            @if(in_array($transaction->status, ['Draft', 'Pending']))
                                <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-delete-{{ $transaction->id }}')" class="px-4 py-2 bg-red-600 text-white text-sm font-bold rounded-lg hover:bg-red-700 transition-colors shadow-sm">
                                    {{ __('transaction.delete') }}
                                </button>
                            @endif

                            <div class="flex-grow"></div>

                            <a href="{{ url('/receipt/'.$transaction->id) }}" target="_blank" class="px-6 py-2 bg-gray-900 text-white font-bold text-sm rounded-lg shadow-sm hover:bg-gray-800 transition-colors">
                                {{ __('transaction.print_receipt') }}
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @if(in_array($transaction->status, ['Draft', 'Pending']))
    <x-modal name="confirm-delete-{{ $transaction->id }}" :show="$errors->has('password')" focusable>
        <form method="post" action="{{ route('transactions.destroy', $transaction) }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                {{ __('transaction.confirm_delete', ['default' => 'Delete Transaction']) }} #{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}?
            </h2>

            <div class="mt-6">
                <label for="password" class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.password') }} <span class="text-red-500">*</span></label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm"
                    placeholder="{{ __('transaction.password_placeholder') }}"
                    required
                />
                @error('password')
                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold text-sm hover:bg-gray-200 transition-colors">
                    {{ __('ui.cancel') }}
                </button>

                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg font-bold text-sm shadow-sm hover:bg-red-700 transition-colors">
                    {{ __('transaction.delete') }}
                </button>
            </div>
        </form>
    </x-modal>
    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
