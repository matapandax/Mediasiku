(() => {
    const root = document.querySelector('[data-assistant]');
    if (!root) return;
    const panel = root.querySelector('.assistant-panel');
    const toggle = root.querySelector('.assistant-toggle');
    const input = root.querySelector('textarea');
    const form = root.querySelector('form');
    const send = form.querySelector('button');
    const messages = root.querySelector('.assistant-messages');
    const suggestions = root.querySelector('.assistant-suggestions');
    const greeting = messages.firstElementChild.cloneNode(true);
    let pending = null;
    const show = (open) => {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        (open ? input : toggle).focus();
    };
    toggle.addEventListener('click', () => show(panel.hidden));
    root.querySelector('.assistant-close').addEventListener('click', () => show(false));
    root.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) { event.preventDefault(); show(false); }
    });
    function add(text, type) {
        const element = document.createElement('div');
        element.className = `assistant-message ${type}`;
        element.textContent = text;
        messages.append(element);
        messages.scrollTop = messages.scrollHeight;
        return element;
    }
    function safeLink(text, href) {
        try {
            const url = new URL(href, location.origin);
            if (url.protocol !== 'https:' && url.origin !== location.origin) return null;
            const a = document.createElement('a');
            a.textContent = text;
            a.href = url.href;
            if (url.origin !== location.origin) { a.target = '_blank'; a.rel = 'noopener noreferrer'; }
            return a;
        } catch { return null; }
    }
    function setSuggestions(items) {
        suggestions.replaceChildren();
        for (const text of items.slice(0, 4)) {
            const button = document.createElement('button');
            button.type = 'button'; button.textContent = text;
            suggestions.append(button);
        }
    }
    const initialSuggestions = [...suggestions.children].map(b => b.textContent);
    root.querySelector('.assistant-reset').addEventListener('click', () => {
        pending?.abort(); pending = null; send.disabled = false;
        messages.replaceChildren(greeting.cloneNode(true)); setSuggestions(initialSuggestions);
        input.value = ''; input.focus();
    });
    suggestions.addEventListener('click', (event) => {
        if (!event.target.matches('button') || pending) return;
        input.value = event.target.textContent; form.requestSubmit();
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const message = input.value.trim();
        if (!message || pending) return;
        const controller = new AbortController(); pending = controller; send.disabled = true;
        add(message, 'from-user'); input.value = '';
        const waiting = add(root.dataset.searching, 'assistant-status');
        try {
            const response = await fetch(root.dataset.endpoint, {
                method: 'POST', credentials: 'same-origin', signal: controller.signal,
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({message}),
            });
            if (!response.ok) throw new Error(response.status === 429 ? root.dataset.limit : response.status === 419 ? root.dataset.expired : root.dataset.error);
            const result = await response.json();
            if (typeof result.answer !== 'string' || !Array.isArray(result.sources)) throw new Error(root.dataset.error);
            waiting.remove();
            const answer = add(result.answer, 'from-reference');
            for (const source of result.sources) {
                const link = safeLink(source.title, source.url);
                if (link) { const p = document.createElement('p'); p.className = 'assistant-source'; p.append(link); answer.append(p); }
            }
            if (result.notice) { const note = document.createElement('small'); note.textContent = result.notice; answer.append(note); }
            if (result.needs_mediation && result.mediation_url) {
                const link = safeLink(root.dataset.handoff, result.mediation_url);
                if (link) {
                    const handoff = document.createElement('div'); handoff.className = 'assistant-handoff';
                    link.className = 'button small'; handoff.append(link);
                    const note = document.createElement('small'); note.textContent = root.dataset.handoffNote;
                    handoff.append(note); answer.append(handoff);
                }
            }
            if (Array.isArray(result.suggestions)) setSuggestions(result.suggestions);
            messages.scrollTop = messages.scrollHeight;
        } catch (error) {
            if (error.name !== 'AbortError') { waiting.remove(); add(error.message || root.dataset.error, 'from-reference'); }
        } finally {
            if (pending === controller) { pending = null; send.disabled = false; }
        }
    });
})();
