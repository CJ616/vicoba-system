@extends('layouts.app')

@section('title', 'Pending Loans')
@section('header', 'Multi-Signature Governance')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <!-- Introduction Panel -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800/50 border border-slate-800 rounded-2xl p-6 relative overflow-hidden backdrop-blur-md">
        <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-indigo-500/10 to-transparent pointer-events-none"></div>
        <div class="flex items-start space-x-4 relative z-10">
            <div class="w-12 h-12 bg-indigo-500/20 rounded-xl flex items-center justify-center flex-shrink-0 border border-indigo-500/30">
                <i class="fa-solid fa-stamp text-indigo-400 text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-white mb-2">Loan Approval Queue</h3>
                <p class="text-slate-400 text-sm leading-relaxed max-w-3xl">
                    Loans displayed here remain in escrow (<span class="text-amber-400 font-semibold border-b border-amber-400/30 border-dashed pb-0.5">Pending</span>) until The Big Three (Chairperson, Secretary, Treasurer) explicitly apply their digital signatures. A single rejection vetos the application.
                </p>
            </div>
        </div>
    </div>

    @forelse($pendingLoans as $loan)
    <!-- Loan Request Card -->
    <div class="bg-slate-900/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-2xl overflow-hidden hover:border-slate-600 transition-all duration-300">
        
        <!-- Card Header -->
        <div class="px-6 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/80">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-brand-500 font-bold border border-brand-500/30">
                    {{ substr($loan->first_name, 0, 1) }}{{ substr($loan->last_name, 0, 1) }}
                </div>
                <div>
                    <h4 class="text-base font-semibold text-white">{{ $loan->first_name }} {{ $loan->last_name }}</h4>
                    <span class="text-xs text-slate-500 font-medium tracking-wide">ID: LOAN-#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
            <div class="bg-amber-500/10 text-amber-400 border border-amber-500/20 px-3 py-1 rounded-full flex items-center space-x-2 text-xs font-bold uppercase tracking-wider">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                </span>
                <span>Awaiting Signatures</span>
            </div>
        </div>

        <!-- Loan Details Grid -->
        <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-6 relative">
            <div class="md:col-span-1 border-r border-slate-800/60 pr-6">
                <p class="text-sm text-slate-500 mb-1">Requested Amount</p>
                <p class="text-2xl font-bold text-white">TZS {{ number_format($loan->principal_amount, 0) }}</p>
                
                <div class="mt-4 pt-4 border-t border-slate-800/60">
                    <p class="text-sm text-slate-500 mb-1">Duration</p>
                    <p class="text-white font-medium">{{ $loan->duration_months }} Months</p>
                </div>
                
                <div class="mt-4 pt-4 border-t border-slate-800/60 w-full">
                    <p class="text-sm text-slate-500 flex justify-between w-full">
                        <span>Flat Rate</span>
                        <span class="text-brand-400 font-bold">{{ $loan->interest_rate }}%</span>
                    </p>
                    <p class="text-xs text-slate-500 flex justify-between w-full mt-2">
                        <span>Total Return</span>
                        <span class="text-white font-bold">TZS {{ number_format($loan->total_payable, 0) }}</span>
                    </p>
                </div>
            </div>

            <!-- Signature Status Panel -->
            <div class="md:col-span-3 lg:pl-4">
                <h5 class="text-sm font-semibold text-slate-300 uppercase tracking-widest mb-4">Required Approvals</h5>
                
                <div class="flex flex-col sm:flex-row gap-4 mb-6">
                    
                    @php
                        $roles = [
                            'chairperson' => ['icon' => 'fa-gavel', 'title' => 'Chairperson'],
                            'secretary' => ['icon' => 'fa-pen-nib', 'title' => 'Secretary'],
                            'treasurer' => ['icon' => 'fa-wallet', 'title' => 'Treasurer'],
                        ];
                    @endphp

                    @foreach($roles as $roleKey => $roleData)
                        @php
                            $isApproved = isset($loan->approvals[$roleKey]) && $loan->approvals[$roleKey] === 'approved';
                        @endphp
                        
                        @if($isApproved)
                            <!-- Approved -->
                            <div class="flex-1 bg-slate-950/50 border border-brand-500/30 rounded-xl p-4 flex items-center justify-between group relative overflow-hidden">
                                <div class="absolute inset-0 bg-brand-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <div class="flex items-center space-x-3 z-10">
                                    <i class="fa-solid {{ $roleData['icon'] }} text-slate-500"></i>
                                    <div>
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wide">{{ $roleData['title'] }}</p>
                                        <p class="text-sm text-slate-300">Signed</p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-circle-check text-brand-400 text-xl z-10 drop-shadow-[0_0_5px_rgba(34,197,94,0.5)]"></i>
                            </div>
                        @else
                            <!-- MISSING -->
                            <div class="flex-1 bg-indigo-500/10 border border-indigo-500/50 rounded-xl p-4 flex items-center justify-between relative shadow-[0_0_15px_rgba(99,102,241,0.1)]">
                                <div class="flex items-center space-x-3">
                                    <i class="fa-solid {{ $roleData['icon'] }} text-indigo-400"></i>
                                    <div>
                                        <p class="text-xs font-bold text-indigo-300 uppercase tracking-wide">{{ $roleData['title'] }}</p>
                                        <p class="text-sm text-white font-medium">Awaiting Signature</p>
                                    </div>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 border-dashed border-indigo-400/70 animate-[spin_3s_linear_infinite]"></div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Action Form for the Current User -->
                <div class="bg-indigo-950/30 border border-indigo-500/20 rounded-xl p-4 mt-2">
                    <p class="text-sm text-indigo-300 font-medium mb-3">Your action is required to resolve this request.</p>
                    <form action="{{ route('loans.approve', $loan->id) }}" method="POST" class="flex gap-3">
                        @csrf
                        <input type="text" name="remarks" placeholder="Remarks (optional)..." class="bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm text-white w-full focus:outline-none focus:border-indigo-500">
                        <button type="submit" name="status" value="approved" class="bg-brand-600 hover:bg-brand-500 text-white font-semibold py-2 px-6 rounded-lg text-sm shadow-lg shadow-brand-500/20 transition flex-shrink-0 flex items-center">
                            <i class="fa-solid fa-signature mr-2"></i> Approve
                        </button>
                        <button type="submit" name="status" value="rejected" class="bg-slate-800 hover:bg-rose-500 text-slate-300 hover:text-white border border-slate-700 hover:border-transparent font-medium py-2 px-4 rounded-lg text-sm transition flex-shrink-0">
                            Reject Veto
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-12">
        <div class="w-20 h-20 bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-800">
            <i class="fa-solid fa-folder-open text-3xl text-slate-600"></i>
        </div>
        <h3 class="text-lg font-medium text-white mb-1">Queue is empty</h3>
        <p class="text-slate-500 text-sm">There are no loans pending approval from the governance council.</p>
    </div>
    @endforelse

</div>
@endsection
