<div data-assistant data-endpoint="{{ route('legal-assistant.answer') }}" data-error="{{ __('The reference search is unavailable. Please try again.') }}" data-limit="{{ __('Too many questions. Please wait a minute and try again.') }}" data-expired="{{ __('Your session expired. Refresh this page and try again.') }}" data-searching="{{ __('Searching references…') }}" data-handoff="{{ __('Submit mediation') }}" data-handoff-note="{{ __('Explain your issue in the submission form. A case is only created after you submit that form.') }}">
    <button class="assistant-toggle button" type="button" aria-expanded="false" aria-controls="legal-assistant"><x-icon name="chat" />{{ __('Ask a question') }}</button>
    <section id="legal-assistant" class="assistant-panel" role="dialog" aria-labelledby="assistant-title" hidden>
        <header class="assistant-header"><div><h2 id="assistant-title">{{ __('Legal assistant') }}</h2><p>{{ __('Automatic answers from references') }}</p></div><button class="assistant-close" type="button" aria-label="{{ __('Close assistant') }}">×</button></header>
        <div class="assistant-toolbar"><a href="{{ route('knowledge.sources') }}">{{ __('Sources & coverage') }}</a><button class="text-button assistant-reset" type="button">{{ __('New conversation') }}</button></div>
        <div class="assistant-messages" role="log" aria-live="polite" aria-label="{{ __('Conversation') }}"><div class="assistant-message from-reference">{{ __('Hello! Ask about a legal term or how to use Mediasiku.') }}</div></div>
        <div class="assistant-suggestions" aria-label="{{ __('Suggested questions') }}">@foreach(['What is mediation?', 'What is a settlement deed?', 'What is breach of contract?', 'How do I submit a case?'] as $suggestion)<button type="button">{{ __($suggestion) }}</button>@endforeach</div>
        <form class="assistant-form">
            <label class="sr-only" for="assistant-message">{{ __('Your question') }}</label>
            <textarea id="assistant-message" name="message" rows="2" required maxlength="2000" placeholder="{{ __('Example: What is mediation?') }}"></textarea>
            <button class="button" type="submit" aria-label="{{ __('Send question') }}"><x-icon name="arrow" /></button>
            <small>{{ __('General references, not an assessment of your case.') }}</small>
        </form>
    </section>
    <noscript><a href="{{ route('knowledge.sources') }}">{{ __('Reference library') }}</a></noscript>
</div>
