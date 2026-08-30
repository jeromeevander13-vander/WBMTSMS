<x-admin-layout>
    <div x-data="{ 
        showModal: false,
        staffList: [],
        newStaff: { name: '', role: '', shift: '09:00 AM - 05:00 PM', commission: '50', earnings: '0.00', status: 'On Duty' },
        getInitials(name) {
            if (!name) return 'ST';
            const parts = name.trim().split(' ');
            if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
            return name.substring(0, 2).toUpperCase();
        },
        addStaff() {
            if (!this.newStaff.name.trim() || !this.newStaff.role.trim()) return;
            this.staffList.push({
                id: Date.now(),
                name: this.newStaff.name,
                role: this.newStaff.role,
                shift: this.newStaff.shift || '09:00 AM - 05:00 PM',
                commission: this.newStaff.commission || '50',
                earnings: parseFloat(this.newStaff.earnings || 0).toFixed(2),
                status: this.newStaff.status || 'On Duty',
                initials: this.getInitials(this.newStaff.name)
            });
            this.newStaff = { name: '', role: '', shift: '09:00 AM - 05:00 PM', commission: '50', earnings: '0.00', status: 'On Duty' };
            this.showModal = false;
        },
        deleteStaff(id) {
            this.staffList = this.staffList.filter(s => s.id !== id);
        }
    }" class="space-y-6">

        <!-- Top Header Bar -->
        <div class="p-6 rounded-xl bg-slate-900 border border-slate-800 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-white mb-1">Staff management</h2>
                <p class="text-sm text-slate-400">Manage your team, shifts, and commission details.</p>
            </div>
            <button @click="showModal = true" class="px-5 py-2.5 rounded-lg bg-emerald-400/10 text-sm font-semibold text-emerald-300 transition-colors hover:bg-emerald-400/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>+ Add Staff Member</span>
            </button>
        </div>

        <!-- Roster Card Container -->
        <div class="p-6 rounded-xl bg-slate-900 border border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-300 uppercase tracking-[0.16em]">Active staff roster</h3>
                <span class="text-xs px-2.5 py-1 rounded-lg bg-emerald-400/10 text-emerald-300 border border-emerald-400/20 font-semibold" x-text="staffList.length + ' Members'"></span>
            </div>

            <!-- Empty State (No Built-in Staff) -->
            <div x-show="staffList.length === 0" class="p-12 text-center rounded-lg bg-slate-950 border border-dashed border-slate-700 space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center mx-auto text-3xl">
                    👥
                </div>
                <div class="max-w-md mx-auto">
                    <h4 class="text-lg font-bold text-white mb-1">No Staff Members Added Yet</h4>
                    <p class="text-sm text-gray-400 mb-6">Your salon team roster is currently empty. Click the button below to manually register your stylists, assign commission rates, and track shift schedules!</p>
                    <button @click="showModal = true" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-semibold rounded-xl text-sm transition-all shadow-lg shadow-emerald-500/25 inline-flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>+ Add Your First Staff Member</span>
                    </button>
                </div>
            </div>

            <!-- Added Staff Roster List -->
            <div x-show="staffList.length > 0" class="space-y-3">
                <template x-for="staff in staffList" :key="staff.id">
                    <div class="p-4 rounded-xl bg-gray-950 border border-white/5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-emerald-500/30 transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-300 font-bold flex items-center justify-center border border-emerald-500/30" x-text="staff.initials"></div>
                            <div>
                                <h4 class="text-base font-semibold text-white" x-text="staff.name"></h4>
                                <span class="text-xs text-gray-400" x-text="staff.role + ' • Shift: ' + staff.shift"></span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-6">
                            <div>
                                <span class="text-[10px] uppercase text-gray-400 block font-semibold">Commission</span>
                                <span class="text-sm font-semibold text-emerald-300" x-text="staff.commission + '% Rate'"></span>
                            </div>

                            <div>
                                <span class="text-[10px] uppercase text-gray-400 block font-semibold">Weekly Earnings</span>
                                <span class="text-base font-bold text-emerald-400" x-text="'₱' + staff.earnings"></span>
                            </div>

                            <span class="px-2.5 py-1 rounded text-xs border font-medium"
                                  :class="{
                                      'bg-emerald-500/10 text-emerald-400 border-emerald-500/20': staff.status === 'On Duty',
                                      'bg-purple-500/10 text-purple-400 border-purple-500/20': staff.status === 'With Client',
                                      'bg-amber-500/10 text-amber-400 border-amber-500/20': staff.status === 'On Break',
                                      'bg-gray-800 text-gray-300 border-white/10': staff.status === 'Scheduled'
                                  }"
                                  x-text="staff.status">
                            </span>

                            <button @click="deleteStaff(staff.id)" class="text-gray-500 hover:text-red-400 p-1.5 rounded-lg hover:bg-red-500/10 transition-colors" title="Delete Staff Member">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Add Staff Modal -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @keydown.escape.window="showModal = false">
            <div class="bg-slate-900 border border-slate-800 rounded-xl w-full max-w-lg p-6 space-y-5 shadow-2xl" @click.away="showModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <span class="text-emerald-400">👤</span> Add Staff Member
                    </h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-white text-xl font-bold">&times;</button>
                </div>

                <form @submit.prevent="addStaff()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Full Name *</label>
                        <input type="text" x-model="newStaff.name" placeholder="e.g. Jerome Evander Mantilla, Marcus Vance..." required class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Role / Specialty *</label>
                            <input type="text" x-model="newStaff.role" placeholder="e.g. Senior Hair Stylist" required class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Shift Hours</label>
                            <input type="text" x-model="newStaff.shift" placeholder="09:00 AM - 05:00 PM" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Commission (%)</label>
                            <input type="number" min="0" max="100" x-model="newStaff.commission" placeholder="55" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Weekly Earnings (₱)</label>
                            <input type="number" step="0.01" min="0" x-model="newStaff.earnings" placeholder="850.00" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Status</label>
                            <select x-model="newStaff.status" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 transition-colors">
                                <option value="On Duty">On Duty</option>
                                <option value="With Client">With Client</option>
                                <option value="On Break">On Break</option>
                                <option value="Scheduled">Scheduled</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <button type="button" @click="showModal = false" class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium rounded-xl transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-sm font-semibold rounded-xl transition-all shadow-lg shadow-emerald-500/20">
                            Save Staff Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
