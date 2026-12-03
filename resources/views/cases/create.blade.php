@extends('layouts.app')
@section('title', __('Submit your case'))
@section('content')
<div class="container narrow section">
    <a href="{{ route('dashboard') }}">← {{ __('Dashboard') }}</a>
    <div class="section-heading space-top"><h1>{{ __('Submit your case') }}</h1><p>{{ __('Describe your dispute and attach supporting documents for mediation.') }}</p></div>
    <section class="card" aria-label="{{ __('Mediation submission') }}">
        <form action="{{ route('cases.store') }}" method="post" enctype="multipart/form-data" class="stack">@csrf
            <div><label for="title">{{ __('Case title') }} *</label><input id="title" name="title" value="{{ old('title') }}" required maxlength="255"></div>
            <div><label for="description">{{ __('Description') }} *</label><textarea id="description" name="description" rows="7" maxlength="20000" required>{{ old('description') }}</textarea></div>
            <div class="grid two">
                <div><label for="category">{{ __('Category') }} *</label><select id="category" name="category" required><option value="">{{ __('Select a category') }}</option>@foreach($categories as $category)<option value="{{ $category }}" @selected(old('category') === $category)>{{ __($category) }}</option>@endforeach</select></div>
                <div><label for="urgency">{{ __('Priority') }}</label><select id="urgency" name="urgency">@foreach(['low', 'normal', 'high', 'urgent'] as $priority)<option value="{{ $priority }}" @selected(old('urgency', 'normal') === $priority)>{{ __($priority) }}</option>@endforeach</select></div>
            </div>
            <div><label for="preferred_date">{{ __('Preferred start date') }}</label><input id="preferred_date" name="preferred_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('preferred_date') }}"></div>
            <div class="upload"><label for="documents">{{ __('Supporting documents') }}</label><input id="documents" type="file" name="documents[]" multiple accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png"><small>{{ __('Up to 10 files, 10 MB per file. PDF, DOC, DOCX, TXT, JPG, PNG.') }}</small></div>
            <div class="actions"><button class="button" type="submit">{{ __('Submit mediation case') }}</button><a class="button secondary" href="{{ route('dashboard') }}">{{ __('Cancel') }}</a></div>
        </form>
    </section>
</div>
@endsection
