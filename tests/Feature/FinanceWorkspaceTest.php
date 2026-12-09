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
