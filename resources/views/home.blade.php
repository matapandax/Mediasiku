@extends('layouts.app')
@section('title', __('Home'))
@section('content')
<section class="hero">
    <div class="container hero-grid"><div class="hero-copy">
        <span class="eyebrow">{{ __('Online mediation platform') }}</span>
        <h1>{{ __('Resolve disputes with confidence') }}</h1>
        <p class="lead">{{ __('A simpler way to find common ground. Submit your case, connect with a mediator, and follow every step of your resolution.') }}</p>
        <div class="actions"><a class="button accent" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ __('Get started') }} →</a><a class="button outline" href="{{ route('services') }}">{{ __('Explore services') }}</a></div>
    </div>
        <div class="hero-visual" aria-label="{{ __('A clear path to resolution') }}">
            <div class="visual-label"><span class="status-dot"></span>{{ __('Your mediation workspace') }}<x-icon name="shield" /></div>
            <div class="visual-symbol"><x-icon name="scale" /></div>
            <h2>{{ __('A clear path to resolution') }}</h2>
            <p>{{ __('Everything you need to manage your mediation in one place.') }}</p>
            <div class="visual-steps">
                @foreach([['file', 'Submit your case'], ['users', 'Connect with a mediator'], ['check', 'Track your progress']] as [$icon, $label])
                <div><span class="mini-icon"><x-icon :name="$icon" /></span><strong>{{ __($label) }}</strong><span class="step-index">0{{ $loop->iteration }}</span></div>
                @endforeach
            </div>
            <div class="visual-footnote"><x-icon name="shield" />{{ __('Secure account and private documents') }}</div>
        </div>
    </div>
</section>
<section class="container section">
    <div class="center section-heading"><h2>{{ __('A clear path to resolution') }}</h2><p>{{ __('Everything you need to manage your mediation in one place.') }}</p></div>
    <div class="grid three">
        @foreach([['01', 'Submit your case', 'Describe your dispute and upload supporting documents.'], ['02', 'Connect with a mediator', 'An administrator assigns a mediator suited to your case.'], ['03', 'Track your progress', 'View your case status, documents, and mediation schedule.']] as [$number, $title, $description])
        <article class="card process-card"><span class="icon-box">{{ $number }}</span><h3>{{ __($title) }}</h3><p>{{ __($description) }}</p></article>
        @endforeach
    </div>
</section>
<section class="tinted"><div class="container section grid two">
    <div><span class="eyebrow">{{ __('Built around your needs') }}</span><h2>{{ __('Keep your case organized') }}</h2><p>{{ __('Manage commercial, employment, property, family, and contract disputes through a single platform.') }}</p><a class="button" href="{{ route('about') }}">{{ __('About Mediasiku') }}</a></div>
    <div class="card"><h3>{{ __('Your mediation workspace') }}</h3><ul class="feature-list"><li>{{ __('Secure account and private documents') }}</li><li>{{ __('Case status and schedule updates') }}</li><li>{{ __('Dedicated dashboards for each role') }}</li><li>{{ __('Indonesian and English support') }}</li></ul></div>
</div></section>
@endsection
