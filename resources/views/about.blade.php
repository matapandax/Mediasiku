@extends('layouts.app')
@section('title', __('About'))
@section('content')
<div class="container narrow section"><article class="card prose"><span class="eyebrow">{{ __('About Mediasiku') }}</span><h1>{{ __('Bringing people closer to resolution') }}</h1><p>{{ __('Mediasiku connects applicants and mediators through an accessible online workspace. Our aim is to make dispute management clearer, more organized, and easier to follow.') }}</p><h2>{{ __('Our mission') }}</h2><p>{{ __('Help people find common ground through mediation, supported by transparent case tracking and secure document management.') }}</p><a class="button" href="{{ route('services') }}">{{ __('Explore services') }}</a></article></div>
@endsection
