@extends('layouts.app')
@section('title', __('Help & FAQ'))
@section('content')
<div class="container narrow section"><h1>{{ __('Help & FAQ') }}</h1><p>{{ __('Answers to common questions about using Mediasiku.') }}</p>
<p><a href="{{ route('knowledge.sources') }}">{{ __('Reference library') }} ↗</a> · {{ __('Use the question button to look up legal terms and usage guidance.') }}</p>
@foreach([
    ['How do I submit a case?', 'Register an account, open your dashboard, choose Submit your case, and complete the case form with supporting documents.'],
    ['Who can view my documents?', 'Only you, the assigned mediator, and administrators can access your case documents.'],
    ['How is a mediator assigned?', 'An administrator reviews submitted cases and assigns a mediator. The assignment will appear in your case details.'],
    ['Where can I see my schedule?', 'Open your dashboard or case details to see the mediation schedule set by your mediator or administrator.'],
    ['Are video meetings and payments available?', 'Video conferencing, online payments, digital signatures, and AI consultation are not connected yet. Contact your mediator to arrange the session.']
] as [$question, $answer])
<details class="card faq"><summary>{{ __($question) }}</summary><p>{{ __($answer) }}</p></details>
@endforeach
</div>
@endsection
