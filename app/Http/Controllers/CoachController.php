<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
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
        $conversation = $request->user()->conversation()->firstOrCreate([]);
        $reply = $this->groqReply($conversation, $validated['message']) ?? $this->educationalReply($validated['message']);

        DB::transaction(function () use ($request, $conversation, $validated, $reply): void {
            $conversation->messages()->create(['role' => 'user', 'content' => $validated['message']]);
            $conversation->messages()->create(['role' => 'assistant', 'content' => $reply]);
            $request->user()->activities()->create(['event' => 'education_chat.message_sent']);
        });

        return $returnToDashboard
            ? redirect()->route('dashboard')->withFragment('coach')
            : redirect()->route('coach.index')->withFragment('conversation');
    }

    private function groqReply(Conversation $conversation, string $question): ?string
    {
        $apiKey = config('services.groq.api_key');

        if (! is_string($apiKey) || $apiKey === '') {
            return null;
        }

        $messages = [[
            'role' => 'system',
            'content' => 'You are the Machinexas financial education coach. Give clear, general explanations about budgeting, saving, income, expenses, and common money concepts. This is education, not individualized financial, investment, tax, credit, or legal advice. Do not recommend specific financial products or promise outcomes. Do not claim to access the user’s stored budget or transactions. Never ask for passwords, bank credentials, full account numbers, payment card numbers, or government identifiers. If a question needs personal professional advice, say so and suggest a qualified local professional. Keep replies concise and practical.',
        ]];

        $history = $conversation->messages()->latest()->limit(8)->get()->reverse();

        foreach ($history as $message) {
            if (in_array($message->role, ['user', 'assistant'], true)) {
                $messages[] = ['role' => $message->role, 'content' => $message->content];
            }
        }

        $messages[] = ['role' => 'user', 'content' => $question];

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(20)
                ->post(rtrim((string) config('services.groq.base_url'), '/').'/chat/completions', [
                    'model' => config('services.groq.model'),
                    'messages' => $messages,
                    'max_completion_tokens' => 512,
                    'reasoning_format' => 'hidden',
                    'reasoning_effort' => 'low',
                    'temperature' => 0.4,
                ]);
        } catch (ConnectionException $exception) {
            logger()->warning('Groq chatbot request could not connect.', ['exception' => $exception::class]);

            return null;
        }

        if (! $response->successful()) {
            logger()->warning('Groq chatbot returned an unsuccessful response.', ['status' => $response->status()]);

            return null;
        }

        $reply = $response->json('choices.0.message.content');

        return is_string($reply) && trim($reply) !== '' ? trim($reply) : null;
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
            default => 'I can share general explanations about budgeting, income, expenses, saving goals, and common money terms. Try asking about one of those topics. These responses are general education and not individualized financial advice.',
        };
    }
}
