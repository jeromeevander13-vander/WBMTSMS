<x-dynamic-component :component="request()->routeIs('admin.*') ? 'admin-layout' : 'staff-layout'" title="POS">
    <div x-data="{
        services: @js($services->map(fn ($service) => [
            'name' => $service->name,
            'category' => $service->category,
            'price' => (float) $service->price,
            'duration' => $service->duration,
            'description' => $service->description,
        ])->values()),
        cart: [],
        serviceModal: false,
        cashModal: false,
        cashReceived: '',
        receipt: null,
        get subtotal() {
            return this.cart.reduce((total, item) => total + item.price, 0);
        },
        get total() {
            return this.subtotal;
        },
        get change() {
            return Math.max(0, Number(this.cashReceived || 0) - this.total);
        },
        addToCart(service) {
            this.cart.push({ name: service.name, price: Number(service.price), type: 'Service' });
            this.receipt = null;
            this.serviceModal = false;
        },
        removeFromCart(index) {
            this.cart.splice(index, 1);
            this.receipt = null;
        },
        completeCashSale() {
            if (Number(this.cashReceived || 0) < this.total || this.cart.length === 0) return;
            this.$refs.saleForm.submit();
        },
        formatMoney(amount) {
            return '₱' + Number(amount).toFixed(2);
        }
    }" class="space-y-6">
        <div class="p-6 rounded-2xl bg-gray-900 border border-white/10 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white mb-1">Software Point of Sale (POS)</h2>
                <p class="text-sm text-gray-400">Cash recording and client checkout.</p>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-blue-500/10 text-blue-300 border border-blue-500/20 text-xs font-semibold">Terminal #01 Active</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Item Catalog -->
            <div class="lg:col-span-2 space-y-4">
                <div class="p-8 rounded-2xl bg-gray-900 border border-dashed border-white/10 text-center">
                    <h3 class="text-sm font-bold text-white uppercase tracking-wider">Service Selection</h3>
                    <p class="text-sm text-gray-400 mt-2">Choose a service to add it to the current sale.</p>
                    <button type="button" @click="serviceModal = true" class="inline-block mt-4 px-4 py-2 bg-pink-600 hover:bg-pink-500 text-white text-sm font-semibold rounded-xl">Choose Services</button>
                </div>
            </div>

            <!-- Right Col: Cart & Checkout -->
            <div class="p-6 rounded-2xl bg-gray-900 border border-white/5 flex flex-col justify-between space-y-6">
                <div>
                    <h3 class="text-base font-bold text-white mb-4 pb-3 border-b border-white/10 flex justify-between items-center">
                        <span>Current Cart</span>
                        <span class="text-xs text-gray-400 font-normal">Client: Walk-in</span>
                    </h3>

                    <div x-show="cart.length > 0" class="space-y-3">
                        <template x-for="(item, index) in cart" :key="index">
                            <div class="flex justify-between items-center text-sm text-white gap-3">
                            <div>
                                <h4 class="font-medium" x-text="item.name"></h4>
                                <span class="text-xs text-gray-400" x-text="'1x ' + item.type"></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold" x-text="formatMoney(item.price)"></span>
                                <button type="button" @click="removeFromCart(index)" class="text-gray-500 hover:text-red-400 text-lg leading-none" title="Remove item" aria-label="Remove item">&times;</button>
                            </div>
                            </div>
                        </template>
                    </div>
                    <p x-show="cart.length === 0" class="py-6 text-center text-sm text-gray-500">Cart is empty. Select a service to begin.</p>
                </div>

                <div class="space-y-4 pt-4 border-t border-white/10">
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between text-gray-400">
                            <span>Subtotal</span>
                            <span x-text="formatMoney(subtotal)"></span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-white pt-2 border-t border-white/5">
                            <span>Total Due</span>
                            <span class="text-blue-400" x-text="formatMoney(total)"></span>
                        </div>
                    </div>

                    <div>
                        <button type="button" @click="cashModal = true" :disabled="cart.length === 0" class="w-full py-3 bg-emerald-600 hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-40 text-white font-semibold rounded-xl text-xs transition-colors shadow-lg shadow-emerald-500/20">
                            Cash Payment
                        </button>
                    </div>

                    <div x-show="receipt" x-cloak class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-300">
                        <p class="font-semibold">Cash sale completed</p>
                        <p x-text="'Change due: ' + formatMoney(receipt.change)"></p>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="serviceModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @keydown.escape.window="serviceModal = false">
            <div class="bg-gray-900 border border-white/10 rounded-2xl w-full max-w-2xl p-6 space-y-5 shadow-2xl" @click.away="serviceModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div>
                        <h3 class="text-lg font-bold text-white">Choose a Service</h3>
                        <p class="text-xs text-gray-400 mt-1">Select a service to add it to the current cart.</p>
                    </div>
                    <button type="button" @click="serviceModal = false" class="text-gray-400 hover:text-white text-xl font-bold" aria-label="Close">&times;</button>
                </div>

                <div x-show="services.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[28rem] overflow-y-auto pr-1">
                    <template x-for="service in services" :key="service.name + service.category">
                        <button type="button" @click="addToCart(service)" class="text-left p-4 rounded-xl bg-gray-950 border border-white/10 hover:border-pink-500/50 hover:bg-pink-500/5 transition-colors">
                            <div class="flex justify-between items-start gap-3">
                                <div>
                                    <h4 class="font-semibold text-white" x-text="service.name"></h4>
                                    <p class="text-xs text-gray-400 mt-1" x-text="service.category"></p>
                                </div>
                                <span class="font-bold text-pink-300 whitespace-nowrap" x-text="formatMoney(service.price)"></span>
                            </div>
                            <p x-show="service.description" class="text-xs text-gray-500 mt-3" x-text="service.description"></p>
                            <p class="text-xs text-gray-500 mt-2" x-text="service.duration + ' minutes'"></p>
                        </button>
                    </template>
                </div>
                <p x-show="services.length === 0" class="py-8 text-center text-sm text-gray-500">No services are available yet. Add services in the Service Menu.</p>
            </div>
        </div>

        <div x-show="cashModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @keydown.escape.window="cashModal = false">
            <div class="bg-gray-900 border border-white/10 rounded-2xl w-full max-w-md p-6 space-y-5 shadow-2xl" @click.away="cashModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div>
                        <h3 class="text-lg font-bold text-white">Cash Payment</h3>
                        <p class="text-xs text-gray-400 mt-1">Enter the money received from the client.</p>
                    </div>
                    <button type="button" @click="cashModal = false" class="text-gray-400 hover:text-white text-xl font-bold" aria-label="Close">&times;</button>
                </div>

                <div class="flex justify-between items-center p-4 rounded-xl bg-gray-950 border border-white/5">
                    <span class="text-sm text-gray-400">Total due</span>
                    <span class="text-2xl font-bold text-white" x-text="formatMoney(total)"></span>
                </div>

                <form x-ref="saleForm" method="POST" action="{{ route('tenant.pos.sales.store') }}" @submit.prevent="completeCashSale()" class="space-y-4">
                    @csrf
                    <input type="hidden" name="items" :value="JSON.stringify(cart)">
                    <input type="hidden" name="total" :value="total">
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Cash Received *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-2.5 text-gray-400">₱</span>
                            <input type="number" name="cash_received" min="0" step="0.01" x-model="cashReceived" required autofocus placeholder="0.00" class="w-full pl-8 pr-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>
                        <p x-show="cashReceived && Number(cashReceived) < total" class="text-xs text-red-400 mt-2">Amount received is less than the total due.</p>
                        <p x-show="cashReceived && Number(cashReceived) >= total" class="text-xs text-emerald-400 mt-2" x-text="'Change: ' + formatMoney(change)"></p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <button type="button" @click="cashModal = false" class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium rounded-xl transition-colors">Cancel</button>
                        <button type="submit" :disabled="!cashReceived || Number(cashReceived) < total" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-40 text-white text-sm font-semibold rounded-xl transition-colors">Complete Cash Sale</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-dynamic-component>
