@extends('layouts.app')
@section('title', __('Register'))
@section('content')
<div class="container auth-shell section">@include('auth.introduction')<div class="card auth-card"><div class="auth-heading"><span class="eyebrow">Mediasiku / {{ __('Your workspace') }}</span><h1>{{ __('Create an account') }}</h1><p>{{ __('Start your mediation journey.') }}</p></div>
<form action="{{ route('register.store') }}" method="post" class="stack">@csrf
    <div><label for="name">{{ __('Full name') }}</label><input id="name" name="name" autocomplete="name" value="{{ old('name') }}" required autofocus maxlength="255"></div>
    <div><label for="email">{{ __('Email') }}</label><input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required maxlength="255"></div>
    <div><label for="password">{{ __('Password') }}</label><input id="password" name="password" type="password" autocomplete="new-password" required minlength="8"><small>{{ __('At least 8 characters.') }}</small></div>
    <div><label for="password_confirmation">{{ __('Confirm password') }}</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8"></div>
    <button class="button full" type="submit">{{ __('Register') }}</button>
</form>
<p class="center"><a href="{{ route('login') }}">{{ __('Already have an account? Login') }}</a></p>
</div></div>
@endsection
