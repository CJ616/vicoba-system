<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanRequestController extends Controller
{
    /**
     * Display the pending loans governance UI.
     */
    public function index()
    {
        $pendingLoans = DB::table('loans')
            ->join('users', 'loans.user_id', '=', 'users.id')
            ->where('loans.status', 'pending')
            ->select('loans.*', 'users.first_name', 'users.last_name')
            ->orderBy('loans.requested_date', 'asc')
            ->get();

        // For each loan, get its existing signatures
        foreach ($pendingLoans as $loan) {
            $loan->approvals = DB::table('loan_approvals')
                ->where('loan_id', $loan->id)
                ->pluck('status', 'role_as')
                ->toArray();
        }

        return view('loans.index', compact('pendingLoans'));
    }

    /**
     * User requests a new loan (Flat Rate Interest Model).
     */
    public function store(Request $request)
    {
        $request->validate([
            'principal_amount' => 'required|numeric|min:1',
            'duration_months' => 'required|integer|min:1',
        ]);

        // Note: The interest rate MUST be a configurable variable in the settings.
        // We capture it from 'system_settings' at the time of the request.
        $interestRate = DB::table('system_settings')->where('key', 'flat_interest_rate')->value('value') ?? 10.00;
        
        // Calculate Total Payable (Flat Rate logic)
        // E.g., Total = Principal + (Principal * (InterestRate / 100))
        $principal = $request->principal_amount;
        $totalInterest = $principal * ($interestRate / 100);
        $totalPayable = $principal + $totalInterest;

        DB::beginTransaction();

        try {
            $loanId = DB::table('loans')->insertGetId([
                'user_id' => Auth::id(),
                'principal_amount' => $principal,
                'interest_rate' => $interestRate,
                'total_payable' => $totalPayable,
                'duration_months' => $request->duration_months,
                'status' => 'pending',
                'requested_date' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::table('audit_logs')->insert([
                'user_id' => Auth::id(),
                'action' => 'requested_loan',
                'model_type' => 'App\Models\Loan',
                'model_id' => $loanId,
                'ip_address' => $request->ip(),
                'performed_at' => now()
            ]);

            DB::commit();

            return response()->json(['message' => 'Loan requested successfully', 'loan_id' => $loanId], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred submitting the loan.'], 500);
        }
    }

    /**
     * Multi-signature approval logic.
     * Core Requirement: A loan must be approved by the Chairperson, Secretary, and Treasurer.
     */
    public function approve(Request $request, $loanId)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'remarks' => 'nullable|string'
        ]);

        $user = Auth::user();
        // Assume user model has relationship or method to get role name. Fallback string for clarity.
        $roleName = DB::table('roles')->where('id', $user->role_id)->value('name'); 

        // Only "The Big Three" can approve
        if (!in_array($roleName, ['chairperson', 'secretary', 'treasurer'])) {
            return response()->json(['message' => 'Unauthorized role for approval. Must be Chairperson, Secretary, or Treasurer.'], 403);
        }

        $loan = DB::table('loans')->where('id', $loanId)->first();

        if (!$loan) {
            return response()->json(['message' => 'Loan not found'], 404);
        }

        if ($loan->status === 'disbursed' || $loan->status === 'completed' || $loan->status === 'defaulted') {
            return response()->json(['message' => "Loan state ({$loan->status}) cannot be modified further."], 400);
        }

        DB::beginTransaction();

        try {
            // Update or Create the signature record
            // Laravel's DB query builder for upsert logic:
            $existingSignature = DB::table('loan_approvals')
                ->where('loan_id', $loanId)
                ->where('role_as', $roleName)
                ->first();

            if ($existingSignature) {
                DB::table('loan_approvals')->where('id', $existingSignature->id)->update([
                    'user_id' => $user->id,
                    'status' => $request->status,
                    'remarks' => $request->remarks,
                    'approved_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                DB::table('loan_approvals')->insert([
                    'loan_id' => $loanId,
                    'user_id' => $user->id,
                    'role_as' => $roleName,
                    'status' => $request->status,
                    'remarks' => $request->remarks,
                    'approved_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::table('audit_logs')->insert([
                'user_id' => $user->id,
                'action' => "loan_signature_{$request->status}",
                'model_type' => 'App\Models\Loan',
                'model_id' => $loanId,
                'ip_address' => $request->ip(),
                'performed_at' => now()
            ]);

            // If any 1 of the big three rejects the loan, the entire loan is rejected
            if ($request->status === 'rejected') {
                DB::table('loans')->where('id', $loanId)->update(['status' => 'rejected', 'updated_at' => now()]);
                DB::commit();
                return response()->json(['message' => 'Loan request rejected due to an admin veto.']);
            }

            // Check if all 3 signatures have been collected for approval
            $approvedRoles = DB::table('loan_approvals')
                ->where('loan_id', $loanId)
                ->where('status', 'approved')
                ->pluck('role_as')
                ->toArray();

            $requiredApprovals = ['chairperson', 'secretary', 'treasurer'];
            $missingApprovals = array_diff($requiredApprovals, $approvedRoles);

            if (empty($missingApprovals)) {
                // The Multi-Signature mechanism is complete
                DB::table('loans')->where('id', $loanId)->update([
                    'status' => 'disbursed',
                    'disbursed_date' => now(),
                    'updated_at' => now()
                ]);

                DB::table('audit_logs')->insert([
                    'user_id' => $user->id, // last approver completes it
                    'action' => "loan_disbursed",
                    'model_type' => 'App\Models\Loan',
                    'model_id' => $loanId,
                    'performed_at' => now()
                ]);

                DB::commit();
                return response()->json(['message' => 'Loan fully approved by The Big Three and is now Disbursed.']);
            }

            DB::commit();
            
            return response()->json([
                'message' => 'Approval signature recorded successfully.',
                'missing_signatures' => array_values($missingApprovals)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'An error occurred during approval process.'], 500);
        }
    }
}
