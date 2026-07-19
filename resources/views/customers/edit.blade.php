<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('customer.edit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">{{ __('customer.name') }} <span class="text-red-500">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $customer->name) }}" required autofocus class="mt-1 block w-full border-gray-300 focus:border-brand-orange focus:ring-brand-orange rounded-md shadow-sm">
                            @error('name')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block font-medium text-sm text-gray-700">{{ __('customer.phone') }}</label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="mt-1 block w-full border-gray-300 focus:border-brand-orange focus:ring-brand-orange rounded-md shadow-sm">
                            @error('phone')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block font-medium text-sm text-gray-700">{{ __('customer.email') }}</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $customer->email) }}" class="mt-1 block w-full border-gray-300 focus:border-brand-orange focus:ring-brand-orange rounded-md shadow-sm">
                            @error('email')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block font-medium text-sm text-gray-700">{{ __('customer.address') }}</label>
                            <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 focus:border-brand-orange focus:ring-brand-orange rounded-md shadow-sm">{{ old('address', $customer->address) }}</textarea>
                            @error('address')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end gap-4 mt-8">
                            <a href="{{ route('customers.index') }}" class="text-gray-500 hover:text-gray-900 font-medium transition-colors">{{ __('ui.cancel') }}</a>
                            <button type="submit" class="bg-brand-orange text-white px-6 py-2.5 rounded-lg font-bold shadow-sm hover:bg-[#E05A1F] transition-colors">
                                {{ __('customer.update') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
