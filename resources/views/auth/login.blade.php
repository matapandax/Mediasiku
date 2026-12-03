@extends('layouts.app')
@section('title', __('Login'))
@section('content')
<div class="container auth-shell section">@include('auth.introduction')<div class="card auth-card"><div class="auth-heading"><span class="eyebrow">Mediasiku / {{ __('Your workspace') }}</span><h1>{{ __('Welcome back') }}</h1><p>{{ __('Login to your mediation workspace.') }}</p></div>
<form action="{{ route('login.store') }}" method="post" class="stack">@csrf
    <div><label for="email">{{ __('Email') }}</label><input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus maxlength="255"></div>
    <div><label for="password">{{ __('Password') }}</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
    <label class="checkbox"><input type="checkbox" name="remember" value="1">{{ __('Remember me') }}</label>
    <button class="button full" type="submit">{{ __('Login') }}</button>
</form>
<p class="center"><a href="{{ route('register') }}">{{ __('Create an account') }}</a></p>
</div></div>
@endsection
