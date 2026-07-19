<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('dashboard.title') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Low Stock Alerts -->
            @if($lowStockProducts->count() > 0)
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">{{ __('dashboard.low_stock_warning', ['default' => 'Peringatan Stok Menipis']) }}</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($lowStockProducts as $lowStock)
                                <li>{{ $lowStock->name }} ({{ __('dashboard.remaining', ['default' => 'Tersisa']) }} {{ $lowStock->stock }})</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- 1. Key Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Revenue Today -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">{{ __('dashboard.total_revenue') }}</p>
                            <h3 class="text-2xl font-extrabold text-gray-900">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h3>
                        </div>
                        <div class="p-2 bg-green-50 rounded-lg">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">{{ __('dashboard.total_revenue') }}</p>
                            <h3 class="text-2xl font-extrabold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-lg">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Transactions Today -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">{{ __('dashboard.total_orders') }}</p>
                            <h3 class="text-2xl font-extrabold text-gray-900">{{ number_format($transactionsToday) }}</h3>
                        </div>
                        <div class="p-2 bg-orange-50 rounded-lg">
                            <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Total Transactions -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">{{ __('dashboard.total_orders') }}</p>
                            <h3 class="text-2xl font-extrabold text-gray-900">{{ number_format($totalTransactions) }}</h3>
                        </div>
                        <div class="p-2 bg-purple-50 rounded-lg">
                            <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Charts / Breakdowns -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Order Types -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('dashboard.orders_by_type', ['default' => 'Pesanan Berdasarkan Tipe']) }}</h3>
                    <div class="space-y-4">
                        @php
                            $totalOrderTypesCount = $orderTypes->sum('count') ?: 1; // prevent div by zero
                        @endphp
                        @foreach($orderTypes as $type)
                            @php
                                $percentage = ($type->count / $totalOrderTypesCount) * 100;
                            @endphp
                            <div>
                                <div class="flex justify-between text-sm font-medium mb-1">
                                    <span class="text-gray-700">{{ $type->order_type }}</span>
                                    <span class="text-gray-900 font-bold">{{ $type->count }} ({{ number_format($percentage, 1) }}%)</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2.5">
                                    <div class="bg-brand-orange h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                        @if($orderTypes->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('dashboard.no_data', ['default' => 'Belum ada data tersedia.']) }}</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('dashboard.revenue_by_payment', ['default' => 'Pendapatan Berdasarkan Metode Pembayaran']) }}</h3>
                    <div class="space-y-4">
                        @php
                            $totalPaymentRevenue = $paymentMethods->sum('total') ?: 1;
                        @endphp
                        @foreach($paymentMethods as $payment)
                            @php
                                $percentage = ($payment->total / $totalPaymentRevenue) * 100;
                                $colorClass = match($payment->payment_method) {
                                    'Cash' => 'bg-green-500',
                                    'QRIS' => 'bg-blue-500',
                                    'Debit' => 'bg-purple-500',
                                    default => 'bg-gray-500',
                                };
                            @endphp
                            <div>
                                <div class="flex justify-between text-sm font-medium mb-1">
                                    <span class="text-gray-700">{{ $payment->payment_method }}</span>
                                    <span class="text-gray-900 font-bold">Rp {{ number_format($payment->total, 0, ',', '.') }}</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2.5">
                                    <div class="{{ $colorClass }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                        @if($paymentMethods->isEmpty())
                            <p class="text-sm text-gray-500">{{ __('dashboard.no_data', ['default' => 'Belum ada data tersedia.']) }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 3. Tables -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                
                <!-- Top Products -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">{{ __('dashboard.top_products', ['default' => '5 Produk Terlaris']) }}</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">{{ __('dashboard.product', ['default' => 'Produk']) }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('dashboard.sold', ['default' => 'Terjual']) }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('dashboard.revenue', ['default' => 'Pendapatan']) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProducts as $item)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-semibold text-gray-900 flex items-center gap-3">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ $item->product->image }}" class="w-8 h-8 rounded object-cover">
                                            @else
                                                <div class="w-8 h-8 rounded bg-gray-200"></div>
                                            @endif
                                            {{ $item->product ? $item->product->name : __('dashboard.product_deleted', ['default' => 'Produk Telah Dihapus']) }}
                                        </td>
                                        <td class="px-6 py-4 text-right font-bold text-gray-700">
                                            {{ $item->total_sold }}
                                        </td>
                                        <td class="px-6 py-4 text-right font-bold text-brand-orange">
                                            Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">{{ __('dashboard.no_sales', ['default' => 'Belum ada penjualan.']) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900">{{ __('dashboard.recent_transactions') }}</h3>
                        <a href="{{ route('transactions.index') }}" class="text-sm font-semibold text-brand-orange hover:text-[#E05A1F]">{{ __('dashboard.view_all') }}</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">{{ __('dashboard.id', ['default' => 'ID']) }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('dashboard.time', ['default' => 'Waktu']) }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('dashboard.total', ['default' => 'Total']) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions as $tx)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-bold text-gray-900">
                                            <a href="{{ route('transactions.show', $tx) }}" class="hover:underline">
                                                #{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $tx->created_at->diffForHumans() }}
                                        </td>
                                        <td class="px-6 py-4 text-right font-bold text-gray-900">
                                            Rp {{ number_format($tx->grand_total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">{{ __('dashboard.no_transactions') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</x-app-layout>
