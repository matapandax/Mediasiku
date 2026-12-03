<?php

namespace App\Services;

use Illuminate\Support\Str;

class InterviewKnowledge
{
    public function document(): array
    {
        return json_decode(file_get_contents(resource_path('knowledge/interview-mediasi-adat.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public function entries(): array
    {
        $document = $this->document();
        $entries = [];
        foreach ($document['sections'] as $section) {
            foreach ($section['questions'] as $question) {
                // A research question alone is never evidence of an answer.
                if ($question['reviewed'] !== true || ! is_string($question['answer']) || trim($question['answer']) === '') {
                    continue;
                }
                $entries[] = [
                    'type' => 'interview',
                    'title' => $question['question'],
                    'search' => $question['question'],
                    'answer' => $question['answer'],
                    'sources' => [[
                        'title' => __('Interview source').' · '.$document['source']['title'].' · '.__('Paragraph').' '.$question['paragraph'],
                        'url' => route('knowledge.sources').'#interview-'.$question['id'],
                    ]],
                ];
            }
        }

        return $entries;
    }

    public function relatedPendingSource(array $query): ?array
    {
        $document = $this->document();
        $best = null;
        $bestScore = 0;
        foreach ($document['sections'] as $section) {
            $keywords = array_map(fn ($word) => strtolower(Str::ascii($word)), $section['keywords']);
            $matches = array_intersect($query, $keywords);
            $score = count($matches);
            if ($score === 0 || $score <= $bestScore) {
                continue;
            }
            $pending = array_filter($section['questions'], fn ($item) => $item['reviewed'] !== true || ! is_string($item['answer']) || trim($item['answer']) === '');
            if ($pending === []) {
                continue;
            }
            $bestScore = $score;
            $best = [
                'title' => __('Interview questionnaire').' · '.$section['title'].' · '.__('Answers not yet available'),
                'url' => route('knowledge.sources').'#interview-section-'.$section['id'],
            ];
        }

        return $best;
    }
}
