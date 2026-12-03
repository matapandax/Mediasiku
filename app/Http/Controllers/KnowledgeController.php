<?php

namespace App\Http\Controllers;

use App\Services\InterviewKnowledge;
use App\Services\LegalKnowledge;
use Illuminate\Http\Request;

class KnowledgeController
{
    public function answer(Request $request, LegalKnowledge $knowledge)
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:2000']]);
        $result = $knowledge->answer($data['message']);

        return response()->json([...$result, 'mediation_url' => $result['needs_mediation'] ? route('cases.create') : null]);
    }

    public function sources(InterviewKnowledge $interviews)
    {
        return view('knowledge-sources', [
            'repository' => LegalKnowledge::REPOSITORY,
            'revision' => LegalKnowledge::REVISION,
            'count' => count(json_decode(file_get_contents(resource_path('knowledge/legal-glossary.json')), true, 512, JSON_THROW_ON_ERROR)),
            'interview' => $interviews->document(),
            'interviewAnswers' => count($interviews->entries()),
        ]);
    }

    public function dataset()
    {
        return response()->download(resource_path('knowledge/legal-glossary.json'), 'mediasiku-legal-glossary.json', ['Content-Type' => 'application/json']);
    }
}
