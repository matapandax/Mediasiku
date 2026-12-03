<?php

namespace App\Services;

use Illuminate\Support\Str;

class LegalKnowledge
{
    public const REVISION = '677c411d09027c2d8f98e4fdcc53dcb99ad40821';

    public const REPOSITORY = 'https://github.com/Bayhaqieee/NusantaraLaw-Corpus';

    public function __construct(private InterviewKnowledge $interviews) {}

    public function answer(string $question): array
    {
        $normal = $this->normalize($question);
        if (in_array($normal, ['halo', 'hai', 'hi', 'hello', 'selamat pagi', 'selamat siang', 'selamat sore', 'selamat malam'], true)) {
            return $this->result('greeting', __('Hello! Ask about a legal term or how to use Mediasiku.'));
        }

        $query = $this->tokens($question);
        if ($query === []) {
            return $this->result('fallback', __('Please mention a specific term, such as mediation, settlement deed, or breach of contract.'));
        }

        $ranked = [];
        foreach ($this->entries() as $entry) {
            $terms = $this->tokens($entry['search']);
            $matched = 0;
            foreach ($query as $word) {
                foreach ($terms as $term) {
                    if ($word === $term || (strlen($word) >= 6 && strlen($term) >= 6 && levenshtein($word, $term) <= 1)) {
                        $matched++;
                        break;
                    }
                }
            }
            $coverage = $matched / count($query);
            $specificity = $matched / max(1, count($terms));
            if ($coverage < 0.5 || (in_array($entry['type'], ['legal', 'interview'], true) && $specificity < 0.5)) {
                continue;
            }
            $entry['score'] = 0.7 * $coverage + 0.3 * $specificity;
            $ranked[] = $entry;
        }
        usort($ranked, fn ($a, $b) => $b['score'] <=> $a['score']);
        $best = $ranked[0] ?? null;
        if (! $best || $best['score'] < 0.5) {
            return $this->unanswered($query);
        }
        if (isset($ranked[1]) && $best['score'] - $ranked[1]['score'] < 0.06) {
            return $this->result('fallback', __('Several terms match. Choose the topic you mean.'), [
                'suggestions' => array_values(array_unique(array_column(array_slice($ranked, 0, 3), 'search'))),
            ]);
        }

        return $this->result($best['type'], $best['answer'], [
            'title' => $best['title'],
            'sources' => $best['sources'],
            'notice' => match ($best['type']) {
                'legal' => __('This is a glossary reference, not an assessment of your case. Check current regulations with a qualified professional.'),
                'interview' => __('This answer is an interview statement, not a statutory provision or an assessment of your case.'),
                default => null,
            },
        ]);
    }

    private function unanswered(array $query): array
    {
        $pendingSource = $this->interviews->relatedPendingSource($query);

        return $this->result('fallback', $pendingSource
            ? __('I do not have an answer to this question in the available references. The interview document covers this topic but only contains research questions, without the interviewee’s answers. You can submit your issue for mediation.')
            : __('I could not find a sufficiently relevant reference. Try a more specific legal term, or submit your issue for mediation.'), [
                'sources' => $pendingSource ? [$pendingSource] : [],
                'needs_mediation' => true,
            ]);
    }

    private function result(string $type, string $answer, array $extra = []): array
    {
        return array_replace([
            'type' => $type,
            'answer' => $answer,
            'title' => null,
            'sources' => [],
            'notice' => null,
            'needs_mediation' => false,
            'suggestions' => [__('What is mediation?'), __('What is a settlement deed?'), __('What is breach of contract?'), __('How do I submit a case?')],
        ], $extra);
    }

    private function entries(): array
    {
        $data = json_decode(file_get_contents(resource_path('knowledge/legal-glossary.json')), true, 512, JSON_THROW_ON_ERROR);
        $entries = [];
        foreach ($data as $index => $record) {
            // Preserve the upstream snapshot, but do not serve its known
            // questionable burden-of-proof article citation as a chat answer.
            if ($index === 0) {
                continue;
            }
            $title = preg_replace('/^(?:Jelaskan (?:definisi |makna |konsep |pengertian )?(?:dari )?(?:asas hukum |istilah hukum |istilah )?|Apa yang dimaksud dengan |Apa itu )/iu', '', $record['instruction']);
            $title = rtrim($title, '.? ');
            $line = 3 + 5 * $index;
            $entries[] = [
                'type' => 'legal',
                'title' => $title,
                'search' => $title,
                'answer' => $record['response'],
                'sources' => [
                    ['title' => 'NusantaraLaw-Corpus · '.$record['context'], 'url' => self::REPOSITORY.'/blob/'.self::REVISION.'/Glosarium-MA/GMA-all.json#L'.$line],
                    ['title' => __('Original glossary: Supreme Court registry'), 'url' => 'https://kepaniteraan.mahkamahagung.go.id/glosarium-hukum'],
                ],
            ];
        }
        foreach ([
            ['submit', 'How do I submit a case?', 'Register an account, open your dashboard, choose Submit your case, and complete the case form with supporting documents.', 'ajukan kasus mengajukan pendaftaran daftar register submit case'],
            ['documents', 'Who can view my documents?', 'Only you, the assigned mediator, and administrators can access your case documents.', 'akses dokumen berkas rahasia privasi documents privacy'],
            ['mediator', 'How is a mediator assigned?', 'An administrator reviews submitted cases and assigns a mediator. The assignment will appear in your case details.', 'penugasan mediator memilih ditugaskan assignment assign'],
            ['schedule', 'Where can I see my schedule?', 'Open your dashboard or case details to see the mediation schedule set by your mediator or administrator.', 'jadwal mediasi sesi kapan pertemuan schedule meeting'],
            ['login', 'Login', 'Use the email and password you registered with. New users can create an applicant account from the registration page.', 'login masuk akun password sandi lupa'],
            ['upload', 'Supporting documents', 'Upload up to 10 supporting files when submitting a case. Each file can be up to 10 MB: PDF, DOC, DOCX, TXT, JPG, or PNG.', 'unggah upload dokumen berkas lampiran ukuran format file'],
        ] as [$id, $title, $answer, $search]) {
            $entries[] = [
                'type' => 'platform', 'title' => __($title), 'answer' => __($answer), 'search' => $search,
                'sources' => [['title' => __('Mediasiku usage guide'), 'url' => route('help')]],
            ];
        }

        return array_merge($entries, $this->interviews->entries());
    }

    private function normalize(string $text): string
    {
        $text = strtolower(Str::ascii($text));
        $text = strtr($text, [
            'breach of contract' => 'wanprestasi', 'settlement deed' => 'akta perdamaian',
            'mediation' => 'mediasi', 'lawyer' => 'advokat', 'legal aid' => 'bantuan hukum',
            'mengajukan' => 'ajukan', 'mendaftar' => 'daftar', 'pendaftaran' => 'daftar',
            'mengunggah' => 'unggah', 'diupload' => 'upload',
        ]);

        return trim(preg_replace('/[^a-z0-9]+/', ' ', $text));
    }

    private function tokens(string $text): array
    {
        $stop = explode(' ', 'apa itu yang dan atau di ke dari dengan untuk dalam pada saya aku kami anda kamu bagaimana cara tolong jelaskan penjelasan definisi pengertian makna istilah hukum asas konsep dimaksud tentang apakah bisa boleh dong ya the a an is what how do i to of my can use me please tell');

        return array_values(array_unique(array_filter(explode(' ', $this->normalize($text)), fn ($word) => strlen($word) > 1 && ! in_array($word, $stop, true))));
    }
}
