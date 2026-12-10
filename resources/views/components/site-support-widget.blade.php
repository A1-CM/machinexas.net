<details class="support-widget" data-public-chat-widget>
    <summary class="support-launcher" aria-label="Open Machinexas chatbot">
        <span class="support-launcher-dot" aria-hidden="true"></span>
        <span>Chat with Machinexas</span>
    </summary>
    <section class="support-panel" aria-labelledby="support-title">
        <div class="support-panel-heading">
            <div>
                <p class="support-kicker">Machinexas chatbot</p>
                <h2 id="support-title">Ask me anything</h2>
            </div>
            <span class="support-status">AI chat</span>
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
            <button type="submit">Send</button>
        </form>
        <p class="public-chat-disclaimer">AI-generated replies are general information, not personalized financial advice.</p>
    </section>
</details>
