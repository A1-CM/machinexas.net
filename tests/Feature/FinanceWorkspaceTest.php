<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_sums_only_the_signed_in_users_records_for_the_selected_month(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $month = now()->startOfMonth()->toDateString();

        $user->financialEntries()->createMany([
            ['type' => 'income', 'category' => 'Salary', 'description' => 'Monthly pay', 'amount' => 5000, 'occurred_on' => $month],
            ['type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Market', 'amount' => 1250, 'occurred_on' => $month],
            ['type' => 'savings', 'category' => 'Savings', 'description' => 'Rainy day fund', 'amount' => 500, 'occurred_on' => $month],
        ]);
        $other->financialEntries()->create([
            'type' => 'income', 'category' => 'Salary', 'description' => 'Private record', 'amount' => 9000, 'occurred_on' => $month,
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('USD 5,000.00')
            ->assertSee('USD 1,250.00')
            ->assertSee('USD 500.00')
            ->assertSee('USD 3,250.00')
            ->assertSee('Monthly pay')
            ->assertDontSee('Private record');
    }

    public function test_new_workspace_pages_require_authentication(): void
    {
        foreach (['records.index', 'activity.index', 'budgets.index', 'goals.index', 'insights.index'] as $routeName) {
            $this->get(route($routeName))->assertRedirect(route('login'));
        }
    }

    public function test_activity_filters_records_and_only_shows_the_signed_in_users_data(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $month = now()->startOfMonth()->toDateString();
        $user->financialEntries()->create([
            'type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Market basket', 'amount' => 42.50, 'occurred_on' => $month,
        ]);
        $user->financialEntries()->create([
            'type' => 'income', 'category' => 'Salary', 'description' => 'Monthly pay', 'amount' => 1250, 'occurred_on' => $month,
        ]);
        $other->financialEntries()->create([
            'type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Private grocery record', 'amount' => 99, 'occurred_on' => $month,
        ]);

        $this->actingAs($user)->get(route('activity.index', [
            'month' => now()->format('Y-m'),
            'type' => 'expense',
            'category' => 'Food & groceries',
        ]))
            ->assertOk()
            ->assertSee('Market basket')
            ->assertDontSee('Monthly pay')
            ->assertDontSee('Private grocery record');
    }

    public function test_budget_page_compares_only_the_signed_in_users_selected_month_expenses(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $monthStart = now()->startOfMonth();
        $user->budgets()->create(['category' => 'Food & groceries', 'limit_amount' => 300, 'month' => $monthStart->toDateString()]);
        $user->financialEntries()->create([
            'type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Market', 'amount' => 75, 'occurred_on' => $monthStart->toDateString(),
        ]);
        $other->financialEntries()->create([
            'type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Private market', 'amount' => 250, 'occurred_on' => $monthStart->toDateString(),
        ]);

        $this->actingAs($user)->get(route('budgets.index', ['month' => $monthStart->format('Y-m')]))
            ->assertOk()
            ->assertSee('USD 75.00 spent of 300.00')
            ->assertSee('USD 225.00 remaining')
            ->assertDontSee('Private market');
    }

    public function test_insights_show_six_months_of_user_scoped_recorded_totals_and_category_spending(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $selectedMonth = now()->startOfMonth();
        $previousMonth = $selectedMonth->subMonth();
        $user->financialEntries()->createMany([
            ['type' => 'income', 'category' => 'Salary', 'description' => 'Pay', 'amount' => 1000, 'occurred_on' => $selectedMonth->toDateString()],
            ['type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Groceries', 'amount' => 125, 'occurred_on' => $selectedMonth->toDateString()],
            ['type' => 'savings', 'category' => 'Savings', 'description' => 'Contribution', 'amount' => 75, 'occurred_on' => $previousMonth->toDateString()],
        ]);
        $other->financialEntries()->create([
            'type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Private expense', 'amount' => 900, 'occurred_on' => $selectedMonth->toDateString(),
        ]);

        $this->actingAs($user)->get(route('insights.index', ['month' => $selectedMonth->format('Y-m')]))
            ->assertOk()
            ->assertSee('USD 1,000.00')
            ->assertSee('USD 125.00')
            ->assertSee('USD 75.00')
            ->assertSee('Food &amp; groceries', false)
            ->assertDontSee('Private expense');
    }

    public function test_records_and_goals_pages_show_helpful_empty_states(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('records.index'))
            ->assertOk()
            ->assertSee('No records yet.')
            ->assertSee('Add a record');

        $this->actingAs($user)->get(route('goals.index'))
            ->assertOk()
            ->assertSee('You have not created a savings goal yet.');

        $this->actingAs($user)->get(route('insights.index'))
            ->assertOk()
            ->assertSee('No expense records are available');
    }

    public function test_user_cannot_remove_another_users_financial_record(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $entry = $owner->financialEntries()->create([
            'type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Private', 'amount' => 24, 'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($visitor)->delete(route('entries.destroy', $entry))->assertNotFound();
        $this->assertDatabaseHas('financial_entries', ['id' => $entry->id, 'user_id' => $owner->id]);
    }

    public function test_budget_limit_is_saved_for_the_selected_month(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('budgets.store'), [
            'category' => 'Food & groceries',
            'limit_amount' => '600.00',
            'month' => '2026-10',
        ])->assertRedirect();

        $budget = $user->budgets()->where('category', 'Food & groceries')->firstOrFail();
        $this->assertSame('600.00', $budget->limit_amount);
        $this->assertSame('2026-10-01', $budget->month->format('Y-m-d'));
    }

    public function test_savings_contribution_updates_goal_and_creates_a_savings_record(): void
    {
        $user = User::factory()->create();
        $goal = $user->savingsGoals()->create(['name' => 'Emergency fund', 'target_amount' => 1000, 'current_amount' => 100]);

        $this->actingAs($user)->post(route('goals.contribute', $goal), ['amount' => '75.50'])
            ->assertRedirect();

        $this->assertDatabaseHas('savings_goals', ['id' => $goal->id, 'current_amount' => '175.50']);
        $this->assertDatabaseHas('financial_entries', [
            'user_id' => $user->id, 'savings_goal_id' => $goal->id, 'type' => 'savings', 'category' => 'Savings', 'amount' => '75.50',
        ]);

        $contribution = $user->financialEntries()->where('savings_goal_id', $goal->id)->firstOrFail();
        $this->actingAs($user)->delete(route('entries.destroy', $contribution))->assertRedirect();
        $this->assertSame('100.00', $goal->fresh()->current_amount);
    }

    public function test_chat_saves_question_and_builtin_educational_answer(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('coach.messages.store'), ['message' => 'How can I make a budget?'])
            ->assertRedirect(route('coach.index').'#conversation');

        $this->assertDatabaseHas('chat_messages', ['role' => 'user', 'content' => 'How can I make a budget?']);
        $this->assertDatabaseHas('chat_messages', ['role' => 'assistant']);
        $this->assertDatabaseHas('user_activities', ['user_id' => $user->id, 'event' => 'education_chat.message_sent']);
    }

    public function test_currency_cannot_be_changed_after_financial_records_exist(): void
    {
        $user = User::factory()->create();
        $user->financialEntries()->create([
            'type' => 'expense', 'category' => 'Food & groceries', 'description' => 'Lunch', 'amount' => 8, 'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($user)->put(route('settings.update'), ['name' => $user->name, 'currency' => 'LKR'])
            ->assertSessionHasErrors('currency');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'currency' => 'USD']);
    }
}
