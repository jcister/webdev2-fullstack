<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TransactionController extends Controller
{
    /**
     * GET /api/transactions
     * Eager-loads `category` to avoid the N+1 query problem.
     * Supports ?category_id=, ?type=income|expense, ?search=
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Transaction::query()->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('type') && in_array($request->string('type')->toString(), ['income', 'expense'], true)) {
            $type = $request->string('type')->toString();
            $query->whereHas('category', fn ($builder) => $builder->where('type', $type));
        }

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($term) {
                $builder->where('title', 'like', "%{$term}%")
                    ->orWhere('notes', 'like', "%{$term}%");
            });
        }

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        return TransactionResource::collection($transactions);
    }

    /**
     * POST /api/transactions
     */
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = Transaction::create($request->validated());
        $transaction->load('category');

        return (new TransactionResource($transaction))
            ->additional(['message' => 'Transaction recorded successfully.'])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/transactions/{transaction}
     */
    public function show(Transaction $transaction): TransactionResource
    {
        $transaction->load('category');

        return new TransactionResource($transaction);
    }

    /**
     * PUT/PATCH /api/transactions/{transaction}
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction): JsonResponse
    {
        $transaction->update($request->validated());
        $transaction->load('category');

        return (new TransactionResource($transaction))
            ->additional(['message' => 'Transaction updated successfully.'])
            ->response();
    }

    /**
     * DELETE /api/transactions/{transaction}
     */
    public function destroy(Transaction $transaction): JsonResponse
    {
        $transaction->delete();

        return response()->json([
            'message' => 'Transaction deleted successfully.',
        ], Response::HTTP_OK);
    }
}
