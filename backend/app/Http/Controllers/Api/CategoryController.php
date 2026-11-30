<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    /**
     * GET /api/categories
     * Supports optional ?type=income|expense, ?search=keyword, ?active_only=1
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Category::query()
            ->withCount('transactions')
            ->withSum('transactions', 'amount');

        if ($request->filled('type') && in_array($request->string('type')->toString(), ['income', 'expense'], true)) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->boolean('active_only')) {
            $query->where('is_active', true);
        }

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($builder) use ($term) {
                $builder->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $categories = $query
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return CategoryResource::collection($categories);
    }

    /**
     * POST /api/categories
     * Returns HTTP 201 Created with the newly saved category.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated());
        $category->refresh()->loadCount('transactions')->loadSum('transactions', 'amount');

        return (new CategoryResource($category))
            ->additional(['message' => 'Category created successfully.'])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /api/categories/{category}
     */
    public function show(Category $category): CategoryResource
    {
        $category->loadCount('transactions')->loadSum('transactions', 'amount');

        return new CategoryResource($category);
    }

    /**
     * PUT/PATCH /api/categories/{category}
     */
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($request->validated());
        $category->loadCount('transactions')->loadSum('transactions', 'amount');

        return (new CategoryResource($category))
            ->additional(['message' => 'Category updated successfully.'])
            ->response();
    }

    /**
     * DELETE /api/categories/{category}
     * Protects referential integrity: returns 409 Conflict if transactions reference this category.
     */
    public function destroy(Category $category): JsonResponse
    {
        $linkedCount = $category->transactions()->count();

        if ($linkedCount > 0) {
            return response()->json([
                'message' => "Cannot delete '{$category->name}' because it has {$linkedCount} linked transaction(s). Reassign or delete those transactions first, or mark the category inactive.",
            ], Response::HTTP_CONFLICT);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully.',
        ], Response::HTTP_OK);
    }
}
