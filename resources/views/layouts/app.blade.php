@php($workspace = auth()->check() && request()->routeIs('dashboard', 'cases.*', 'admin.*'))
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ __('Online mediation for a fair resolution.') }}">
    <meta name="theme-color" content="#2855c5">
    <title>@yield('title', 'Mediasiku') · Mediasiku</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body @class(['workspace' => $workspace, 'auth-page' => request()->routeIs('login', 'register')])>
<a class="skip-link" href="#main">{{ __('Skip to content') }}</a>
<header class="header">
    <nav class="container navigation" aria-label="{{ __('Main navigation') }}">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><x-icon name="scale" /></span> Mediasiku<span class="brand-dot">.</span></a>
        <div class="nav-links">
            @foreach(['home' => 'Home', 'about' => 'About', 'services' => 'Services'] as $route => $label)
                <a @class(['active' => request()->routeIs($route)]) href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ __($label) }}</a>
            @endforeach
            @auth <a @class(['active' => $workspace]) href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
            @else <a href="{{ route('login') }}">{{ __('Login') }}</a><a class="button small" href="{{ route('register') }}">{{ __('Register') }} <x-icon name="arrow" /></a> @endauth
        </div>
        <div class="nav-tools">
            <form action="{{ route('language') }}" method="post" class="language-form">@csrf
                <x-icon name="globe" />
                <label class="sr-only" for="locale">{{ __('Language') }}</label>
                <select id="locale" name="locale"><option value="id" @selected(app()->getLocale() === 'id')>ID</option><option value="en" @selected(app()->getLocale() === 'en')>EN</option></select>
                <button class="text-button" type="submit" aria-label="{{ __('Change language') }}"><x-icon name="check" /></button>
            </form>
            @auth
                <span class="avatar" title="{{ auth()->user()->name }}">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <form action="{{ route('logout') }}" method="post">@csrf<button class="logout-button" aria-label="{{ __('Logout') }}" title="{{ __('Logout') }}"><x-icon name="logout" /></button></form>
            @endauth
        </div>
        <details class="mobile-menu"><summary aria-label="{{ __('Menu') }}"><x-icon name="menu" /></summary><div>
            @foreach(['home' => 'Home', 'about' => 'About', 'services' => 'Services'] as $route => $label)<a href="{{ route($route) }}">{{ __($label) }}</a>@endforeach
            @auth <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
            @else <a href="{{ route('login') }}">{{ __('Login') }}</a><a href="{{ route('register') }}">{{ __('Register') }}</a> @endauth
        </div></details>
    </nav>
</header>
@if($workspace)
<aside class="sidebar" aria-label="{{ __('Your mediation workspace') }}">
    <div class="sidebar-heading">{{ __('Your workspace') }}</div>
    <nav class="sidebar-nav">
        <a @class(['selected' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}"><x-icon name="grid" />{{ __('Dashboard') }}</a>
        @can('create', App\Models\MediationCase::class)<a @class(['selected' => request()->routeIs('cases.create')]) href="{{ route('cases.create') }}"><x-icon name="plus" />{{ __('Submit your case') }}</a>@endcan
        @if(auth()->user()->role === 'admin')<a @class(['selected' => request()->routeIs('admin.*')]) href="{{ route('admin.users') }}"><x-icon name="users" />{{ __('Manage users') }}</a>@endif
        <a href="{{ route('help') }}"><x-icon name="help" />{{ __('Help & FAQ') }}</a>
    </nav>
    <div class="sidebar-bottom"><span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><div><strong>{{ auth()->user()->name }}</strong><small>{{ __(auth()->user()->role) }}</small></div></div>
</aside>
@endif
<main id="main" class="layout-main">
    @if(session('status'))<div class="container alert success" role="status"><x-icon name="check" /><span>{{ session('status') }}</span></div>@endif
    @if($errors->any())<div class="container alert error" role="alert"><strong>{{ __('Please check the form.') }}</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="footer"><div class="container split"><a class="footer-brand" href="{{ route('home') }}">Mediasiku<span>.</span></a><span>© {{ date('Y') }} · {{ __('Online mediation for a fair resolution.') }}</span><a href="{{ route('help') }}">{{ __('Help & FAQ') }} ↗</a></div></footer>
@include('partials.legal-assistant')
<script src="{{ asset('js/legal-assistant.js') }}?v={{ filemtime(public_path('js/legal-assistant.js')) }}" defer></script>
</body>
</html>
