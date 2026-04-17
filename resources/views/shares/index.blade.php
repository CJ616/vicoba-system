@extends('layouts.app')

@section('title', 'Contributions Ledger')
@section('header', 'Flexible Shares & Contributions')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Left Column: Actions -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Deposit Panel -->
        <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl">
            <h3 class="text-lg font-bold text-white mb-2">Record Share Purchase</h3>
            <p class="text-sm text-slate-400 mb-6">Log a flexible contribution. It will pend verification.</p>
            
            <form action="{{ route('shares.purchase') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Member</label>
                    <select name="user_id" class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-4 py-3 text-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                        <option value="">Select Member...</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}">{{ $member->first_name }} {{ $member->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Amount (TZS)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-500 font-bold">TSh</span>
                        <input type="number" name="amount" class="w-full bg-slate-950 border border-slate-700/80 rounded-xl pl-12 pr-4 py-3 text-white font-bold focus:outline-none focus:ring-2 focus:ring-brand-500/50" placeholder="10,000">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Notes</label>
                    <textarea name="notes" rows="2" class="w-full bg-slate-950 border border-slate-700/80 rounded-xl px-4 py-3 text-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50" placeholder="M-Pesa reference..."></textarea>
                </div>
                
                <input type="hidden" name="date_purchased" value="{{ date('Y-m-d') }}">

                <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-emerald-500 hover:from-brand-500 hover:to-emerald-400 text-white font-bold py-3 px-4 rounded-xl shadow-[0_0_20px_rgba(34,197,94,0.3)] transition-all flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Log Contribution</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Ledger -->
    <div class="lg:col-span-2">
        <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-xl overflow-hidden flex flex-col h-full">
            
            <div class="p-6 border-b border-slate-800 flex justify-between items-center bg-slate-950/40">
                <h3 class="text-lg font-bold text-white">Recent Transactions</h3>
                <div class="flex bg-slate-900 border border-slate-700 rounded-lg overflow-hidden">
                    <button class="px-3 py-1.5 text-xs font-semibold bg-brand-500/20 text-brand-400 border-r border-slate-700">All</button>
                    <button class="px-3 py-1.5 text-xs font-semibold text-slate-400 hover:text-white">Pending</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800/30 text-xs uppercase tracking-widest text-slate-500 border-b border-slate-700/80">
                            <th class="py-3 px-6 font-semibold">Member</th>
                            <th class="py-3 px-6 font-semibold">Date</th>
                            <th class="py-3 px-6 font-semibold">Amount</th>
                            <th class="py-3 px-6 font-semibold">Status</th>
                            <th class="py-3 px-6 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($transactions as $tx)
                        <tr class="border-b border-slate-800 hover:bg-slate-800/20 transition-colors">
                            <td class="py-4 px-6 text-white font-medium flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-slate-700 border border-slate-600 flex justify-center items-center font-bold text-xs uppercase">
                                    {{ substr($tx->first_name, 0, 1) }}{{ substr($tx->last_name, 0, 1) }}
                                </div>
                                <span>{{ $tx->first_name }} {{ $tx->last_name }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-400">{{ \Carbon\Carbon::parse($tx->date_purchased)->format('M d, Y') }}</td>
                            <td class="py-4 px-6 font-bold text-emerald-400">TZS {{ number_format($tx->amount, 0) }}</td>
                            <td class="py-4 px-6">
                                @if($tx->status === 'pending')
                                    <span class="bg-amber-500/10 text-amber-500 font-bold px-2.5 py-1 rounded-md text-xs border border-amber-500/20">Pending</span>
                                @elseif($tx->status === 'approved')
                                    <span class="bg-brand-500/10 text-brand-500 font-bold px-2.5 py-1 rounded-md text-xs border border-brand-500/20">Verified</span>
                                @else
                                    <span class="bg-rose-500/10 text-rose-500 font-bold px-2.5 py-1 rounded-md text-xs border border-rose-500/20">{{ ucfirst($tx->status) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($tx->status === 'pending')
                                    <button class="text-slate-400 hover:text-brand-400 bg-slate-800 hover:bg-slate-700 w-8 h-8 rounded-lg transition-colors"><i class="fa-solid fa-check"></i></button>
                                @else
                                    <button class="text-slate-500 hover:text-white w-8 h-8 rounded-lg transition-colors"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">No transactions recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-800 text-center">
                <button class="text-xs font-semibold text-slate-500 hover:text-slate-300">Load More Transactions</button>
            </div>
            
        </div>
    </div>
</div>
@endsection
