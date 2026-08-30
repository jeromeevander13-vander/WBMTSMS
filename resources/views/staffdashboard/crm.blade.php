<x-dynamic-component :component="request()->routeIs('admin.*') ? 'admin-layout' : 'staff-layout'" title="CRM">
    <div x-data="{
        showModal: false,
        showProgramModal: false,
        notice: '',
        loyaltyProgram: {
            spendRequired: 30,
            stampsRequired: 5,
            reward: 'Free Hair Treatment'
        },
        programDraft: {
            spendRequired: 30,
            stampsRequired: 5,
            reward: 'Free Hair Treatment'
        },
        clients: [],
        newClient: { name: '', phone: '' },
        registerClient() {
            if (!this.newClient.name.trim()) return;
            this.clients.push({
                id: Date.now(),
                name: this.newClient.name.trim(),
                phone: this.newClient.phone.trim(),
                visits: 0,
                spent: 0,
                lastVisit: 'No visits yet',
                stamps: 0
            });
            this.newClient = { name: '', phone: '' };
            this.showModal = false;
            this.notice = 'Client registered successfully.';
        },
        editProgram() {
            this.programDraft = { ...this.loyaltyProgram };
            this.showProgramModal = true;
        },
        saveProgram() {
            if (!this.programDraft.reward.trim()) return;
            this.loyaltyProgram = {
                spendRequired: Number(this.programDraft.spendRequired),
                stampsRequired: Number(this.programDraft.stampsRequired),
                reward: this.programDraft.reward.trim()
            };
            this.showProgramModal = false;
            this.notice = 'Loyalty program updated. Existing client records were kept.';
        },
        addStamp(client) {
            if (client.stamps >= this.loyaltyProgram.stampsRequired) return;
            client.stamps++;
            client.visits++;
            client.lastVisit = 'Just now';
            this.notice = client.name + ' received a loyalty stamp.';
        },
        redeemReward(client) {
            if (client.stamps < this.loyaltyProgram.stampsRequired) return;
            client.stamps = 0;
            this.notice = this.loyaltyProgram.reward + ' redeemed for ' + client.name + '.';
        }
    }" class="space-y-6">
        <div class="p-6 rounded-2xl bg-gray-900 border border-white/10 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white mb-1">CRM & Digital Loyalty Cards</h2>
                <p class="text-sm text-gray-400">Isolated customer records & automated virtual stamp rewards per salon.</p>
            </div>
            <button type="button" @click="showModal = true" class="px-4 py-2.5 bg-orange-600 hover:bg-orange-500 text-white font-medium rounded-xl text-sm transition-colors shadow-lg shadow-orange-500/20 cursor-pointer">
                + Register New Client
            </button>
        </div>

        <div x-show="notice" x-transition class="px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-sm text-emerald-300" x-text="notice"></div>

        <div class="p-6 rounded-2xl bg-gradient-to-r from-orange-500/10 to-amber-500/10 border border-orange-500/20 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-orange-500/20 text-orange-400 font-bold text-xl flex items-center justify-center">🎁</div>
                <div class="flex-1">
                    <h3 class="text-base font-bold text-white">Active Salon Loyalty Program</h3>
                    <p class="text-xs text-gray-300" x-text="'Rule: Earn 1 stamp per visit (₱' + loyaltyProgram.spendRequired + '+ spent). Reach ' + loyaltyProgram.stampsRequired + ' stamps to unlock ' + loyaltyProgram.reward + '!' "></p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 md:shrink-0">
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-orange-500/20 text-orange-300 border border-orange-500/30">Auto-Stamp System</span>
                    <button type="button" @click="editProgram()" class="px-3 py-1.5 bg-orange-600 hover:bg-orange-500 text-white text-xs font-semibold rounded-xl transition-colors">Edit Rule</button>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-gray-900 border border-white/5 space-y-4">
            <h3 class="text-lg font-bold text-white">Registered Salon Customers</h3>

            <div x-show="clients.length > 0" class="space-y-3">
                <template x-for="client in clients" :key="client.id">
                    <div class="p-4 rounded-xl bg-gray-950 border flex flex-col sm:flex-row sm:items-center justify-between gap-4" :class="client.stamps >= loyaltyProgram.stampsRequired ? 'border-emerald-500/30' : 'border-white/5'">
                    <div>
                        <h4 class="text-base font-semibold text-white" x-text="client.name"></h4>
                        <span class="text-xs text-gray-400" x-text="client.visits + ' Total Visits • Total Spent: ₱' + client.spent.toFixed(2) + ' • Last Visit: ' + client.lastVisit"></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-lg text-xs font-bold border" :class="client.stamps >= loyaltyProgram.stampsRequired ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-orange-500/10 text-orange-400 border-orange-500/20'" x-text="client.stamps >= loyaltyProgram.stampsRequired ? loyaltyProgram.stampsRequired + ' / ' + loyaltyProgram.stampsRequired + ' Reward Ready!' : client.stamps + ' / ' + loyaltyProgram.stampsRequired + ' Stamps'"></span>
                        <button type="button" @click="addStamp(client)" :disabled="client.stamps >= loyaltyProgram.stampsRequired" class="px-3 py-1 bg-gray-800 hover:bg-gray-700 disabled:opacity-40 disabled:cursor-not-allowed text-xs text-gray-300 rounded-lg">Add Stamp</button>
                        <button type="button" x-show="client.stamps >= loyaltyProgram.stampsRequired" @click="redeemReward(client)" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 text-xs text-white rounded-lg font-semibold">Redeem Reward</button>
                    </div>
                    </div>
                </template>
            </div>
            <p x-show="clients.length === 0" class="py-8 text-center text-sm text-gray-500">No clients registered yet.</p>
        </div>

        <div x-show="showProgramModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @keydown.escape.window="showProgramModal = false">
            <div class="bg-gray-900 border border-white/10 rounded-2xl w-full max-w-lg p-6 space-y-5 shadow-2xl" @click.away="showProgramModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div>
                        <h3 class="text-lg font-bold text-white">Edit Loyalty Program</h3>
                        <p class="text-xs text-gray-400 mt-1">Your saved reward settings stay active for this salon.</p>
                    </div>
                    <button type="button" @click="showProgramModal = false" class="text-gray-400 hover:text-white text-xl font-bold" aria-label="Close">&times;</button>
                </div>

                <form @submit.prevent="saveProgram()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Reward Description *</label>
                        <input type="text" x-model="programDraft.reward" required placeholder="e.g. Free Hair Treatment or ₱500 Off" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition-colors">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Stamps Required</label>
                            <input type="number" min="1" max="50" x-model.number="programDraft.stampsRequired" required class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Minimum Spend (₱)</label>
                            <input type="number" min="0" step="0.01" x-model.number="programDraft.spendRequired" required class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition-colors">
                        </div>
                    </div>
                    <div class="p-3 rounded-xl bg-orange-500/10 border border-orange-500/20 text-xs text-orange-200" x-text="'Example: A client earns 1 stamp whenever they spend ₱' + programDraft.spendRequired + ' or more. After ' + programDraft.stampsRequired + ' stamps, they receive ' + (programDraft.reward || 'your chosen reward') + '.'"></div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <button type="button" @click="showProgramModal = false" class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium rounded-xl transition-colors">Cancel</button>
                        <button type="submit" class="px-5 py-2.5 bg-orange-600 hover:bg-orange-500 text-white text-sm font-semibold rounded-xl transition-colors">Save Loyalty Program</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @keydown.escape.window="showModal = false">
            <div class="bg-gray-900 border border-white/10 rounded-2xl w-full max-w-md p-6 space-y-5 shadow-2xl" @click.away="showModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <h3 class="text-lg font-bold text-white">Register New Client</h3>
                    <button type="button" @click="showModal = false" class="text-gray-400 hover:text-white text-xl font-bold" aria-label="Close">&times;</button>
                </div>

                <form @submit.prevent="registerClient()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Full Name *</label>
                        <input type="text" x-model="newClient.name" required autofocus placeholder="e.g. Taylor Morgan" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Phone Number</label>
                        <input type="tel" x-model="newClient.phone" placeholder="Optional" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-orange-500 transition-colors">
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <button type="button" @click="showModal = false" class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium rounded-xl transition-colors">Cancel</button>
                        <button type="submit" class="px-5 py-2.5 bg-orange-600 hover:bg-orange-500 text-white text-sm font-semibold rounded-xl transition-colors">Register Client</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-dynamic-component>
