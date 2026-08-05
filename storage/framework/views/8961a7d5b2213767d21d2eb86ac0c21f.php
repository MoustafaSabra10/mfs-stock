<?php $__env->startSection('title', 'AI Assistant'); ?>
<?php $__env->startSection('content'); ?>

<div class="max-w-3xl mx-auto flex flex-col h-[calc(100vh-8rem)]">

    
    <div class="flex items-center gap-3 mb-4 flex-shrink-0">
        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-200/50">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1 1 .03 2.7-1.4 2.7H4.198c-1.43 0-2.4-1.7-1.4-2.7L4.2 15.3"/>
            </svg>
        </div>
        <div>
            <h1 class="text-lg font-extrabold text-slate-800">AI Assistant</h1>
            <p class="text-xs text-slate-400">Knows your live stock, sales & clients</p>
        </div>
        <div class="ml-auto flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-full">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="text-xs font-semibold text-emerald-600">Live data</span>
        </div>
    </div>

    
    <div id="chat-window"
         class="flex-1 overflow-y-auto space-y-4 page-card p-5 mb-4 scroll-smooth">

        
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 2a8 8 0 100 16A8 8 0 0010 2zm0 14a6 6 0 110-12 6 6 0 010 12zm1-9a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"/>
                </svg>
            </div>
            <div class="bg-slate-50 border border-slate-100 rounded-2xl rounded-tl-sm px-4 py-3 max-w-lg">
                <p class="text-sm text-slate-700 font-medium">Hi! I'm your MFS business assistant. 👋</p>
                <p class="text-sm text-slate-500 mt-1">I have access to your live data — products, stock levels, orders, clients, and profit. Ask me anything about your business.</p>
            </div>
        </div>

    </div>

    
    <div id="suggestions" class="flex flex-wrap gap-2 mb-4 flex-shrink-0">
        <?php $__currentLoopData = [
            "What's my profit this month?",
            "Which products are low on stock?",
            "Who are my top clients?",
            "What should I restock first?",
            "How did this week compare to last week?",
            "Which product makes the most profit?",
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button onclick="sendSuggestion('<?php echo e($q); ?>')"
                class="text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 border border-indigo-100 px-3 py-1.5 rounded-xl transition-colors">
            <?php echo e($q); ?>

        </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <form id="chat-form" class="flex gap-2 flex-shrink-0" onsubmit="sendMessage(event)">
        <?php echo csrf_field(); ?>
        <input id="chat-input" type="text"
               placeholder="Ask anything about your business…"
               autocomplete="off"
               class="flex-1 border border-slate-200 rounded-2xl px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 bg-white">
        <button type="submit" id="send-btn"
                class="btn-primary text-white px-5 py-3 rounded-2xl font-semibold text-sm flex items-center gap-2 flex-shrink-0">
            <svg id="send-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
            <svg id="loading-icon" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Send
        </button>
    </form>

</div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
    || '<?php echo e(csrf_token()); ?>';

function sendSuggestion(text) {
    document.getElementById('chat-input').value = text;
    document.getElementById('suggestions').style.display = 'none';
    sendMessage(null);
}

async function sendMessage(event) {
    if (event) event.preventDefault();

    const input   = document.getElementById('chat-input');
    const message = input.value.trim();
    if (!message) return;

    // Hide suggestions after first message
    document.getElementById('suggestions').style.display = 'none';

    // Add user bubble
    appendBubble('user', message);
    input.value = '';

    // Show loading state
    setLoading(true);
    const typingId = appendTyping();

    try {
        const res = await fetch('<?php echo e(route("chat.ask")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ message }),
        });

        const data = await res.json();
        removeTyping(typingId);
        appendBubble('ai', data.reply || 'No response.');

    } catch (e) {
        removeTyping(typingId);
        appendBubble('ai', '❌ Something went wrong. Please try again.');
    } finally {
        setLoading(false);
    }
}

function appendBubble(role, text) {
    const window = document.getElementById('chat-window');

    if (role === 'user') {
        window.insertAdjacentHTML('beforeend', `
            <div class="flex justify-end">
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-2xl rounded-tr-sm px-4 py-3 max-w-lg shadow-sm shadow-indigo-200/40">
                    <p class="text-sm">${escapeHtml(text)}</p>
                </div>
            </div>
        `);
    } else {
        // Format AI response: bold **text**, newlines, bullet points
        const formatted = escapeHtml(text)
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n•/g, '\n•')
            .replace(/\n/g, '<br>');

        window.insertAdjacentHTML('beforeend', `
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1 1 .03 2.7-1.4 2.7H4.198c-1.43 0-2.4-1.7-1.4-2.7L4.2 15.3"/>
                    </svg>
                </div>
                <div class="bg-slate-50 border border-slate-100 rounded-2xl rounded-tl-sm px-4 py-3 max-w-lg">
                    <p class="text-sm text-slate-700 leading-relaxed">${formatted}</p>
                </div>
            </div>
        `);
    }

    window.scrollTop = window.scrollHeight;
}

let typingCounter = 0;
function appendTyping() {
    const id = 'typing-' + (++typingCounter);
    document.getElementById('chat-window').insertAdjacentHTML('beforeend', `
        <div id="${id}" class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1 1 .03 2.7-1.4 2.7H4.198c-1.43 0-2.4-1.7-1.4-2.7L4.2 15.3"/>
                </svg>
            </div>
            <div class="bg-slate-50 border border-slate-100 rounded-2xl rounded-tl-sm px-4 py-3">
                <div class="flex gap-1 items-center h-5">
                    <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                    <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                    <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                </div>
            </div>
        </div>
    `);
    document.getElementById('chat-window').scrollTop = 99999;
    return id;
}

function removeTyping(id) {
    document.getElementById(id)?.remove();
}

function setLoading(on) {
    document.getElementById('send-btn').disabled = on;
    document.getElementById('send-icon').classList.toggle('hidden', on);
    document.getElementById('loading-icon').classList.toggle('hidden', !on);
    document.getElementById('chat-input').disabled = on;
}

function escapeHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Desktop\Capstone Projects\baby_stock\resources\views/chat/index.blade.php ENDPATH**/ ?>