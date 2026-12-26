<x-tenant-layout :title="auth()->user()?->role === 'salon_owner' ? 'Business Analytics & Reports' : 'Shift Sales Reports'">
    <div class="space-y-6">
        <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-wider {{ auth()->user()?->role === 'salon_owner' ? 'text-purple-400' : 'text-emerald-400' }}">
                    {{ auth()->user()?->role === 'salon_owner' ? 'Owner Business Analytics' : 'Staff Shift Ledger' }}
                </span>
            </div>
            <h2 class="text-2xl font-bold tracking-tight text-white mt-1">
                {{ auth()->user()?->role === 'salon_owner' ? 'Business Analytics & Sales Reports' : 'Recorded Shift Transactions' }}
            </h2>
            <p class="text-sm text-slate-400 mt-1">
                {{ auth()->user()?->role === 'salon_owner' ? 'Comprehensive revenue tracking, cashier breakdowns, and POS transaction history.' : 'All payments recorded during your salon shift.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-6 rounded-xl bg-slate-900 border border-slate-800">
                <span class="text-xs text-slate-500 block mb-2 font-semibold uppercase tracking-[0.16em]">Gross revenue</span>
                <span class="text-3xl font-semibold tracking-tight text-emerald-300">₱{{ number_format($sales->sum('total'), 2) }}</span>
                <span class="text-xs text-slate-500 block mt-2">{{ $sales->count() }} cash sale(s)</span>
            </div>
            <div class="p-6 rounded-xl bg-slate-900 border border-slate-800">
                <span class="text-xs text-slate-500 block mb-2 font-semibold uppercase tracking-[0.16em]">Services performed</span>
                <span class="text-3xl font-semibold tracking-tight text-indigo-300">{{ $sales->sum(fn ($sale) => count($sale->items ?? [])) }}</span>
                <span class="text-xs text-slate-500 block mt-2">Services sold through POS</span>
            </div>
            <div class="p-6 rounded-xl bg-slate-900 border border-slate-800">
                <span class="text-xs text-slate-500 block mb-2 font-semibold uppercase tracking-[0.16em]">Cash sales share</span>
                <span class="text-3xl font-semibold tracking-tight text-pink-300">100%</span>
                <span class="text-xs text-slate-500 block mt-2">Recorded POS revenue</span>
            </div>
        </div>

        <div class="p-6 rounded-xl bg-slate-900 border border-slate-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-white">Cash Sale History</h3>
                    <p class="text-sm text-slate-500 mt-1">Completed payments from the POS.</p>
                </div>
            </div>
            @forelse ($sales as $sale)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-4 border-t border-white/10 text-sm">
                    <div>
                        <p class="font-semibold text-white">{{ $sale->created_at->format('M d, Y g:i A') }}</p>
                        <p class="text-xs text-gray-400 mt-1">Cashier: {{ $sale->cashier->name }}</p>
                    </div>
                    <div class="sm:text-right">
                        <p class="font-bold text-emerald-300">₱{{ number_format($sale->total, 2) }}</p>
                        <p class="text-xs text-gray-500 mt-1">Received ₱{{ number_format($sale->cash_received, 2) }} | Change ₱{{ number_format($sale->change, 2) }}</p>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-500 border-t border-white/10">No cash sales recorded yet.</p>
            @endforelse
        </div>
    </div>
</x-tenant-layout>

