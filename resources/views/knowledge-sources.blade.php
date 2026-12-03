@extends('layouts.app')
@section('title', __('Reference library'))
@section('content')
<article class="container narrow section"><a href="{{ route('help') }}">← {{ __('Help & FAQ') }}</a><div class="card space-top prose">
    <h1>{{ __('Reference library') }}</h1>
    <p>{{ __('The assistant searches a local reference library. It does not use a generative AI model or send your questions to GitHub.') }}</p>
    <section id="interview-source" class="interview-source">
        <h2>{{ __('Interview questionnaire') }}</h2>
        <p><strong>{{ $interview['source']['title'] }}</strong></p>
        <p>{{ __('This document contains research questions, not a completed interview. Questions without a reviewed answer are excluded from answer search.') }}</p>
        <p>{{ __('Reviewed answers') }}: {{ $interviewAnswers }} / {{ collect($interview['sections'])->sum(fn ($section) => count($section['questions'])) }} · {{ __('Imported on') }}: {{ $interview['source']['imported_on'] }}</p>
        <p>{{ __('If no suitable answer is found, the assistant offers the mediation submission form. It does not automatically create a case.') }}</p>
        @foreach($interview['sections'] as $section)
        <details id="interview-section-{{ $section['id'] }}" class="faq card">
            <summary>{{ $section['title'] }}</summary>
            <ol class="interview-questions">
                @foreach($section['questions'] as $question)
                <li id="interview-{{ $question['id'] }}"><strong>{{ $question['question'] }}</strong>
                    @if($question['reviewed'] === true && is_string($question['answer']) && trim($question['answer']) !== '')
                        <p class="preserve-lines">{{ $question['answer'] }}</p>
                    @else <small>{{ __('Answers not yet available') }}</small> @endif
                </li>
                @endforeach
            </ol>
        </details>
        @endforeach
    </section>
    <h2>NusantaraLaw-Corpus · Glosarium-MA</h2>
    <p>{{ $count }} {{ __('glossary entries, imported on 12 November 2026. The snapshot is not updated automatically and may contain errors or references to older regulations.') }}</p>
    <dl><dt>{{ __('Repository') }}</dt><dd><a href="{{ $repository }}" target="_blank" rel="noopener noreferrer">Bayhaqieee/NusantaraLaw-Corpus</a></dd><dt>{{ __('Revision') }}</dt><dd><a href="{{ $repository }}/tree/{{ $revision }}" target="_blank" rel="noopener noreferrer">{{ $revision }}</a></dd><dt>{{ __('License') }}</dt><dd><a href="{{ $repository }}/blob/{{ $revision }}/LICENSE_DATA.txt" target="_blank" rel="noopener noreferrer">Open Database License (ODbL) 1.0</a></dd></dl>
    <p class="space-top">{{ __('Dataset attribution: Bayhaqieee, NusantaraLaw-Corpus. The repository identifies the Supreme Court registry glossary as its original source. Mediasiku redistributes the dataset unchanged under its upstream database license.') }}</p>
    <div class="actions"><a class="button" href="{{ route('knowledge.dataset') }}">{{ __('Download reference dataset') }}</a><a href="https://kepaniteraan.mahkamahagung.go.id/glosarium-hukum" target="_blank" rel="noopener noreferrer">{{ __('Original glossary: Supreme Court registry') }} ↗</a></div>
    <p class="space-top">{{ __('Mediasiku usage answers are maintained separately from the legal glossary. Case documents and private account information are not searched by this assistant.') }}</p>
</div></article>
@endsection
