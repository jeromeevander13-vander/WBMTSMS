<x-admin-layout>
    <div x-data="{ 
        showModal: false,
        services: {{ json_encode($services) }},
        newService: { name: '', category: 'Hair Care', price: '', duration: '', description: '' },
        addService() {}
    }" class="space-y-6">

        <!-- Top Header Bar -->
        <div class="p-6 rounded-xl bg-slate-900 border border-slate-800 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-white mb-1">Service menu</h2>
                <p class="text-sm text-slate-400">Manage the services clients can discover and book.</p>
            </div>
            <button @click="showModal = true" class="px-5 py-2.5 rounded-lg bg-pink-500/10 text-sm font-semibold text-pink-300 transition-colors hover:bg-pink-500/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>+ Add New Service</span>
            </button>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-lg bg-emerald-400/10 border border-emerald-400/20 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif

        <!-- Service Summary Badge -->
        <div class="flex items-center justify-between px-1">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-[0.16em]">Your salon services</span>
                <span class="text-xs px-2.5 py-1 rounded-lg bg-pink-400/10 text-pink-300 border border-pink-400/20 font-semibold" x-text="services.length + ' Added'"></span>
            </div>
        </div>

        <!-- Empty State (No Built-in Services) -->
        <div x-show="services.length === 0" class="p-12 text-center rounded-xl bg-slate-900 border border-dashed border-slate-700 space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-pink-500/10 text-pink-400 flex items-center justify-center mx-auto text-3xl">
                ✂️
            </div>
            <div class="max-w-md mx-auto">
                <h3 class="text-lg font-bold text-white mb-1">No Services Added Yet</h3>
                <p class="text-sm text-gray-400 mb-6">Your service catalog is empty. Click the button below to manually add your own custom service names, pricing, and durations!</p>
                <button @click="showModal = true" class="px-6 py-3 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-500 hover:to-purple-500 text-white font-semibold rounded-xl text-sm transition-all shadow-lg shadow-pink-500/25 inline-flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>+ Add Your First Service</span>
                </button>
            </div>
        </div>

        <!-- Manually Added Services Grid -->
        <div x-show="services.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <template x-for="service in services" :key="service.id">
                <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 hover:border-pink-400/30 transition-all flex items-center justify-between gap-4">
                    <template x-if="service.image_path">
                        <img :src="'{{ asset('storage') }}/' + service.image_path" :alt="service.name" class="w-16 h-16 rounded-lg object-cover border border-white/10">
                    </template>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <h4 class="text-base font-semibold text-white" x-text="service.name"></h4>
                            <span class="text-[10px] uppercase px-2 py-0.5 rounded font-semibold bg-purple-500/10 text-purple-300 border border-purple-500/20" x-text="service.category"></span>
                        </div>
                        <p class="text-xs text-gray-400" x-text="service.duration + ' Mins • ' + service.description"></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-lg font-extrabold text-pink-400" x-text="'₱' + service.price"></span>
                        <form method="POST" action="{{ route('admin.services.destroy', ['service' => '__SERVICE_ID__']) }}" x-bind:action="'{{ route('admin.services.destroy', ['service' => '__SERVICE_ID__']) }}'.replace('__SERVICE_ID__', service.id)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-500 hover:text-red-400 p-1.5 rounded-lg hover:bg-red-500/10 transition-colors" title="Delete Service">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 01-1-1h-4a1 1 0 01-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </template>
        </div>

        <!-- Add New Service Modal -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @keydown.escape.window="showModal = false">
            <div class="bg-slate-900 border border-slate-800 rounded-xl w-full max-w-lg p-6 space-y-5 shadow-2xl" @click.away="showModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <span class="text-pink-400">✨</span> Add New Salon Service
                    </h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-white text-xl font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Service Name *</label>
                        <input type="text" name="name" x-model="newService.name" placeholder="e.g. Haircut & Styling, Gel Manicure..." required class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-pink-500 transition-colors">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Category</label>
                            <select name="category" x-model="newService.category" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-pink-500 transition-colors">
                                <option value="Hair Care">Hair Care</option>
                                <option value="Nail Care">Nail Care</option>
                                <option value="Facial & Spa">Facial & Spa</option>
                                <option value="Makeup & Brows">Makeup & Brows</option>
                                <option value="Massage">Massage</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Price (₱) *</label>
                            <input type="number" name="price" step="0.01" min="0" x-model="newService.price" placeholder="45.00" required class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-pink-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label for="service-image" class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Service Image</label>
                        <input id="service-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full px-3 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-gray-300 file:mr-3 file:px-3 file:py-1.5 file:border-0 file:rounded-lg file:bg-pink-600 file:text-white file:text-xs file:font-semibold">
                        <p class="text-xs text-gray-500 mt-1.5">JPG, PNG, or WEBP up to 2 MB.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Duration (Minutes)</label>
                            <input type="number" name="duration" step="5" min="5" x-model="newService.duration" placeholder="45" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-pink-500 transition-colors">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 uppercase tracking-wider mb-1.5">Details / Description</label>
                            <input type="text" name="description" x-model="newService.description" placeholder="e.g. Includes hair wash" class="w-full px-4 py-2.5 bg-gray-950 border border-white/10 rounded-xl text-sm text-white focus:outline-none focus:border-pink-500 transition-colors">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                        <button type="button" @click="showModal = false" class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm font-medium rounded-xl transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-500 hover:to-purple-500 text-white text-sm font-medium rounded-xl transition-all shadow-lg shadow-pink-500/20">
                            Save Service
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
