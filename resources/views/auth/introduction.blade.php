<aside class="auth-introduction">
    <span class="auth-emblem"><x-icon name="scale" /></span>
    <span class="eyebrow">{{ __('Online mediation platform') }}</span>
    <h2>{{ __('Resolve disputes with confidence') }}</h2>
    <p>{{ __('A simpler way to find common ground. Submit your case, connect with a mediator, and follow every step of your resolution.') }}</p>
    <div class="auth-benefits">
        @foreach([['shield', 'Secure account and private documents'], ['clock', 'Case status and schedule updates'], ['users', 'Dedicated dashboards for each role']] as [$icon, $label])
            <div><x-icon :name="$icon" /><span>{{ __($label) }}</span></div>
        @endforeach
    </div>
    <div class="auth-note">{{ __('Online mediation for a fair resolution.') }}</div>
</aside>
