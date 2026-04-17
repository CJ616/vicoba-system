<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the Executive Dashboard with system metrics.
     */
    public function index()
    {
        // 1. Total System Funds = Approved Shares + Paid Fines
        $totalShares = DB::table('shares')->where('status', 'approved')->sum('amount');
        $totalFines = DB::table('fines')->where('status', 'paid')->sum('amount');
        $totalFunds = $totalShares + $totalFines;

        // 2. Active Loans Value
        $activeLoans = DB::table('loans')->where('status', 'disbursed')->sum('total_payable');
        $activeLoansCount = DB::table('loans')->where('status', 'disbursed')->count();

        // 3. Pending Loan Approvals count
        $pendingLoansCount = DB::table('loans')->where('status', 'pending')->count();

        // 4. Unpaid Fines Revenue
        $unpaidFines = DB::table('fines')->where('status', 'unpaid')->sum('amount');
        $unpaidFinesCount = DB::table('fines')->where('status', 'unpaid')->count();

        // 5. Recent Activity Feed
        $auditLogs = DB::table('audit_logs')
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->select('audit_logs.*', 'users.first_name', 'users.last_name')
            ->orderBy('performed_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalFunds', 
            'activeLoans', 
            'activeLoansCount', 
            'pendingLoansCount', 
            'unpaidFines', 
            'unpaidFinesCount',
            'auditLogs'
        ));
    }
}
