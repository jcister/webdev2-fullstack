<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard
     * Computes live KPI totals and category breakdowns straight from MySQL.
     */
    public function summary(): JsonResponse
    {
        $categories = Category::query()
            ->withCount('transactions')
            ->withSum('transactions', 'amount')
            ->orderByDesc('transactions_sum_amount')
            ->get();

        $totalIncome = (float) $categories
            ->where('type', 'income')
            ->sum(fn (Category $cat) => (float) ($cat->transactions_sum_amount ?? 0));

        $totalExpenses = (float) $categories
            ->where('type', 'expense')
            ->sum(fn (Category $cat) => (float) ($cat->transactions_sum_amount ?? 0));

        $recentTransactions = Transaction::query()
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $breakdown = $categories->map(fn (Category $cat) => [
            'id' => $cat->id,
            'name' => $cat->name,
            'type' => $cat->type,
            'color' => $cat->color,
            'is_active' => (bool) $cat->is_active,
            'transactions_count' => (int) ($cat->transactions_count ?? 0),
            'total_amount' => round((float) ($cat->transactions_sum_amount ?? 0), 2),
        ])->values();

        return response()->json([
            'data' => [
                'total_income' => round($totalIncome, 2),
                'total_expenses' => round($totalExpenses, 2),
                'net_balance' => round($totalIncome - $totalExpenses, 2),
                'categories_count' => $categories->count(),
                'active_categories_count' => $categories->where('is_active', true)->count(),
                'transactions_count' => Transaction::count(),
                'category_breakdown' => $breakdown,
                'recent_transactions' => TransactionResource::collection($recentTransactions)->resolve(),
            ],
        ]);
    }
}
