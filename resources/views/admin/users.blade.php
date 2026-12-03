@extends('layouts.app')
@section('title', __('Manage users'))
@section('content')
<div class="container section"><a href="{{ route('dashboard') }}">← {{ __('Dashboard') }}</a><h1>{{ __('Manage users') }}</h1><div class="card table-wrap"><table><thead><tr><th>{{ __('Full name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Role') }}</th><th>{{ __('Actions') }}</th></tr></thead><tbody>
@foreach($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ __($user->role) }}</td><td><form action="{{ route('admin.users.update', $user) }}" method="post" class="actions">@csrf @method('PATCH')<label class="sr-only" for="role-{{ $user->id }}">{{ __('Role') }}: {{ $user->name }}</label><select id="role-{{ $user->id }}" name="role">@foreach(['applicant', 'mediator', 'admin'] as $role)<option value="{{ $role }}" @selected($user->role === $role)>{{ __($role) }}</option>@endforeach</select><button class="button small">{{ __('Save') }}</button></form></td></tr>@endforeach
</tbody></table><div class="pagination">{{ $users->links('pagination') }}</div></div></div>
@endsection
