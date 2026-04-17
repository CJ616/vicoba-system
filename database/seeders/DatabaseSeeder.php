<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles
        $roles = [
            ['id' => 1, 'name' => 'chairperson', 'description' => 'System Administrator / UI Chairperson', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'secretary', 'description' => 'Secretary', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'treasurer', 'description' => 'Treasurer', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'member', 'description' => 'Standard Member', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('roles')->insert($roles);

        // 2. Users Let's create realistic members
        $users = [
            [
                'id' => 1, 'role_id' => 1, 'first_name' => 'CJ', 'last_name' => 'Admin',
                'phone' => '0711111111', 'email' => 'admin@vicoba.local', 'password' => Hash::make('password123'),
                'status' => 'active', 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'id' => 2, 'role_id' => 2, 'first_name' => 'Jane', 'last_name' => 'Doe',
                'phone' => '0722222222', 'email' => 'jane@vicoba.local', 'password' => Hash::make('password123'),
                'status' => 'active', 'created_at' => now(), 'updated_at' => now()
            ],
            [
                'id' => 3, 'role_id' => 3, 'first_name' => 'John', 'last_name' => 'Smith',
                'phone' => '0733333333', 'email' => 'john@vicoba.local', 'password' => Hash::make('password123'),
                'status' => 'active', 'created_at' => now(), 'updated_at' => now()
            ]
        ];

        // Let's add 12 more standard members
        for ($i = 4; $i <= 15; $i++) {
            $users[] = [
                'id' => $i, 'role_id' => 4, 'first_name' => 'Member', 'last_name' => (string)$i,
                'phone' => '07444444' . str_pad($i, 2, '0', STR_PAD_LEFT), 'email' => "member{$i}@vicoba.local", 'password' => Hash::make('password123'),
                'status' => 'active', 'created_at' => now(), 'updated_at' => now()
            ];
        }
        DB::table('users')->insert($users);

        // 3. System Settings
        DB::table('system_settings')->insert([
            ['key' => 'flat_interest_rate', 'value' => '10.00', 'created_at' => now(), 'updated_at' => now()]
        ]);

        // 4. Shares (Populate Funds)
        $shares = [];
        for ($i = 1; $i <= 15; $i++) {
            $shares[] = [
                'user_id' => $i,
                'amount' => rand(5, 50) * 10000, // 50k to 500k
                'date_purchased' => Carbon::now()->subDays(rand(1, 30)),
                'status' => 'approved',
                'notes' => 'Monthly contribution',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
        // Add a pending share
        $shares[] = [
            'user_id' => 4, 'amount' => 150000, 'date_purchased' => Carbon::now(), 'status' => 'pending', 'notes' => 'Mpesa ref XYZ', 'created_at' => now(), 'updated_at' => now()
        ];
        DB::table('shares')->insert($shares);

        // 5. Fines (Unpaid fines)
        DB::table('fines')->insert([
            ['user_id' => 5, 'amount' => 10000, 'reason' => 'Late meeting policy violation', 'status' => 'unpaid', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 8, 'amount' => 5000, 'reason' => 'Missed monthly contribution', 'status' => 'unpaid', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 2, 'amount' => 15000, 'reason' => 'Absence without apology', 'status' => 'paid', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 11, 'amount' => 10000, 'reason' => 'Late meeting policy violation', 'status' => 'unpaid', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 6. Loans
        // Active disbursed loan
        $loan1 = DB::table('loans')->insertGetId([
            'user_id' => 5, 'principal_amount' => 1000000, 'interest_rate' => 10.00, 'total_payable' => 1100000,
            'duration_months' => 6, 'status' => 'disbursed', 'requested_date' => Carbon::now()->subDays(10), 'disbursed_date' => Carbon::now()->subDays(8), 'created_at' => now(), 'updated_at' => now()
        ]);
        
        // Pending loans waiting for approvals
        $loan2 = DB::table('loans')->insertGetId([
            'user_id' => 8, 'principal_amount' => 500000, 'interest_rate' => 10.00, 'total_payable' => 550000,
            'duration_months' => 3, 'status' => 'pending', 'requested_date' => Carbon::now()->subDays(2), 'created_at' => now(), 'updated_at' => now()
        ]);

        $loan3 = DB::table('loans')->insertGetId([
            'user_id' => 12, 'principal_amount' => 2000000, 'interest_rate' => 10.00, 'total_payable' => 2200000,
            'duration_months' => 12, 'status' => 'pending', 'requested_date' => Carbon::now()->subHours(5), 'created_at' => now(), 'updated_at' => now()
        ]);

        // 7. Loan Approvals (Let's make Loan 2 partially approved so the UI shows it)
        DB::table('loan_approvals')->insert([
            ['loan_id' => $loan1, 'user_id' => 1, 'role_as' => 'chairperson', 'status' => 'approved', 'remarks' => 'Looks good', 'approved_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['loan_id' => $loan1, 'user_id' => 2, 'role_as' => 'secretary', 'status' => 'approved', 'remarks' => 'Verified records', 'approved_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['loan_id' => $loan1, 'user_id' => 3, 'role_as' => 'treasurer', 'status' => 'approved', 'remarks' => 'Funds available', 'approved_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            
            // Loan 2 (only chairperson has approved)
            ['loan_id' => $loan2, 'user_id' => 1, 'role_as' => 'chairperson', 'status' => 'approved', 'remarks' => 'Approved request.', 'approved_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 8. Audit logs
        DB::table('audit_logs')->insert([
            ['user_id' => 1, 'action' => 'system_boot', 'model_type' => null, 'model_id' => null, 'ip_address' => '127.0.0.1', 'performed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 2, 'action' => 'verified_loan_documents', 'model_type' => 'App\\Models\\Loan', 'model_id' => $loan1, 'ip_address' => '127.0.0.1', 'performed_at' => Carbon::now()->subDays(1), 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 8, 'action' => 'requested_loan', 'model_type' => 'App\\Models\\Loan', 'model_id' => $loan2, 'ip_address' => '127.0.0.1', 'performed_at' => Carbon::now()->subDays(2), 'created_at' => now(), 'updated_at' => now()]
        ]);

    }
}
