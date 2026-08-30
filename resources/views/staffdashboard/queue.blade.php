<x-dynamic-component :component="request()->routeIs('admin.*') ? 'admin-layout' : 'staff-layout'" title="Queue">
    <div x-data="{
        showModal: false,
        queue: @json($queue),
        newClient: { name: '', phone: '', service: '', staff: 'Next Available' },
        checkInClient() {
            if (!this.newClient.name.trim() || !this.newClient.service) return;

            this.queue.push({
                id: 'Q-' + (107 + this.queue.length - 3),
                name: this.newClient.name.trim(),
                service: this.newClient.service,
                staff: this.newClient.staff,
                wait: 0,
                status: 'Just Checked In',
                state: 'new'
            });
            this.newClient = { name: '', phone: '', service: '', staff: 'Next Available' };
            this.showModal = false;
        }
    }" class="space-y-6">
        <div class="p-6 rounded-2xl bg-gray-900 border border-white/10 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white mb-1">Walk-ins & Appointment Queueing</h2>
                <p class="text-sm text-gray-400">Live waiting queue, estimated service times, and chair assignments.</p>
            </div>
            <button @click="showModal = true" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-500 text-white font-medium rounded-xl text-sm transition-colors shadow-lg shadow-amber-500/20 cursor-pointer">
                <span>+ Check In Walk-in Client</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl bg-gray-900 border border-white/5">
                <span class="text-xs text-gray-400 block mb-1">Queue Status</span>
                <span class="text-2xl font-bold text-amber-400" x-text="queue.length + ' Waiting'"></span>
            </div>
            <div class="p-4 rounded-xl bg-gray-900 border border-white/5">
                <span class="text-xs text-gray-400 block mb-1">Average Wait Time</span>
                <span class="text-2xl font-bold text-white">0 Mins</span>
            </div>
            <div class="p-4 rounded-xl bg-gray-900 border border-white/5">
                <span class="text-xs text-gray-400 block mb-1">Next Free Chair</span>
                <span class="text-2xl font-bold text-emerald-400">None Available</span>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-gray-900 border border-white/5 space-y-4">
            <h3 class="text-lg font-bold text-white">Live Queue Board</h3>

            <div class="space-y-3">
                <template x-for="client in queue" :key="client.id">
                    <div class="p-4 rounded-xl bg-gray-950 border flex items-center justify-between gap-4" :class="client.state === 'active' ? 'border-amber-500/30' : client.state === 'new' ? 'border-emerald-500/30' : 'border-white/5'">
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1.5 rounded-lg bg-gray-800 text-gray-300 font-mono font-bold text-sm" x-text="'#' + client.id"></span>
                        <div>
                            <h4 class="text-base font-semibold text-white" x-text="client.name"></h4>
                            <span class="text-xs text-gray-400" x-text="client.date ? client.service + ' • ' + client.date + ' at ' + client.time : client.service + ' • ' + client.staff"></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-gray-400 font-mono" x-text="client.wait ? 'Est: ' + client.wait + ' mins' : 'Est: now'"></span>
                        <span class="px-3 py-1 rounded-lg text-xs font-semibold" :class="client.state === 'active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : client.state === 'new' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : client.state === 'waiting' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'bg-gray-800 text-gray-400'" x-text="client.status"></span>
                    </div>
                    </div>
                </template>
                <p x-show="queue.length === 0" class="p-8 text-center text-sm text-gray-500">No clients are waiting.</p>
            </div>
        </div>

        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @keydown.escape.window="showModal = false">
            <div class="bg-gray-900 border border-white/10 rounded-2xl w-full max-w-lg p-6 space-y-5 shadow-2xl" @click.away="showModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <h3 class="text-lg font-bold text-white">Check In Walk-in Client</h3>
                    <button @click="showModal = false" type="button" class="text-gray-400 hover:text-white text-xl font-bold" aria-label="Close">&times;</button>
                </div>

                <form @submit.prevent="checkInClient()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Client Name *</label>
                        <input type="text" x-model="newClient.name" required autofocus placeholder="e.g. Taylor Morgan" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-amber-500 transition-colors">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Phone</label>
                            <input type="tel" x-model="newClient.phone" placeholder="Optional" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-amber-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Service *</label>
                            <input type="text" x-model="newClient.service" required placeholder="Enter service" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-amber-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Stylist Preference</label>
                        <input type="text" x-model="newClient.staff" placeholder="Optional stylist" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-amber-500 transition-colors">
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <button type="button" @click="showModal = false" class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium rounded-xl transition-colors">Cancel</button>
                        <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold rounded-xl transition-colors shadow-lg shadow-amber-500/20">Check In Client</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-dynamic-component>
