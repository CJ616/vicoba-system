<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Settings/Config table for things like interest rate
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->timestamps();
        });

        // Insert default interest rate
        DB::table('system_settings')->insert([
            'key' => 'flat_interest_rate',
            'value' => '10.00', // 10% flat rate default
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('principal_amount', 12, 2);
            $table->decimal('interest_rate', 5, 2); // Captured at time of loan in case settings change later
            $table->decimal('total_payable', 12, 2); // Calculated using flat rate model
            $table->integer('duration_months');
            $table->enum('status', ['pending', 'approved', 'disbursed', 'completed', 'defaulted', 'rejected'])->default('pending');
            $table->date('requested_date');
            $table->date('disbursed_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
        Schema::dropIfExists('system_settings');
    }
};
