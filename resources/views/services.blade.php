@extends('layouts.app')
@section('title', __('Services'))
@section('content')
<div class="container section"><div class="section-heading"><h1>{{ __('Our services') }}</h1><p>{{ __('Tools to support your mediation journey.') }}</p></div><div class="grid two">
@foreach([['Case submission', 'Describe your dispute and upload supporting documents.'], ['Mediator assignment', 'An administrator assigns a mediator suited to your case.'], ['Document management', 'Access supporting documents securely from your case workspace.'], ['Case tracking', 'View your case status, documents, and mediation schedule.']] as [$title, $description])
<article class="card"><h2>{{ __($title) }}</h2><p>{{ __($description) }}</p></article>
@endforeach
</div><div class="actions"><a class="button" href="{{ auth()->check() ? route('dashboard') : route('register') }}">{{ __('Get started') }}</a></div></div>
@endsection
