<x-tenant-layout title="Service Menu">
    <div x-data="{ showModal: false, services: {{ json_encode($services) }} }" class="space-y-8">

        <!-- Top Header Bar -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 sm:p-8">
            <div class="absolute -right-16 -top-20 h-48 w-48 rounded-full bg-pink-500/10 blur-3xl"></div>
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-pink-300">Catalog management</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-3xl">Service menu</h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">Manage what clients can discover and book across your salon and approved branches.</p>
            </div>
            <button @click="showModal = true" class="relative mt-5 inline-flex items-center gap-2 rounded-lg bg-pink-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-pink-500/20 transition hover:bg-pink-400 sm:absolute sm:right-8 sm:top-8 sm:mt-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Add service</span>
            </button>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-lg bg-emerald-400/10 border border-emerald-400/20 text-sm text-emerald-300">{{ session('success') }}</div>
        @endif

        <div class="flex flex-col gap-4 rounded-xl border border-slate-800 bg-slate-900/70 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Showing services</span>
                <span class="rounded-lg border border-pink-400/20 bg-pink-400/10 px-2.5 py-1 text-xs font-semibold text-pink-300" x-text="services.length + ' listed'"></span>
            </div>
        </div>

        <!-- Empty State (No Built-in Services) -->
        <div x-show="services.length === 0" class="rounded-2xl border border-dashed border-slate-700 bg-slate-900 px-6 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-pink-400/20 bg-pink-500/10 text-pink-300">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M6 4h12M6 20h12M8 4v4a4 4 0 004 4 4 4 0 004-4V4M8 20v-4a4 4 0 014-4 4 4 0 014 4v4"/></svg>
            </div>
            <div class="max-w-md mx-auto">
                <h3 class="mb-1 mt-4 text-lg font-bold text-white">No services in this view</h3>
                <p class="mb-6 text-sm text-slate-400">Add a service and assign it to the salon or an approved branch.</p>
                <button @click="showModal = true" class="inline-flex items-center gap-2 rounded-lg bg-pink-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-pink-500/20 transition hover:bg-pink-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Add service</span>
                </button>
            </div>
        </div>

        <!-- Manually Added Services Grid -->
        <div x-show="services.length > 0" class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            <template x-for="service in services" :key="service.id">
                <div class="group flex min-h-40 flex-col justify-between gap-5 rounded-2xl border border-slate-800 bg-slate-900 p-5 transition hover:-translate-y-0.5 hover:border-pink-400/30 hover:shadow-xl hover:shadow-black/20 sm:flex-row sm:items-center">
                    <template x-if="service.image_path">
                        <img :src="'{{ asset('storage') }}/' + service.image_path" :alt="service.name" class="h-24 w-24 rounded-xl border border-white/10 object-cover">
                    </template>
                    <div class="min-w-0 flex-1 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="text-lg font-semibold text-white" x-text="service.name"></h4>
                            <span class="rounded-md border border-pink-400/20 bg-pink-400/10 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-pink-300" x-text="service.category"></span>
                        </div>
                        <p class="text-sm text-slate-400" x-text="service.description || 'No description provided.'"></p>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                            <span x-text="service.duration + ' minutes'"></span>
                            <span class="text-slate-700">•</span>
                            <span class="text-indigo-300" x-text="service.branch ? service.branch.branch_name : 'Main salon'"></span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                        <span class="text-xl font-bold text-pink-300" x-text="'₱' + service.price"></span>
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
</x-tenant-layout>

