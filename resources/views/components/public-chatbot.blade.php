<section class="public-chat-shell" aria-labelledby="public-chat-title">
    <div class="public-chat-heading">
        <div>
            <p class="support-kicker">Machinexas AI guide</p>
            <h3 id="public-chat-title">Start a conversation</h3>
        </div>
        <span class="support-status"><span aria-hidden="true"></span> Ready to chat</span>
        <button class="public-chat-close" type="button" data-public-chat-close aria-label="Close AI guide">×</button>
    </div>
    <p class="chat-privacy-note">Ask about Machinexas or general money topics. Don’t share private account or card details. <a href="{{ route('privacy') }}">Privacy</a></p>
    <div class="public-chat-transcript" data-public-chat-transcript aria-live="polite" aria-relevant="additions text">
        <p class="public-chat-message assistant">Hi! I can answer questions about Machinexas and explain general budgeting topics. What would you like to know?</p>
    </div>
    <p class="public-chat-error" data-public-chat-error role="alert" hidden></p>
    <form class="public-chat-form" data-public-chat-form action="{{ route('chatbot.messages.store') }}" method="POST">
        @csrf
        <label class="sr-only" for="public-chat-message">Your message</label>
        <input id="public-chat-message" name="message" data-public-chat-input maxlength="1000" autocomplete="off" required placeholder="Type your question…">
        <button type="submit"><span>Send</span><span class="material-symbols-outlined" aria-hidden="true">arrow_upward</span></button>
    </form>
    <p class="public-chat-disclaimer">AI-generated replies are general information, not personalized financial advice.</p>
</section>
