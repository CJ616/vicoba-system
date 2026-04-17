<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContributionController extends Controller
{
    /**
     * Display the contributions ledger and deposit form.
     */
    public function index()
    {
        $members = DB::table('users')->select('id', 'first_name', 'last_name')->get();
        
        $transactions = DB::table('shares')
            ->join('users', 'shares.user_id', '=', 'users.id')
            ->select('shares.*', 'users.first_name', 'users.last_name')
            ->orderBy('shares.date_purchased', 'desc')
            ->limit(50)
            ->get();

        return view('shares.index', compact('members', 'transactions'));
    }

    /**
     * Store a new flexible share purchase.
     * Members can buy varying amounts of shares as per business logic.
     */
    public function purchase(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
            'date_purchased' => 'required|date'
        ]);

        $userId = Auth::id(); // Assumes auth is implemented

        DB::beginTransaction();

        try {
            $shareId = DB::table('shares')->insertGetId([
                'user_id' => $userId,
                'amount' => $request->amount,
                'date_purchased' => $request->date_purchased,
                'status' => 'pending', // Requires verification/treasurer logic down the line
                'notes' => $request->notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Write to audit log
            DB::table('audit_logs')->insert([
                'user_id' => $userId,
                'action' => 'purchased_shares',
                'model_type' => 'App\Models\Share',
                'model_id' => $shareId,
                'new_values' => json_encode(['amount' => $request->amount, 'status' => 'pending']),
                'ip_address' => $request->ip(),
                'performed_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Share purchase recorded successfully. Pending verification.',
                'share_id' => $shareId
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred during submission.'], 500);
        }
    }
}
