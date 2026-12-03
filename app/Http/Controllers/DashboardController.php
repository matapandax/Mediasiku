<?php

namespace App\Http\Controllers;

use App\Models\MediationCase;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $query = MediationCase::query()
            ->when($user->role === 'applicant', fn ($q) => $q->where('applicant_id', $user->id))
            ->when($user->role === 'mediator', fn ($q) => $q->where('mediator_id', $user->id));
        $stats = [
            'total' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'active' => (clone $query)->whereIn('status', ['assigned', 'in_progress'])->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
        ];

        return view('dashboard', [
            'stats' => $stats,
            'cases' => (clone $query)->with(['applicant', 'mediator'])->latest()->paginate(10),
            'meetings' => (clone $query)->where('scheduled_at', '>=', now())->whereIn('status', ['assigned', 'in_progress'])->orderBy('scheduled_at')->limit(5)->get(),
            'userCount' => $user->role === 'admin' ? User::count() : null,
        ]);
    }
}
