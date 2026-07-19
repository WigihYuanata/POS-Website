<x-pos-layout>
    
    <div class="flex h-full w-full relative">
        
        <!-- Toast Notifications -->
        <div class="fixed top-8 left-1/2 -translate-x-1/2 z-50 flex flex-col gap-2 pointer-events-none">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-transition.duration.200ms class="bg-gray-900 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 w-max max-w-sm pointer-events-auto">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    <span x-text="toast.message" class="text-sm font-semibold tracking-wide"></span>
                </div>
            </template>
        </div>

        <div class="flex-1 flex flex-col min-w-0 bg-gray-50 h-full overflow-hidden relative">
            
            <!-- Top Search Bar (Desktop) -->
            <div class="h-[72px] flex items-center justify-between px-4 lg:px-8 border-b border-gray-200 bg-white flex-shrink-0">
                <!-- Left: Logo & Back -->
                <div class="flex items-center gap-6">
                    <div class="text-xl font-extrabold tracking-tight">{{ \App\Models\Setting::get('store_name', 'My Store') }}</div>
                    <a href="{{ route('dashboard') }}" class="hidden sm:flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-brand-orange transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        {{ __('dashboard.title') }}
                    </a>
                </div>

                <!-- Center: Search -->
                <div class="relative w-full max-w-md hidden md:block mx-4">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" class="block w-full pl-10 pr-3 py-2 bg-gray-100 border-transparent rounded-lg text-sm text-gray-900 placeholder-gray-500 focus:border-gray-300 focus:bg-white focus:ring-0 outline-none transition-colors" placeholder="{{ __('pos.search_menu') }}">
                </div>

                <!-- Right: Profile & Logout -->
                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex items-center gap-2">
                        <div class="text-right min-w-0">
                            <p class="text-sm font-bold text-gray-900 truncate leading-tight">{{ auth()->user()->name ?? __('transaction.cashier') }}</p>
                        </div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Pengguna') }}&color=F99C70&background=FFF5F0" alt="Avatar" class="w-8 h-8 rounded-full">
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0 flex">
                        @csrf
                        <button type="submit" class="flex items-center justify-center p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Log Out">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                    <!-- Mobile Cart Toggle Button -->
                    <button @click="cartOpen = true" aria-label="Open Cart" class="lg:hidden p-2 text-gray-600 rounded-md hover:bg-gray-100 relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span x-show="cart.length > 0" x-text="cart.length" class="absolute top-1 right-1 bg-brand-orange text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center"></span>
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 lg:p-8 no-scrollbar">
                
                <!-- Category Tabs -->
                <div class="flex items-center gap-2 mb-6 overflow-x-auto no-scrollbar pb-2">
                    <button 
                        @click="selectedCategory = null"
                        :class="selectedCategory === null ? 'bg-gray-900 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'"
                        class="px-4 py-2 text-sm font-semibold rounded-full whitespace-nowrap transition-colors">
                        {{ __('pos.all_menus') }}
                    </button>
                    <template x-for="cat in categories" :key="cat.id">
                        <button 
                            @click="selectedCategory = cat.id"
                            :class="selectedCategory === cat.id ? 'bg-gray-900 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'"
                            class="px-4 py-2 text-sm font-semibold rounded-full whitespace-nowrap transition-colors"
                            x-text="cat.name">
                        </button>
                    </template>
                </div>

                <!-- Product Grid using auto-fill minmax(160px) for POS standard -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px;" class="pb-24 lg:pb-8">
                    
                    <template x-for="product in filteredProducts" :key="product.id">
                        <!-- Clickable Product Card -->
                        <button 
                            @click="addToCart(product, 1)" 
                            :disabled="product.stock === 0"
                            :class="product.stock === 0 ? 'opacity-60 cursor-not-allowed grayscale-[50%]' : 'hover:-translate-y-1 hover:shadow-xl hover:border-brand-orange/30'"
                            class="bg-white rounded-2xl flex flex-col border border-gray-100 shadow-sm overflow-hidden transition-all duration-200 h-full w-full text-left focus:outline-none focus:ring-2 focus:ring-brand-orange focus:ring-offset-2 relative group">
                            
                            <!-- 1. Image (Edge to edge top) -->
                            <div class="w-full aspect-square bg-gray-50 relative overflow-hidden">
                                <img :src="product.image" :alt="product.name" class="w-full h-full object-cover mix-blend-multiply p-4 transition-transform duration-300 group-hover:scale-110">
                                
                                <!-- Stock Badges -->
                                <div x-show="product.stock <= 5 && product.stock > 0" class="absolute top-2 right-2 bg-red-100 text-red-600 px-2 py-1 rounded text-[10px] font-extrabold shadow-sm tracking-wide">
                                    {{ __('pos.stock_left') }}: <span x-text="product.stock"></span>
                                </div>
                                <div x-show="product.stock === 0" class="absolute inset-0 bg-white/60 backdrop-blur-[2px] flex items-center justify-center">
                                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">{{ __('pos.out_of_stock') }}</span>
                                </div>
                            </div>
                            
                            <!-- 2. Details (Bottom) -->
                            <div class="p-3.5 flex flex-col flex-1 bg-white">
                                <h3 class="text-sm font-extrabold text-gray-800 leading-snug line-clamp-2 mb-2" x-text="product.name"></h3>
                                <div class="mt-auto flex justify-between items-end">
                                    <span class="text-brand-orange font-black text-sm tracking-tight" x-text="formatRupiah(product.price)"></span>
                                    <span x-show="product.stock > 5" class="text-[10px] text-gray-400 font-bold bg-gray-100 px-1.5 py-0.5 rounded-sm" x-text="product.stock"></span>
                                </div>
                            </div>
                            
                            <!-- 3. Hover Add Icon -->
                            <div x-show="product.stock > 0" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-[80%] bg-brand-orange text-white rounded-full p-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 shadow-lg pointer-events-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </button>
                    </template>
                </div>
                
                <!-- Empty State -->
                <template x-if="filteredProducts.length === 0">
                    <div class="flex flex-col items-center justify-center py-24 text-gray-400">
                        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <p class="text-lg font-bold text-gray-500">{{ __('pos.no_menu_available') }}</p>
                    </div>
                </template>
            </div>
            <!-- Mobile Cart Floating Button -->
            <div class="lg:hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-30 w-full max-w-[calc(100%-32px)]">
                <button @click="cartOpen = true" class="w-full h-[56px] bg-gray-900 text-white rounded-xl shadow-2xl flex items-center justify-between px-6 focus:outline-none">
                    <div class="flex items-center gap-3">
                        <div class="bg-gray-700 w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" x-text="cartTotalItems"></div>
                        <span class="font-bold text-sm">{{ __('pos.view_order') }}</span>
                    </div>
                    <span class="font-extrabold text-brand-orange" x-text="formatRupiah(totalAmount)"></span>
                </button>
            </div>
        </div>

        @section('cart')
        
        <div x-show="cartOpen" @click="cartOpen = false" style="display: none;" class="fixed inset-0 bg-gray-900/50 z-40 lg:hidden"></div>

        <aside :class="cartOpen ? 'translate-x-0' : 'translate-x-full'" class="fixed lg:static inset-y-0 right-0 z-50 w-full lg:w-[420px] bg-white border-l border-gray-200 flex flex-col flex-shrink-0 h-full transition-transform duration-300 ease-in-out lg:translate-x-0 shadow-2xl lg:shadow-none">
            
            <!-- 1. Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-white flex justify-between items-center sticky top-0 z-10 shadow-sm">
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    {{ __('pos.current_order') }}
                </h2>
                <button @click="cartOpen = false" aria-label="Close Cart" class="lg:hidden text-gray-400 hover:text-gray-900 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- 2. Order Type & Customer -->
            <div class="px-6 py-4 border-b border-gray-100 flex-shrink-0 bg-white flex flex-col gap-3">
                <div class="flex p-1 bg-gray-100 rounded-lg">
                    <button @click="orderType = 'Dine In'" :class="orderType === 'Dine In' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900'" class="flex-1 py-2 text-sm font-bold rounded-md transition-colors">{{ __('pos.dine_in') }}</button>
                    <button @click="orderType = 'Takeaway'" :class="orderType === 'Takeaway' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900'" class="flex-1 py-2 text-sm font-bold rounded-md transition-colors">{{ __('pos.takeaway') }}</button>
                    <button @click="orderType = 'Delivery'" :class="orderType === 'Delivery' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-900'" class="flex-1 py-2 text-sm font-bold rounded-md transition-colors">{{ __('pos.delivery') }}</button>
                </div>
                
                <div class="relative">
                    <select x-model="selectedCustomer" class="block w-full pl-3 pr-10 py-2 text-sm bg-gray-50 border-gray-200 focus:border-brand-orange focus:ring-brand-orange rounded-lg text-gray-900 appearance-none font-medium">
                        <option value="">{{ __('pos.guest_customer') }}</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} {{ $customer->phone ? '- ' . $customer->phone : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- 3. Cart Items -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4 no-scrollbar bg-gray-50">
                <div x-show="cart.length === 0" class="flex flex-col items-center justify-center h-64 text-gray-400">
                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <p class="text-sm font-medium">{{ __('pos.cart_empty') }}</p>
                    <p class="text-xs mt-1">{{ __('pos.add_product_msg') }}</p>
                </div>

                <template x-for="item in cart" :key="item.cartId">
                    <div class="bg-white border border-gray-200 rounded-xl p-4 flex gap-4 shadow-sm">
                        <div class="w-16 h-16 bg-gray-50 rounded-lg flex-shrink-0 border border-gray-100 flex items-center justify-center p-1">
                            <img :src="item.image" :alt="item.name" class="w-full h-full object-cover rounded mix-blend-multiply">
                        </div>
                        
                        <div class="flex-1 flex flex-col justify-between">
                            <div class="flex justify-between items-start gap-2">
                                <h4 class="text-sm font-bold text-gray-900 line-clamp-2 leading-tight" x-text="item.name"></h4>
                                <div class="text-sm font-extrabold text-gray-900 whitespace-nowrap" x-text="formatRupiah(item.price * item.quantity)"></div>
                            </div>
                            
                            <div class="flex items-center justify-between mt-3">
                                <button @click="removeFromCart(item.cartId)" aria-label="Remove item" class="text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                                
                                <div class="flex items-center gap-1 bg-gray-50 border border-gray-200 rounded-lg p-0.5">
                                    <button @click="decreaseCartQty(item.cartId)" aria-label="Decrease quantity" class="w-7 h-7 rounded-md flex items-center justify-center text-gray-600 hover:bg-white hover:shadow-sm transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                                    </button>
                                    <span class="text-sm font-bold text-gray-900 w-6 text-center" x-text="item.quantity"></span>
                                    <button @click="increaseCartQty(item.cartId)" aria-label="Increase quantity" class="w-7 h-7 rounded-md flex items-center justify-center text-gray-600 hover:bg-white hover:shadow-sm transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- 4. Summary & Checkout -->
            <div class="p-6 bg-white border-t border-gray-200 flex-shrink-0">
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600 font-medium">{{ __('transaction.subtotal') }}</span>
                        <span class="font-bold text-gray-900" x-text="formatRupiah(totalAmount)"></span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-gray-600 font-medium">{{ __('transaction.tax_10') }}</span>
                        <span class="font-bold text-gray-900" x-text="formatRupiah(totalAmount * 0.1)"></span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <span class="text-lg font-bold text-gray-900">{{ __('transaction.total') }}</span>
                        <span class="text-2xl font-extrabold text-brand-orange" x-text="formatRupiah(totalAmount * 1.1)"></span>
                    </div>
                </div>
                
                <button @click="openPaymentModal()" :disabled="cart.length === 0 || isProcessing" class="w-full h-[56px] bg-brand-orange text-white text-base font-bold rounded-xl shadow-sm hover:bg-[#E05A1F] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-orange transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <span x-show="!isProcessing">{{ __('pos.pay') }}</span>
                    <span x-show="isProcessing" style="display: none;" class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        {{ __('pos.processing') }}
                    </span>
                </button>
            </div>

        </aside>
        @endsection

    </div>

    <!-- Payment Modal -->
    <div x-show="paymentModalOpen" style="display: none;" class="fixed inset-0 z-[60] flex items-center justify-center" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="paymentModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" @click="paymentModalOpen = false"></div>
        
        <div x-show="paymentModalOpen" 
             x-transition:enter="ease-out duration-300" 
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave="ease-in duration-200" 
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
             class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-lg w-full m-4">
            
            <div class="bg-white px-6 pt-5 pb-6">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">{{ __('pos.choose_payment') }}</h3>
                    <button @click="paymentModalOpen = false" aria-label="Close modal" class="text-gray-400 hover:text-gray-900 transition-colors focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="mt-4 flex flex-col gap-3">
                    <button @click="paymentMethod = 'Cash'" :class="paymentMethod === 'Cash' ? 'border-brand-orange ring-1 ring-brand-orange bg-orange-50' : 'border-gray-200 hover:border-brand-orange hover:bg-gray-50'" class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all focus:outline-none">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-white border border-gray-100 shadow-sm mr-4">
                            <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div class="flex-1 text-left">
                            <h4 class="text-base font-bold text-gray-900">{{ __('pos.cash') }}</h4>
                            <p class="text-sm text-gray-500">{{ __('pos.cash_desc') }}</p>
                        </div>
                        <div x-show="paymentMethod === 'Cash'" class="text-brand-orange">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        </div>
                    </button>
                    
                    <button @click="paymentMethod = 'QRIS'" :class="paymentMethod === 'QRIS' ? 'border-brand-orange ring-1 ring-brand-orange bg-orange-50' : 'border-gray-200 hover:border-brand-orange hover:bg-gray-50'" class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all focus:outline-none">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-white border border-gray-100 shadow-sm mr-4">
                            <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </div>
                        <div class="flex-1 text-left">
                            <h4 class="text-base font-bold text-gray-900">{{ __('pos.qris') }}</h4>
                            <p class="text-sm text-gray-500">{{ __('pos.qris_desc') }}</p>
                        </div>
                        <div x-show="paymentMethod === 'QRIS'" class="text-brand-orange">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        </div>
                    </button>
                </div>
                
                <!-- QR Code Display -->
                <div x-show="paymentMethod === 'QRIS'" x-transition class="mb-6 bg-white border border-gray-200 rounded-xl p-6 flex flex-col items-center justify-center shadow-sm">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        <h4 class="text-sm font-extrabold text-gray-900">{{ __('pos.scan_qris') }}</h4>
                    </div>
                    <div class="bg-gray-50 p-2 rounded-xl shadow-inner border border-gray-100 mb-3">
                        <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(\App\Models\Setting::get('store_name', 'Store')) }}-' + Date.now()" alt="QRIS Code" class="w-40 h-40 object-contain rounded-lg">
                    </div>
                    <p class="text-xs font-semibold text-gray-500 text-center bg-gray-100 px-3 py-1 rounded-full mb-3">
                        {{ __('transaction.total') }}: <span class="text-brand-orange font-bold" x-text="formatRupiah(totalAmount * 1.1)"></span>
                    </p>
                    
                    <div class="bg-blue-50 border border-blue-200 p-3 rounded-lg w-full text-center">
                        <p class="text-xs text-blue-700 italic">
                            {{ __('pos.qris_simulation_note') }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-6 py-4 flex items-center justify-between border-t border-gray-200">
                <div class="text-lg font-bold text-gray-900" x-text="'{{ __('transaction.total') }}: ' + formatRupiah(totalAmount * 1.1)"></div>
                <button @click="processCheckout()" :disabled="!paymentMethod || isProcessing" class="px-6 py-2.5 bg-brand-orange text-white font-bold rounded-lg shadow-sm hover:bg-[#E05A1F] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-orange transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <span x-show="!isProcessing">{{ __('pos.confirm_payment') }}</span>
                    <span x-show="isProcessing" style="display: none;" class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        {{ __('pos.processing') }}
                    </span>
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('posApp', () => ({
                categories: @json($categories),
                products: @json($products),
                customers: @json($customers),
                selectedCategory: null,
                selectedCustomer: "{{ session('duplicate_customer_id', '') }}",
                cart: @json(session('duplicate_cart', [])),
                toasts: [],
                toastIdCounter: 0,
                mobileMenuOpen: false,
                cartOpen: {{ session('duplicate_cart') ? 'true' : 'false' }},
                paymentModalOpen: false,
                paymentMethod: 'Cash',
                isProcessing: false,
                orderType: '{{ session('duplicate_order_type', 'Dine In') }}',
                
                init() {
                    if (this.categories.length > 0) {
                        this.selectedCategory = this.categories[0].id;
                    }
                },

                get filteredProducts() {
                    if (this.selectedCategory === null) {
                        return this.products;
                    }
                    return this.products.filter(p => p.category_id === this.selectedCategory);
                },

                addToCart(product, qty) {
                    if (product.stock === 0) {
                        this.showToast('{{ __('pos.out_of_stock_msg') }}');
                        return;
                    }
                    
                    const cartId = product.id.toString();
                    const existing = this.cart.find(item => item.cartId === cartId);
                    
                    const currentCartQty = existing ? existing.quantity : 0;
                    if (currentCartQty + qty > product.stock) {
                        this.showToast('{{ __('pos.stock_not_enough') }}' + product.stock + '.');
                        return;
                    }
                    
                    if (existing) {
                        existing.quantity += qty;
                    } else {
                        this.cart.push({ ...product, cartId: cartId, quantity: qty });
                    }
                    this.showToast('{{ __('pos.success_add') }} ' + qty + ' ' + product.name);
                },

                increaseCartQty(cartId) {
                    const item = this.cart.find(i => i.cartId === cartId);
                    if (item) {
                        if (item.quantity < item.stock) {
                            item.quantity++;
                        } else {
                            this.showToast('{{ __('pos.max_stock_reached') }} ' + item.name);
                        }
                    }
                },

                decreaseCartQty(cartId) {
                    const item = this.cart.find(i => i.cartId === cartId);
                    if (item) {
                        if (item.quantity > 1) {
                            item.quantity--;
                        } else {
                            this.removeFromCart(cartId);
                        }
                    }
                },

                removeFromCart(cartId) {
                    this.cart = this.cart.filter(i => i.cartId !== cartId);
                },

                get totalAmount() {
                    return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
                },
                
                get cartTotalItems() {
                    return this.cart.reduce((total, item) => total + item.quantity, 0);
                },

                showToast(message) {
                    const id = this.toastIdCounter++;
                    this.toasts.push({ id, message });
                    setTimeout(() => {
                        this.toasts = this.toasts.filter(t => t.id !== id);
                    }, 2500);
                },

                formatRupiah(amount) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(amount);
                },

                openPaymentModal() {
                    if (this.cart.length === 0) return;
                    this.paymentMethod = 'Cash'; // default
                    this.paymentModalOpen = true;
                },

                async processCheckout() {
                    if (this.cart.length === 0) return;
                    this.isProcessing = true;

                    try {
                        const response = await fetch('/checkout', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                cart: this.cart,
                                order_type: this.orderType,
                                payment_method: this.paymentMethod,
                                customer_id: this.selectedCustomer === "" ? null : this.selectedCustomer
                            })
                        });

                        const result = await response.json();

                        if (response.ok && result.success) {
                            this.showToast('{{ __('pos.transaction_success') }}');
                            this.cart = []; // clear cart
                            this.paymentModalOpen = false;
                            // Redirect to receipt
                            window.location.href = `/receipt/${result.transaction_id}`;
                        } else {
                            let errorMsg = result.message || '{{ __('pos.payment_failed') }}';
                            if (result.errors) {
                                errorMsg = Object.values(result.errors)[0][0]; // get first validation error
                            }
                            this.showToast(errorMsg);
                            alert(errorMsg);
                        }
                    } catch (error) {
                        this.showToast('{{ __('pos.network_error') }}');
                    } finally {
                        this.isProcessing = false;
                    }
                }
            }));
        });
    </script>
</x-pos-layout>
