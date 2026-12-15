@extends('layouts.workspace')
@section('title', 'Learning chat — Machinexas')
@section('page-title', 'Money questions')
@section('content')
<section class="panel" id="conversation">
    <p style="font-size:11px;color:#637277;line-height:1.7;margin-top:0">This conversation is separate from your financial records. The Coach does not receive your balances, budgets, goals, or transaction history. When Groq is configured, your question and up to eight recent chat messages are sent to Groq to generate a reply. Otherwise, built-in educational responses are used. Do not enter passwords, account numbers, or other sensitive details. Replies are general education, not individualized financial advice. <a href="{{ route('privacy') }}">Privacy details</a>.</p>
    <div class="chat-list" aria-live="polite">
        @forelse ($messages as $message)
            <div class="chat-bubble {{ $message->role === 'user' ? 'user' : '' }}"><small style="display:block;font-size:9px;opacity:.7;margin-bottom:5px">{{ $message->role === 'user' ? 'You' : 'Machinexas learning guide' }} · {{ $message->created_at->format('M j, g:i a') }}</small>{{ $message->content }}</div>
        @empty
            <div class="chat-bubble">Hi {{ auth()->user()->name }}. Ask me a general question about budgeting, income, expenses, saving goals, interest, or debt.</div>
        @endforelse
    </div>
    <form class="chat-form" method="POST" action="{{ route('coach.messages.store') }}">@csrf
        <label class="sr-only" for="coach-message">Your question</label><input id="coach-message" name="message" maxlength="1000" required placeholder="Ask about a money topic…" value="{{ old('message') }}">
        <button class="button small" type="submit">Send</button>
    </form>
</section>
@endsection
