@extends('layouts.app')
@section('title', $case->title)
@section('content')
<div class="container section"><a href="{{ route('dashboard') }}">← {{ __('Dashboard') }}</a>
    <div class="split section-heading space-top"><div><span class="eyebrow">{{ __('Case') }} #{{ $case->id }}</span><h1>{{ $case->title }}</h1></div><span class="badge {{ $case->status }}">{{ __($case->status) }}</span></div>
    <div class="grid case-layout"><div class="stack"><article class="card"><h2>{{ __('Description') }}</h2><p class="preserve-lines">{{ $case->description }}</p></article>
        <section class="card"><h2>{{ __('Documents') }}</h2>@forelse($case->documents as $document)<div class="split schedule-item"><a href="{{ route('documents.download', $document) }}">{{ $document->name }}</a><small>{{ number_format($document->size / 1024, 1) }} KB</small></div>@empty<p>{{ __('No documents uploaded.') }}</p>@endforelse</section>
    </div><aside class="stack"><section class="card"><h2>{{ __('Case details') }}</h2><dl>
        <dt>{{ __('Applicant') }}</dt><dd>{{ $case->applicant->name }}</dd><dt>{{ __('Mediator') }}</dt><dd>{{ $case->mediator?->name ?? __('Not assigned') }}</dd><dt>{{ __('Category') }}</dt><dd>{{ __($case->category) }}</dd><dt>{{ __('Priority') }}</dt><dd>{{ __($case->urgency) }}</dd><dt>{{ __('Preferred start date') }}</dt><dd>{{ $case->preferred_date?->format('d M Y') ?? '—' }}</dd><dt>{{ __('Scheduled session') }}</dt><dd>{{ $case->scheduled_at ? $case->scheduled_at->format('d M Y, H:i').' WIB' : __('Not scheduled') }}</dd>
    </dl></section>
    @can('update', $case)<section class="card"><h2>{{ __('Manage case') }}</h2><form method="post" action="{{ route('cases.update', $case) }}" class="stack">@csrf @method('PATCH')
        @if(auth()->user()->role === 'admin')<div><label for="mediator_id">{{ __('Assign mediator') }}</label><select id="mediator_id" name="mediator_id"><option value="">{{ __('Not assigned') }}</option>@foreach($mediators as $mediator)<option value="{{ $mediator->id }}" @selected((string) old('mediator_id', $case->mediator_id) === (string) $mediator->id)>{{ $mediator->name }}</option>@endforeach</select></div>@endif
        <div><label for="status">{{ __('Status') }}</label><select id="status" name="status">@foreach(App\Models\MediationCase::STATUSES as $status)<option value="{{ $status }}" @selected(old('status', $case->status) === $status)>{{ __($status) }}</option>@endforeach</select></div>
        <div><label for="scheduled_at">{{ __('Scheduled session') }} (WIB)</label><input id="scheduled_at" name="scheduled_at" type="datetime-local" value="{{ old('scheduled_at', $case->scheduled_at?->format('Y-m-d\TH:i')) }}"></div>
        <button class="button" type="submit">{{ __('Save changes') }}</button>
    </form></section>@endcan
    </aside></div>
</div>
@endsection
