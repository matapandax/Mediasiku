<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('admin.users', ['users' => User::latest()->paginate(20)]);
    }

    public function update(Request $request, User $user)
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $request->validate(['role' => ['required', Rule::in(['applicant', 'mediator', 'admin'])]]);
        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => __('You cannot change your own administrator role.')]);
        }
        $user->update($data);

        return back()->with('status', __('User updated successfully.'));
    }
}
