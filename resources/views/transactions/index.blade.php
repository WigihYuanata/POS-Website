<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('transaction.history') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Filters & Search -->
            <div class="bg-white p-6 shadow-sm sm:rounded-lg" x-data="{ filterType: '{{ request('date_filter', 'all') }}' }">
                <form method="GET" action="{{ route('transactions.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        
                        <!-- Search -->
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.search') }}</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('transaction.search_placeholder') }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm">
                        </div>

                        <!-- Date Filter Dropdown -->
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.period') }}</label>
                            <select name="date_filter" x-model="filterType" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm font-medium">
                                <option value="all">{{ __('transaction.all_transactions') }}</option>
                                <option value="today">{{ __('transaction.today') }}</option>
                                <option value="yesterday">{{ __('transaction.yesterday') }}</option>
                                <option value="last_7_days">{{ __('transaction.last_7_days') }}</option>
                                <option value="this_month">{{ __('transaction.this_month') }}</option>
                                <option value="month_year">{{ __('transaction.month_year') }}</option>
                                <option value="custom">{{ __('transaction.custom_range') }}</option>
                            </select>
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.status') }}</label>
                            <select name="status" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm font-medium">
                                <option value="">{{ __('transaction.all_status') }}</option>
                                <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Paid" {{ request('status') === 'Paid' ? 'selected' : '' }}>Paid</option>
                                <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="Refunded" {{ request('status') === 'Refunded' ? 'selected' : '' }}>Refunded</option>
                                <option value="Voided" {{ request('status') === 'Voided' ? 'selected' : '' }}>Voided</option>
                            </select>
                        </div>

                        <!-- Sort -->
                        <div class="md:col-span-1">
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.sort') }}</label>
                            <select name="sort" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm font-medium">
                                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ __('transaction.newest') }}</option>
                                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>{{ __('transaction.oldest') }}</option>
                                <option value="highest" {{ request('sort') === 'highest' ? 'selected' : '' }}>{{ __('transaction.highest') }}</option>
                                <option value="lowest" {{ request('sort') === 'lowest' ? 'selected' : '' }}>{{ __('transaction.lowest') }}</option>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="md:col-span-1 flex items-end gap-2">
                            <button type="submit" class="flex-1 bg-brand-orange text-white px-4 py-2 rounded-lg font-bold shadow-sm hover:bg-[#E05A1F] transition-colors">{{ __('transaction.apply') }}</button>
                            <a href="{{ route('transactions.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold hover:bg-gray-200 transition-colors text-center text-sm flex items-center justify-center">{{ __('transaction.reset') }}</a>
                        </div>
                    </div>

                    <!-- Custom Date Range -->
                    <div x-show="filterType === 'custom'" class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gray-100" style="display: none;">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.start_date') }}</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.end_date') }}</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm">
                        </div>
                    </div>

                    <!-- Month & Year -->
                    <div x-show="filterType === 'month_year'" class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gray-100" style="display: none;">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.month') }}</label>
                            <select name="month" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm">
                                @foreach([
                                    1 => __('transaction.january'), 2 => __('transaction.february'), 3 => __('transaction.march'), 4 => __('transaction.april'),
                                    5 => __('transaction.may'), 6 => __('transaction.june'), 7 => __('transaction.july'), 8 => __('transaction.august'),
                                    9 => __('transaction.september'), 10 => __('transaction.october'), 11 => __('transaction.november'), 12 => __('transaction.december')
                                ] as $num => $name)
                                    <option value="{{ $num }}" {{ request('month', date('n')) == $num ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">{{ __('transaction.year') }}</label>
                            <select name="year" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm">
                                @php $currentYear = date('Y'); @endphp
                                @for($y = $currentYear; $y >= $currentYear - 5; $y--)
                                    <option value="{{ $y }}" {{ request('year', $currentYear) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if (session('success'))
                        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-4 font-semibold text-sm border-l-4 border-green-500">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-4 font-semibold text-sm border-l-4 border-red-500">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">{{ __('transaction.id') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('transaction.date') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('transaction.cashier') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('transaction.order_type') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('transaction.status') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('transaction.total') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('ui.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $tx)
                                    <tr class="bg-white border-b hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-gray-900">
                                            #{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $tx->created_at->format('d M Y, H:i') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $tx->user ? $tx->user->name : __('transaction.unknown') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded">
                                                {{ $tx->order_type }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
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
                                                $color = $statusColors[$tx->status] ?? 'bg-gray-100 text-gray-800';
                                            @endphp
                                            <span class="px-2 py-1 text-xs font-semibold rounded {{ $color }}">
                                                {{ $tx->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-gray-900">
                                            Rp {{ number_format($tx->grand_total, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('transactions.show', $tx) }}" class="text-brand-orange hover:text-[#E05A1F] font-semibold transition-colors">
                                                {{ __('transaction.view_detail') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            {{ __('transaction.empty_transactions') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $transactions->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

</x-app-layout>
