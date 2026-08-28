<!-- ═══════════════════════════════════════════════════════════
     WIDGET ASSISTANT IA BAF (EXCLUSIF ADMINISTRATEUR)
════════════════════════════════════════════════════════════════ -->
<style>
    /* Floating Launcher Button */
    .ai-fab-btn {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #2563eb 100%);
        color: white;
        border: none;
        border-radius: 9999px;
        padding: 14px 22px;
        box-shadow: 0 10px 30px rgba(79, 70, 229, 0.45);
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 800;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        animation: aiFloatPulse 3s ease-in-out infinite alternate;
    }
    .ai-fab-btn:hover {
        transform: translateY(-4px) scale(1.04);
        box-shadow: 0 16px 36px rgba(79, 70, 229, 0.6);
    }
    @keyframes aiFloatPulse {
        0% { box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4); }
        100% { box-shadow: 0 14px 35px rgba(124, 58, 237, 0.65); }
    }

    /* Chat Panel Window */
    .ai-chat-panel {
        position: fixed;
        bottom: 95px;
        right: 28px;
        width: 440px;
        max-width: calc(100vw - 40px);
        height: 620px;
        max-height: calc(100vh - 120px);
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(226, 232, 240, 0.8);
        display: flex;
        flex-direction: column;
        z-index: 10000;
        overflow: hidden;
        transform: translateY(20px) scale(0.96);
        opacity: 0;
        pointer-events: none;
        transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1), width 0.25s ease, height 0.25s ease;
    }
    .ai-chat-panel.open {
        transform: translateY(0) scale(1);
        opacity: 1;
        pointer-events: all;
    }
    .ai-chat-panel.expanded {
        width: min(920px, calc(100vw - 50px));
        height: min(88vh, 850px);
        max-height: calc(100vh - 110px);
    }

    /* Chat Header */
    .ai-chat-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%);
        color: white;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }

    /* Suggestions bar */
    .ai-chips-bar {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding: 10px 14px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        scrollbar-width: none;
    }
    .ai-chips-bar::-webkit-scrollbar { display: none; }
    .ai-chip {
        white-space: nowrap;
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 12px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9999px;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ai-chip:hover {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Messages container */
    .ai-messages-box {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        background: #f8fafc;
    }

    /* Message Bubbles */
    .ai-msg {
        display: flex;
        gap: 10px;
        max-width: 88%;
        font-size: 13.5px;
        line-height: 1.55;
    }
    .ai-msg.user {
        align-self: flex-end;
        flex-direction: row-reverse;
    }
    .ai-msg.bot {
        align-self: flex-start;
    }
    .ai-bubble {
        padding: 12px 16px;
        border-radius: 18px;
        word-break: break-word;
    }
    .ai-msg.user .ai-bubble {
        background: linear-gradient(135deg, #4f46e5, #4338ca);
        color: #ffffff;
        border-bottom-right-radius: 4px;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }
    .ai-msg.bot .ai-bubble {
        background: #ffffff;
        color: #1e293b;
        border-bottom-left-radius: 4px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }

    /* Markdown styling inside AI bubble */
    .ai-bubble h3 { font-size: 14.5px; font-weight: 800; color: #1e1b4b; margin: 0 0 6px 0; }
    .ai-bubble p { margin: 0 0 6px 0; }
    .ai-bubble ul { margin: 4px 0 8px 16px; padding: 0; }
    .ai-bubble li { margin-bottom: 3px; }
    .ai-bubble code { background: #f1f5f9; color: #4338ca; padding: 2px 6px; border-radius: 6px; font-weight: 700; font-size: 12px; }
    .ai-bubble a { color: #2563eb; font-weight: 700; text-decoration: underline; }
    .ai-bubble a:hover { color: #1d4ed8; }

    /* Typing indicator */
    .ai-typing-dot {
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #6366f1;
        margin: 0 2px;
        animation: aiDotBounce 1.2s infinite ease-in-out;
    }
    .ai-typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .ai-typing-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes aiDotBounce {
        0%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-6px); }
    }

    /* Footer Input */
    .ai-chat-footer {
        padding: 12px 14px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .ai-input {
        flex: 1;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 10px 14px;
        font-size: 13px;
        outline: none;
        transition: border 0.15s;
    }
    .ai-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    .ai-send-btn {
        background: #4f46e5;
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s;
    }
    .ai-send-btn:hover { background: #4338ca; }
</style>

<!-- Floating Launcher Button -->
<button class="ai-fab-btn" id="aiLauncherBtn" onclick="toggleAiChat()">
    <span style="font-size: 18px;">✨</span>
    <span>Assistant IA BAF</span>
    <span style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 8px #22c55e;"></span>
</button>

<!-- Chat Window Drawer -->
<div class="ai-chat-panel" id="aiChatPanel">
    <!-- Header -->
    <div class="ai-chat-header">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 34px; height: 34px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                🤖
            </div>
            <div>
                <div style="font-weight: 800; font-size: 14.5px;">Copilot IA — BAF Admin</div>
                <div style="font-size: 11px; opacity: 0.8; display: flex; align-items: center; gap: 4px;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Connecté à la base de données
                </div>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 6px;">
            <button onclick="toggleAiExpand()" id="aiExpandBtn" title="Agrandir la fenêtre" style="background: rgba(255,255,255,0.12); border: none; color: white; border-radius: 6px; cursor: pointer; padding: 4px 8px; font-size: 13px; display: flex; align-items: center; justify-content: center; transition: background 0.15s;">
                ⛶
            </button>
            <button onclick="clearAiChat()" title="Effacer la discussion" style="background: none; border: none; color: white; opacity: 0.7; cursor: pointer; padding: 4px; font-size: 14px;">🗑️</button>
            <button onclick="toggleAiChat()" title="Fermer" style="background: none; border: none; color: white; opacity: 0.8; cursor: pointer; padding: 4px; font-size: 20px; line-height: 1;">×</button>
        </div>
    </div>

    <!-- Quick Suggestion Chips -->
    <div class="ai-chips-bar">
        <button class="ai-chip" onclick="sendAiPrompt('Fais-moi la synthèse des risques de délai (45j, 60j, 90j)')">⚠️ Synthèse Risques</button>
        <button class="ai-chip" onclick="sendAiPrompt('Quel est le bilan financier et les montants par organisme ?')">💰 Bilan Financier</button>
        <button class="ai-chip" onclick="sendAiPrompt('Y a-t-il des bordereaux rejetés ?')">❌ Bordereaux Rejetés</button>
        <button class="ai-chip" onclick="sendAiPrompt('Rédige une note de synthèse pour la direction')">📄 Note Direction</button>
        <button class="ai-chip" onclick="sendAiPrompt('Montre-moi les dernières actions du journal d audit')">📋 Dernières Actions</button>
    </div>

    <!-- Messages Container -->
    <div class="ai-messages-box" id="aiMessagesBox">
        <div class="ai-msg bot">
            <div style="font-size: 22px;">🤖</div>
            <div class="ai-bubble">
                <p>👋 Bonjour <strong><?= htmlspecialchars($adminName ?? 'Administrateur') ?></strong> !</p>
                <p>Je suis votre <strong>Copilot IA dédié à l'administration du BAF</strong>. Je peux analyser vos flux de facturation, surveiller les délais légaux et rechercher des dossiers patients en temps réel.</p>
                <p style="font-size: 12px; color: #64748b; margin-top: 6px;"><em>Cliquez sur une suggestion ci-dessus ou posez-moi votre question directement !</em></p>
            </div>
        </div>
    </div>

    <!-- Input Bar -->
    <form class="ai-chat-footer" id="aiForm" onsubmit="handleAiSubmit(event)">
        <input type="text" id="aiInput" class="ai-input" placeholder="Posez une question à l'IA ou donnez un ordre..." autocomplete="off">
        <button type="submit" class="ai-send-btn" id="aiSendBtn" title="Envoyer">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
    </form>
</div>

<!-- JavaScript Client -->
<script>
let aiChatOpen = false;
let aiChatExpanded = false;

function toggleAiChat() {
    aiChatOpen = !aiChatOpen;
    const panel = document.getElementById('aiChatPanel');
    if (aiChatOpen) {
        panel.classList.add('open');
        document.getElementById('aiInput').focus();
    } else {
        panel.classList.remove('open');
    }
}

function toggleAiExpand() {
    aiChatExpanded = !aiChatExpanded;
    const panel = document.getElementById('aiChatPanel');
    const btn = document.getElementById('aiExpandBtn');
    if (aiChatExpanded) {
        panel.classList.add('expanded');
        btn.innerHTML = '🗗';
        btn.title = 'Réduire la fenêtre';
    } else {
        panel.classList.remove('expanded');
        btn.innerHTML = '⛶';
        btn.title = 'Agrandir la fenêtre';
    }
}

function clearAiChat() {
    sessionStorage.removeItem('ai_baf_chat');
    document.getElementById('aiMessagesBox').innerHTML = `
        <div class="ai-msg bot">
            <div style="font-size: 22px;">🤖</div>
            <div class="ai-bubble">
                <p>Discussion réinitialisée. En quoi puis-je vous aider, <strong><?= htmlspecialchars($adminName ?? 'Administrateur') ?></strong> ?</p>
            </div>
        </div>
    `;
}

function sendAiPrompt(promptText) {
    document.getElementById('aiInput').value = promptText;
    document.getElementById('aiForm').dispatchEvent(new Event('submit'));
}

// Convert markdown subset into HTML (navigation dans le même onglet)
function formatMarkdown(text) {
    if (!text) return '';
    let html = text
        .replace(/\n\n/g, '<br><br>')
        .replace(/\n/g, '<br>')
        .replace(/### (.*?)(<br>|$)/g, '<h3>$1</h3>')
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/`([^`]+)`/g, '<code>$1</code>')
        .replace(/\[(.*?)\]\((.*?)\)/g, '<a href="$2" style="color:#2563eb;font-weight:700;text-decoration:underline;">$1</a>');
    return html;
}

// Restore chat history from sessionStorage on page load
window.addEventListener('DOMContentLoaded', () => {
    const savedChat = sessionStorage.getItem('ai_baf_chat');
    if (savedChat) {
        document.getElementById('aiMessagesBox').innerHTML = savedChat;
        const box = document.getElementById('aiMessagesBox');
        box.scrollTop = box.scrollHeight;
    }
});

function saveAiChatState() {
    const box = document.getElementById('aiMessagesBox');
    if (box) {
        sessionStorage.setItem('ai_baf_chat', box.innerHTML);
    }
}

async function handleAiSubmit(e) {
    e.preventDefault();
    const input = document.getElementById('aiInput');
    const msg = input.value.trim();
    if (!msg) return;

    const box = document.getElementById('aiMessagesBox');

    // 1. Append User Message
    const userMsgEl = document.createElement('div');
    userMsgEl.className = 'ai-msg user';
    userMsgEl.innerHTML = `<div class="ai-bubble">${msg.replace(/</g, "&lt;").replace(/>/g, "&gt;")}</div>`;
    box.appendChild(userMsgEl);

    input.value = '';
    box.scrollTop = box.scrollHeight;

    // 2. Append Typing Indicator
    const typingEl = document.createElement('div');
    typingEl.className = 'ai-msg bot';
    typingEl.id = 'aiTypingBubble';
    typingEl.innerHTML = `
        <div style="font-size: 22px;">🤖</div>
        <div class="ai-bubble" style="padding: 10px 14px;">
            <span class="ai-typing-dot"></span>
            <span class="ai-typing-dot"></span>
            <span class="ai-typing-dot"></span>
        </div>
    `;
    box.appendChild(typingEl);
    box.scrollTop = box.scrollHeight;

    // 3. Request Backend API
    try {
        const response = await fetch('../api/ai_copilot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: msg })
        });
        const data = await response.json();

        // Remove typing
        const tEl = document.getElementById('aiTypingBubble');
        if (tEl) tEl.remove();

        const botMsgEl = document.createElement('div');
        botMsgEl.className = 'ai-msg bot';
        
        if (data.success) {
            botMsgEl.innerHTML = `
                <div style="font-size: 22px;">🤖</div>
                <div class="ai-bubble">${formatMarkdown(data.reply)}</div>
            `;
        } else {
            botMsgEl.innerHTML = `
                <div style="font-size: 22px;">⚠️</div>
                <div class="ai-bubble" style="color: #991b1b; background: #fee2e2;">
                    ${data.message || "Une erreur est survenue lors de l'analyse IA."}
                </div>
            `;
        }
        box.appendChild(botMsgEl);
        box.scrollTop = box.scrollHeight;
        saveAiChatState();

    } catch (err) {
        const tEl = document.getElementById('aiTypingBubble');
        if (tEl) tEl.remove();

        const botMsgEl = document.createElement('div');
        botMsgEl.className = 'ai-msg bot';
        botMsgEl.innerHTML = `
            <div style="font-size: 22px;">⚠️</div>
            <div class="ai-bubble" style="color: #991b1b; background: #fee2e2;">
                Erreur de communication avec le service IA.
            </div>
        `;
        box.appendChild(botMsgEl);
        box.scrollTop = box.scrollHeight;
        saveAiChatState();
    }
}
</script>
