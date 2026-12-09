<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CoachController extends Controller
{
    public function index(Request $request): View
    {
        $conversation = $request->user()->conversation()->firstOrCreate([]);

        return view('workspace.coach', [
            'messages' => $conversation->messages()->oldest()->limit(80)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['message' => ['required', 'string', 'max:1000']]);
        $returnToDashboard = $request->input('return_to') === 'dashboard';

        DB::transaction(function () use ($request, $validated): void {
            $conversation = $request->user()->conversation()->firstOrCreate([]);
            $conversation->messages()->create(['role' => 'user', 'content' => $validated['message']]);
            $conversation->messages()->create(['role' => 'assistant', 'content' => $this->educationalReply($validated['message'])]);
            $request->user()->activities()->create(['event' => 'education_chat.message_sent']);
        });

        return $returnToDashboard
            ? redirect()->route('dashboard')->withFragment('coach')
            : redirect()->route('coach.index')->withFragment('conversation');
    }

    private function educationalReply(string $question): string
    {
        $question = mb_strtolower($question);

        return match (true) {
            str_contains($question, 'budget') => 'A budget is a plan for how you expect to use income over a chosen period. Start with regular bills, add flexible spending, and compare the plan with the records you enter. You can adjust it when circumstances change.',
            str_contains($question, 'save') || str_contains($question, 'goal') => 'A savings goal can be easier to follow when it has a clear purpose, target amount, and optional date. Record contributions when you make them, then review progress against the information you entered.',
            str_contains($question, 'interest') => 'Interest is an amount paid or earned for the use of money. How it is calculated depends on the account or agreement. Check the provider terms and fees for details; this explanation is general education.',
            str_contains($question, 'expense') || str_contains($question, 'spend') => 'Try grouping expenses into categories that make sense for your household. Comparing recorded totals over the same period can help you notice patterns, but the records are only as complete as the information you add.',
            str_contains($question, 'income') => 'Income is money received during a period. For a useful budget, decide whether you are recording gross or take-home amounts and use the same approach consistently.',
            str_contains($question, 'debt') => 'Debt is money owed under an agreement. Review the balance, payment dates, interest terms, and fees in the original account documents. For advice about your circumstances, speak with a qualified local professional.',
            default => 'I can share general explanations about budgeting, income, expenses, saving goals, and common money terms. Try asking about one of those topics. I use a small set of built-in educational responses and do not provide individualized financial advice.',
        };
    }
}
