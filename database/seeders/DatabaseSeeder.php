<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Plan;
use App\Models\Member;
use App\Models\Expense;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Services\MemberService;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default Admin Link
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@gym.com',
            'password' => bcrypt('password'),
        ]);

        // 1. Create Plans
        $monthly = Plan::create(['name' => 'Monthly Gold', 'duration_days' => 30, 'price' => 1500, 'description' => 'Standard monthly membership']);
        $quarterly = Plan::create(['name' => 'Quarterly Silver', 'duration_days' => 90, 'price' => 4000, 'description' => '3 Months discounted plan']);
        $yearly = Plan::create(['name' => 'Annual Platinum', 'duration_days' => 365, 'price' => 12000, 'description' => 'Full year membership']);

        // 2. Create Expenses
        Expense::create(['description' => 'Monthly Rent', 'amount' => 15000, 'category' => 'rent', 'expense_date' => Carbon::now()->startOfMonth()]);
        Expense::create(['description' => 'Staff Salaries', 'amount' => 8000, 'category' => 'salary', 'expense_date' => Carbon::now()->startOfMonth()->addDays(2)]);
        Expense::create(['description' => 'Electricity Bill', 'amount' => 2400, 'category' => 'electricity', 'expense_date' => Carbon::now()->startOfMonth()->addDays(5)]);

        // 3. Create Members
        $m1 = Member::create([
            'name' => 'Riddhesh Patel',
            'phone' => '1234567890',
            'member_code' => 'MBR-0001',
            'plan_id' => $monthly->id,
            'join_date' => Carbon::now()->subMonths(1),
            'expiry_date' => Carbon::now()->subMonths(1),
            'status' => 'expired',
            'balance' => -1700, // 1500 + 200 fee
        ]);

        $m2 = Member::create([
            'name' => 'John Doe',
            'phone' => '0987654321',
            'member_code' => 'MBR-0002',
            'plan_id' => $quarterly->id,
            'join_date' => Carbon::now()->subDays(10),
            'expiry_date' => Carbon::now()->subDays(10),
            'status' => 'expired',
            'balance' => -4200, // 4000 + 200 fee
        ]);

        // 4. Record some payments using PaymentService to handle logic
        $payService = app(PaymentService::class);
        $payService->recordPayment($m1, $monthly->id, 2000, Carbon::now()->subDays(28)); // Paid 2000 for 1700 debt -> 300 balance
        $payService->recordPayment($m2, $quarterly->id, 4200, Carbon::now()->subDays(5)); // Cleared debt, active
    }
}
