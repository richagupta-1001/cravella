<!-- Cravella AI Floating Assistant -->

<div id="cravella-ai">

    <!-- Floating Button -->
    <button id="cravella-ai-toggle" type="button" aria-label="Open Cravella AI">
        <span class="ai-bot-icon"><img src="assets/img/ai.png" width="80px;"></span>
        <span class="ai-online-dot"></span>
    </button>

    <!-- Chat Window -->
    <div class="cravella-ai-window" id="cravella-ai-window">

        <!-- Header -->
        <div class="cravella-ai-header">

            <div class="ai-header-profile">
                <div class="ai-avatar"><img src="assets/img/ai.png" width="70px;"></div>

                <div>
                    <h4>Cravella AI</h4>
                    <span>● Online - Here to help</span>
                </div>
            </div>

            <button id="cravella-ai-close" type="button" aria-label="Close chat">
                &times;
            </button>

        </div>

        <!-- Chat Body -->
        <div class="cravella-ai-body" id="cravella-ai-body">

            <div class="ai-message ai-bot-message">
                <div class="ai-message-avatar"><img src="assets/img/ai.png" width="50px;"></div>

                <div class="ai-message-content">
                    <strong>Hello! Welcome to Cravella Bakery! 🎂</strong>

                    <p>
                        I am your AI assistant. I can help you
                        explore cakes, pastries, products and orders.
                    </p>

                    <p>
                        नमस्ते! मैं आपकी कैसे मदद कर सकती हूँ?
                    </p>
                </div>
            </div>

        </div>

        <!-- Typing Indicator -->
        <div id="cravella-ai-typing">
            Cravella AI is typing...
        </div>

        <!-- Quick Questions -->
        <div class="ai-quick-questions">
            <button type="button" data-question="Show me your cakes">
                🎂 Cakes
            </button>

            <button type="button" data-question="Show me your pastries">
                🧁 Pastries
            </button>

            <button type="button" data-question="How can I track my order?">
                📦 Track Order
            </button>
        </div>

        <!-- Input Area -->
        <div class="cravella-ai-footer">

            <button id="cravella-ai-mic" type="button" title="Speak">
                🎤
            </button>

            <input type="text" id="cravella-ai-input" placeholder="Ask me anything..." autocomplete="off">

            <button id="cravella-ai-send" type="button">
                ➤
            </button>

        </div>

        <div class="ai-footer-note">
            Powered by Cravella AI ❤️
        </div>

    </div>

</div>



<script src="assets/js/ai-assistant.js"></script>