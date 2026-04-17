@extends('layouts.app')

@section('title', 'Dashboard Overview')
@section('header', 'Executive Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards Group -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total System Funds -->
        <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800/80 rounded-2xl p-6 relative overflow-hidden group hover:border-brand-500/30 transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-brand-500/20 rounded-full blur-2xl group-hover:bg-brand-500/30 transition-all"></div>
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <p class="text-slate-400 text-sm font-medium mb-1">Total System Funds</p>
                    <h3 class="text-3xl font-bold text-white tracking-tight">TZS {{ number_format($totalFunds, 0) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-brand-400">
                    <i class="fa-solid fa-vault text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-xs text-brand-400 relative z-10 mt-4 bg-brand-500/10 w-fit px-2 py-1 rounded-md">
                <i class="fa-solid fa-arrow-trend-up mr-1.5"></i>
                <span>+12% this cycle</span>
            </div>
        </div>

        <!-- Active Loans -->
        <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800/80 rounded-2xl p-6 relative overflow-hidden group hover:border-indigo-500/30 transition-all duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-500/20 rounded-full blur-2xl group-hover:bg-indigo-500/30 transition-all"></div>
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <p class="text-slate-400 text-sm font-medium mb-1">Active Loans (Disbursed)</p>
                    <h3 class="text-3xl font-bold text-white tracking-tight">TZS {{ number_format($activeLoans, 0) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                    <i class="fa-solid fa-hand-holding-dollar text-xl"></i>
                </div>
            </div>
            <div class="flex items-center text-xs text-indigo-400 relative z-10 mt-4 bg-indigo-500/10 w-fit px-2 py-1 rounded-md">
                <span>{{ $activeLoansCount }} Members with Loans</span>
            </div>
        </div>

        <!-- Pending Approvals Alert -->
        <div class="bg-slate-900/40 backdrop-blur-md border border-rose-500/30 rounded-2xl p-6 relative overflow-hidden group shadow-[0_0_15px_rgba(244,63,94,0.1)] hover:shadow-[0_0_25px_rgba(244,63,94,0.2)] transition-all duration-300">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <p class="text-rose-400/80 text-sm font-medium mb-1 uppercase tracking-wider text-xs">Action Required</p>
                    <h3 class="text-2xl font-bold text-white tracking-tight">{{ $pendingLoansCount }} Loans Pending</h3>
                </div>
                <div class="w-10 h-10 rounded-full bg-rose-500/20 flex items-center justify-center text-rose-400 animate-pulse">
                    <i class="fa-solid fa-signature"></i>
                </div>
            </div>
            <a href="#" class="inline-block mt-2 text-sm font-medium text-white bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/50 rounded-lg px-4 py-2 transition-all w-full text-center">
                Review & Sign Now &rarr;
            </a>
        </div>

        <!-- Unpaid Fines -->
        <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800/80 rounded-2xl p-6 relative overflow-hidden group hover:border-amber-500/30 transition-all duration-300">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <p class="text-slate-400 text-sm font-medium mb-1">Unpaid Fines Revenue</p>
                    <h3 class="text-2xl font-bold text-white tracking-tight">TZS {{ number_format($unpaidFines, 0) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <i class="fa-solid fa-scale-unbalanced text-lg"></i>
                </div>
            </div>
            <div class="flex items-center text-xs text-amber-400 relative z-10 mt-5">
                <span>{{ $unpaidFinesCount }} Outstanding Infractions</span>
            </div>
        </div>

    </div>

    <!-- Quick Ledger / Audit Log snippet -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
        
        <!-- Main Chart / Graph Area (Placeholder) -->
        <div class="lg:col-span-2 bg-slate-900/40 backdrop-blur-md border border-slate-800/80 rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-white">System Growth Curve</h3>
                <select class="bg-slate-800 border border-slate-700 text-sm rounded-lg px-3 py-1 text-slate-300 focus:outline-none focus:border-brand-500">
                    <option>This Cycle</option>
                    <option>Last Cycle</option>
                </select>
            </div>
            
            <div class="w-full h-64 bg-slate-800/20 rounded-xl border border-slate-700/30 flex items-center justify-center overflow-hidden relative">
                <!-- Aesthetic placeholder for a chart -->
                <div class="absolute bottom-0 w-full h-[60%] bg-gradient-to-t from-brand-500/20 to-transparent"></div>
                <!-- Mock "line" chart SVG path -->
                <svg class="absolute w-full h-[60%] bottom-0 drop-shadow-[0_0_10px_rgba(34,197,94,0.5)]" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0,100 L0,50 Q20,60 40,30 T80,20 L100,10 L100,100 Z" fill="rgba(34,197,94,0.1)" stroke="#22c55e" stroke-width="2" vector-effect="non-scaling-stroke"></path>
                </svg>
                
                <span class="text-slate-500 z-10 text-sm font-medium"><i class="fa-solid fa-chart-line mr-2"></i>Live Chart Rendering</span>
            </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="bg-slate-900/40 backdrop-blur-md border border-slate-800/80 rounded-2xl p-6 flex flex-col">
            <h3 class="text-lg font-semibold text-white mb-6">Recent System Audit</h3>
            
            <div class="space-y-5 overflow-y-auto flex-1 pr-2">
                @forelse($auditLogs as $log)
                <!-- Step -->
                <div class="flex gap-4 relative">
                    @if(!$loop->last)
                    <div class="absolute h-full w-[1px] bg-slate-800 left-4 top-5 -z-10"></div>
                    @endif
                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-800 border {{ str_contains($log->action, 'reject') ? 'border-rose-500/50' : 'border-brand-500/50' }} flex items-center justify-center z-10 mt-1">
                        <i class="fa-solid {{ str_contains($log->action, 'reject') ? 'fa-xmark text-rose-400' : 'fa-check text-brand-400' }} text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-200">
                            @if($log->first_name)
                                {{ $log->first_name }} performed action: 
                            @else
                                System action:
                            @endif
                            {{ str_replace('_', ' ', $log->action) }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">{{ \Carbon\Carbon::parse($log->performed_at)->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-500">No recent activity.</p>
                @endforelse
            </div>
            
            <button class="text-brand-400 text-xs font-semibold hover:text-brand-300 transition w-full text-center mt-4 pt-4 border-t border-slate-800">
                View Full Logs &rarr;
            </button>
        </div>
    </div>
</div>
@endsection
