<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use Database\Seeders\LedgerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LedgerApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_reports_ok(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk()
            ->assertJsonStructure([
                'status',
                'service',
                'database',
                'connection',
                'timestamp',
            ])
            ->assertJson(['status' => 'ok']);
    }

    public function test_can_perform_full_category_crud_lifecycle(): void
    {
        // CREATE (POST /api/categories)
        $createResponse = $this->postJson('/api/categories', [
            'name' => 'Freelance Web Dev',
            'description' => 'Client project milestone',
            'type' => 'income',
            'color' => '#1769aa',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.name', 'Freelance Web Dev')
            ->assertJsonPath('data.type', 'income')
            ->assertJsonPath('data.is_active', true);

        $categoryId = $createResponse->json('data.id');
        $this->assertDatabaseHas('categories', ['id' => $categoryId, 'name' => 'Freelance Web Dev']);

        // READ LIST (GET /api/categories)
        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // UPDATE (PUT /api/categories/{id})
        $this->putJson("/api/categories/{$categoryId}", [
            'name' => 'Freelance Fullstack Dev',
            'description' => 'Updated milestone category',
            'type' => 'income',
            'is_active' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Freelance Fullstack Dev')
            ->assertJsonPath('data.is_active', false);

        // DELETE (DELETE /api/categories/{id})
        $this->deleteJson("/api/categories/{$categoryId}")
            ->assertOk();

        $this->assertDatabaseMissing('categories', ['id' => $categoryId]);
    }

    public function test_category_validation_returns_422_with_field_errors(): void
    {
        Category::create([
            'name' => 'Salary',
            'description' => 'Monthly payroll',
            'type' => 'income',
        ]);

        $this->postJson('/api/categories', [
            'name' => 'Salary', // duplicate
            'description' => '', // missing
            'type' => 'invalid-type',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'description', 'type']);
    }

    public function test_cannot_delete_category_with_linked_transactions(): void
    {
        $category = Category::create([
            'name' => 'Consulting',
            'description' => 'Advisory retainer',
            'type' => 'income',
        ]);

        Transaction::create([
            'category_id' => $category->id,
            'title' => 'Architecture Audit',
            'amount' => 12000.00,
            'transaction_date' => '2026-11-30',
        ]);

        $this->deleteJson("/api/categories/{$category->id}")
            ->assertStatus(409)
            ->assertJsonFragment(['message' => "Cannot delete 'Consulting' because it has 1 linked transaction(s). Reassign or delete those transactions first, or mark the category inactive."]);

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_transactions_crud_and_dashboard_kpi_calculations(): void
    {
        $this->seed(LedgerSeeder::class);

        $dashboard = $this->getJson('/api/dashboard')->assertOk();

        // Seeded totals: Income = 18500 + 42000 + 9500 = 70000; Expenses = 3200 + 1850 = 5050; Net = 64950
        $dashboard->assertJsonPath('data.total_income', 70000)
            ->assertJsonPath('data.total_expenses', 5050)
            ->assertJsonPath('data.net_balance', 64950)
            ->assertJsonPath('data.categories_count', 5)
            ->assertJsonPath('data.transactions_count', 5);

        $category = Category::where('type', 'expense')->firstOrFail();

        $txResponse = $this->postJson('/api/transactions', [
            'category_id' => $category->id,
            'title' => 'SSL Wildcard Add-on',
            'amount' => 1000.50,
            'transaction_date' => '2026-11-30',
            'notes' => 'Test transaction',
        ])->assertCreated();

        $txId = $txResponse->json('data.id');

        $this->getJson('/api/transactions?type=expense')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->deleteJson("/api/transactions/{$txId}")
            ->assertOk();

        $this->assertDatabaseMissing('transactions', ['id' => $txId]);
    }
}
