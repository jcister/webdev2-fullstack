<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class LedgerSeeder extends Seeder
{
    /**
     * Seeds realistic starter categories and transactions so students can
     * immediately inspect live MySQL rows in MySQL Workbench and the React UI.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Freelance Web Dev',
                'description' => 'Client project milestone (carried over from Web Dev 1 mock data)',
                'type' => 'income',
                'color' => '#1769aa',
                'is_active' => true,
            ],
            [
                'name' => 'Monthly Salary',
                'description' => 'Primary full-time developer payroll',
                'type' => 'income',
                'color' => '#0f766e',
                'is_active' => true,
            ],
            [
                'name' => 'UI/UX Consulting',
                'description' => 'Design system audit and prototyping retainer',
                'type' => 'income',
                'color' => '#4f46e5',
                'is_active' => true,
            ],
            [
                'name' => 'Cloud & Hosting',
                'description' => 'Domain renewals, VPS, and managed database fees',
                'type' => 'expense',
                'color' => '#c2410c',
                'is_active' => true,
            ],
            [
                'name' => 'Software Subscriptions',
                'description' => 'Design tools, IDE licenses, and productivity apps',
                'type' => 'expense',
                'color' => '#b91c1c',
                'is_active' => true,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $data) {
            $categoryMap[$data['name']] = Category::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }

        if (Transaction::count() > 0) {
            return;
        }

        $sampleTransactions = [
            [
                'category_id' => $categoryMap['Freelance Web Dev']->id,
                'title' => 'Capstone E-Commerce Landing Page Milestone',
                'amount' => 18500.00,
                'transaction_date' => now()->subDays(12)->format('Y-m-d'),
                'notes' => 'Phase 1 React + Laravel API delivery',
            ],
            [
                'category_id' => $categoryMap['Monthly Salary']->id,
                'title' => 'November Payroll Deposit',
                'amount' => 42000.00,
                'transaction_date' => now()->subDays(8)->format('Y-m-d'),
                'notes' => 'Direct bank transfer',
            ],
            [
                'category_id' => $categoryMap['UI/UX Consulting']->id,
                'title' => 'Design System Review Workshop',
                'amount' => 9500.00,
                'transaction_date' => now()->subDays(5)->format('Y-m-d'),
                'notes' => '2-hour remote session with client team',
            ],
            [
                'category_id' => $categoryMap['Cloud & Hosting']->id,
                'title' => 'Annual Domain & Production Hosting',
                'amount' => 3200.00,
                'transaction_date' => now()->subDays(4)->format('Y-m-d'),
                'notes' => 'Renewed .com domain and SSL certificate',
            ],
            [
                'category_id' => $categoryMap['Software Subscriptions']->id,
                'title' => 'Team Collaboration & Design Suite',
                'amount' => 1850.00,
                'transaction_date' => now()->subDays(2)->format('Y-m-d'),
                'notes' => 'Monthly team seat billing',
            ],
        ];

        foreach ($sampleTransactions as $entry) {
            Transaction::create($entry);
        }
    }
}
