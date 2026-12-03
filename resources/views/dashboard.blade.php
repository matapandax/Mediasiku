@extends('layouts.app')
@section('title', __('Dashboard'))
@section('content')
<div class="container section dashboard-page">
    <div class="split section-heading"><div><span class="eyebrow">{{ __(auth()->user()->role) }}</span><h1>{{ __('Dashboard') }}</h1><p>{{ __('Welcome, :name', ['name' => auth()->user()->name]) }}</p></div><div class="actions">
        @can('create', App\Models\MediationCase::class)<a class="button" href="{{ route('cases.create') }}">+ {{ __('Submit your case') }}</a>@endcan
        @if(auth()->user()->role === 'admin')<a class="button outline" href="{{ route('admin.users') }}">{{ __('Manage users') }} ({{ $userCount }})</a>@endif
    </div></div>
    <div class="grid four stats">
        @foreach(['total' => 'Total cases', 'pending' => 'Pending', 'active' => 'Active', 'completed' => 'Completed'] as $key => $label)
        <div class="card stat-card stat-{{ $key }}"><div class="stat-top"><p>{{ __($label) }}</p><span class="stat-icon"><x-icon :name="['total' => 'file', 'pending' => 'clock', 'active' => 'users', 'completed' => 'check'][$key]" /></span></div><strong>{{ $stats[$key] }}</strong><span class="stat-caption">{{ __('cases') }}</span></div>
        @endforeach
    </div>
    <section class="card cases-panel"><div class="split panel-heading"><h2>{{ __('Cases') }}</h2><span class="muted">{{ $cases->total() }} {{ __('cases') }}</span></div>
        <div class="table-wrap"><table><thead><tr><th>{{ __('Case') }}</th><th>{{ __('Applicant') }}</th><th>{{ __('Mediator') }}</th><th>{{ __('Status') }}</th><th>{{ __('Created') }}</th></tr></thead><tbody>
        @forelse($cases as $case)
            <tr><td><a href="{{ route('cases.show', $case) }}"><strong>{{ $case->title }}</strong></a><small>{{ __($case->category) }}</small></td><td>{{ $case->applicant->name }}</td><td>{{ $case->mediator?->name ?? __('Not assigned') }}</td><td><span class="badge {{ $case->status }}">{{ __($case->status) }}</span></td><td>{{ $case->created_at->format('d M Y') }}</td></tr>
        @empty<tr><td colspan="5" class="empty"><span class="empty-icon"><x-icon name="file" /></span><p>{{ __('No cases yet.') }}</p></td></tr>@endforelse
        </tbody></table></div>
        <div class="pagination">{{ $cases->links('pagination') }}</div>
    </section>
    <section class="card space-top schedule-panel"><div class="panel-heading"><span class="panel-icon"><x-icon name="calendar" /></span><h2>{{ __('Upcoming schedule') }}</h2></div>
        @forelse($meetings as $meeting)<a class="schedule-item split" href="{{ route('cases.show', $meeting) }}"><strong>{{ $meeting->title }}</strong><span>{{ $meeting->scheduled_at->format('d M Y, H:i') }} WIB</span></a>
        @empty<div class="empty-state"><span class="empty-icon"><x-icon name="calendar" /></span><p>{{ __('No sessions scheduled.') }}</p></div>@endforelse
    </section>
</div>
@endsection
