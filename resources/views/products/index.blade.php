<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('product.title') }}
            </h2>
            <a href="{{ route('products.create') }}" class="bg-brand-orange hover:bg-[#E05A1F] text-white px-4 py-2 rounded-lg font-bold text-sm shadow-sm transition-colors">
                + {{ __('product.add') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-sm" role="alert">
                    <span class="block sm:inline font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 shadow-sm" role="alert">
                    <span class="block sm:inline font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-extrabold w-16">{{ __('product.image') }}</th>
                                <th scope="col" class="px-6 py-4 font-extrabold">{{ __('product.name') }}</th>
                                <th scope="col" class="px-6 py-4 font-extrabold">{{ __('product.category') }}</th>
                                <th scope="col" class="px-6 py-4 font-extrabold">{{ __('product.price') }}</th>
                                <th scope="col" class="px-6 py-4 font-extrabold text-center">{{ __('product.stock') }}</th>
                                <th scope="col" class="px-6 py-4 font-extrabold text-right">{{ __('ui.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr class="bg-white border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        @if($product->image)
                                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded shadow-sm">
                                        @else
                                            <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center text-[10px] text-gray-400 font-bold text-center leading-tight">{!! nl2br(e(__('product.no_image'))) !!}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-900 whitespace-nowrap">
                                        {{ $product->name }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-semibold">
                                            {{ $product->category->name ?? __('ui.none') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($product->stock <= 5)
                                            <span class="text-red-600 font-extrabold">{{ $product->stock }}</span>
                                        @else
                                            <span class="text-green-600 font-bold">{{ $product->stock }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('products.edit', $product) }}" class="font-bold text-blue-600 hover:text-blue-800">{{ __('ui.edit') }}</a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('{{ __('product.confirm_delete') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-bold text-red-600 hover:text-red-800">{{ __('ui.delete') }}</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-semibold">
                                        {{ __('product.empty') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($products->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
