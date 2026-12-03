<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\MediationCase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class CaseController
{
    public function create()
    {
        Gate::authorize('create', MediationCase::class);

        return view('cases.create', ['categories' => MediationCase::CATEGORIES]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', MediationCase::class);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:20000'],
            'category' => ['required', Rule::in(MediationCase::CATEGORIES)],
            'urgency' => ['required', Rule::in(['low', 'normal', 'high', 'urgent'])],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'documents' => ['nullable', 'array', 'max:10'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,txt,jpg,jpeg,png', 'max:10240'],
        ]);
        $paths = [];
        try {
            $case = DB::transaction(function () use ($request, $data, &$paths) {
                unset($data['documents']);
                $case = MediationCase::create([...$data, 'applicant_id' => $request->user()->id, 'status' => 'pending']);
                foreach ($request->file('documents', []) as $file) {
                    $paths[] = $path = $file->store('cases/'.$case->id, 'local');
                    $case->documents()->create(['name' => $file->getClientOriginalName(), 'path' => $path, 'size' => $file->getSize()]);
                }

                return $case;
            });
        } catch (Throwable $e) {
            Storage::disk('local')->delete($paths);
            throw $e;
        }

        return redirect()->route('cases.show', $case)->with('status', __('Case submitted successfully.'));
    }

    public function show(MediationCase $case)
    {
        Gate::authorize('view', $case);

        return view('cases.show', [
            'case' => $case->load(['applicant', 'mediator', 'documents']),
            'mediators' => auth()->user()->role === 'admin' ? User::where('role', 'mediator')->orderBy('name')->get() : collect(),
        ]);
    }

    public function update(Request $request, MediationCase $case)
    {
        Gate::authorize('update', $case);
        $rules = [
            'status' => ['required', Rule::in(MediationCase::STATUSES)],
            'scheduled_at' => ['nullable', 'date'],
        ];
        if ($request->user()->role === 'admin') {
            $rules['mediator_id'] = ['nullable', Rule::exists('users', 'id')->where('role', 'mediator')];
        }
        $data = $request->validate($rules);
        $mediatorId = array_key_exists('mediator_id', $data) ? $data['mediator_id'] : $case->mediator_id;
        if (in_array($data['status'], ['assigned', 'in_progress'], true) && ! $mediatorId) {
            return back()->withErrors(['mediator_id' => __('Please assign a mediator first.')])->withInput();
        }
        $case->update($data);

        return back()->with('status', __('Case updated successfully.'));
    }

    public function download(Document $document)
    {
        Gate::authorize('view', $document->mediationCase);

        return Storage::disk('local')->download($document->path, $document->name);
    }
}
