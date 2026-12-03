<?php

namespace Tests\Feature;

use App\Services\InterviewKnowledge;
use App\Services\LegalKnowledge;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KnowledgeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
    }

    public function test_reference_search_returns_the_pinned_mediasi_source_without_network(): void
    {
        $result = app(LegalKnowledge::class)->answer('Apa itu mediasi?');
        $this->assertSame('legal', $result['type']);
        $this->assertFalse($result['needs_mediation']);
        $this->assertSame('Mediasi adalah cara penyelesaian sengketa melalui proses perundingan untuk memperoleh kesepakatan Para Pihak dengan dibantu oleh Mediator.', $result['answer']);
        $this->assertSame('https://github.com/Bayhaqieee/NusantaraLaw-Corpus/blob/677c411d09027c2d8f98e4fdcc53dcb99ad40821/Glosarium-MA/GMA-all.json#L458', $result['sources'][0]['url']);
        Http::assertNothingSent();
    }

    public function test_synonyms_and_light_typos_find_the_original_reference(): void
    {
        foreach (['apa itu wanprestasi', 'jelaskan wanprestasii', 'what is breach of contract?'] as $question) {
            $result = app(LegalKnowledge::class)->answer($question);
            $this->assertSame('legal', $result['type']);
            $this->assertSame('Wanprestasi', $result['title']);
        }
        $this->assertSame('Akta Perdamaian', app(LegalKnowledge::class)->answer('Apa itu akta perdamaian?')['title']);
    }

    public function test_usage_answers_are_separate_from_legal_references(): void
    {
        foreach (['bagaimana cara mengajukan kasus?', 'bagaimana upload dokumen', 'jadwal mediasi saya'] as $question) {
            $result = app(LegalKnowledge::class)->answer($question);
            $this->assertSame('platform', $result['type']);
            $this->assertSame(route('help'), $result['sources'][0]['url']);
        }
        Http::assertNothingSent();
    }

    public function test_unanswered_questions_offer_mediation_but_ambiguous_terms_require_clarification(): void
    {
        foreach (['berapa harga tiket pesawat', 'siapa yang akan menang dalam perkara saya', 'syarat sah perjanjian'] as $question) {
            $result = app(LegalKnowledge::class)->answer($question);
            $this->assertSame('fallback', $result['type']);
            $this->assertTrue($result['needs_mediation']);
        }
        foreach (['akta', 'hukum'] as $question) {
            $result = app(LegalKnowledge::class)->answer($question);
            $this->assertSame('fallback', $result['type']);
            $this->assertFalse($result['needs_mediation']);
        }
    }

    public function test_questionnaire_is_imported_without_fabricating_answers(): void
    {
        $interviews = app(InterviewKnowledge::class);
        $document = $interviews->document();
        $this->assertCount(9, $document['sections']);
        $questions = collect($document['sections'])->pluck('questions')->flatten(1);
        $this->assertCount(30, $questions);
        $this->assertTrue($questions->every(fn ($question) => $question['answer'] === null && $question['reviewed'] === false));
        $this->assertSame([], $interviews->entries());
        $result = app(LegalKnowledge::class)->answer('Bagaimana pembagian harta pusako tinggi?');
        $this->assertTrue($result['needs_mediation']);
        $this->assertSame(route('knowledge.sources').'#interview-section-d', $result['sources'][0]['url']);
    }

    public function test_only_reviewed_interview_answers_can_answer_a_question(): void
    {
        $document = app(InterviewKnowledge::class)->document();
        $document['sections'][0]['questions'][0]['question'] = 'Apa peran Niniak Mamak?';
        $document['sections'][0]['questions'][0]['answer'] = 'Jawaban uji dari narasumber.';
        $document['sections'][0]['questions'][0]['reviewed'] = true;
        $this->partialMock(InterviewKnowledge::class)->shouldReceive('document')->andReturn($document);
        $result = app(LegalKnowledge::class)->answer('Apa peran Niniak Mamak?');
        $this->assertSame('interview', $result['type']);
        $this->assertSame('Jawaban uji dari narasumber.', $result['answer']);
        $this->assertSame(route('knowledge.sources').'#interview-q-01', $result['sources'][0]['url']);
        $this->assertFalse($result['needs_mediation']);
    }

    public function test_references_and_assistant_remain_available(): void
    {
        $this->get('/')->assertOk()->assertSee('data-assistant', false)->assertSee('legal-assistant.js');
        $this->postJson('/legal-assistant', ['message' => 'Apa itu mediasi?'])->assertOk()->assertJsonPath('type', 'legal');
        $this->get('/references')->assertOk()->assertSee('204')->assertSee('ODbL')->assertSee('daftar pertanyaan penelitian mediasi.docx')->assertSee('Jawaban narasumber belum tersedia');
        $this->get('/references/dataset')->assertDownload('mediasiku-legal-glossary.json');
        $this->get('/legal-assistant/sources')->assertRedirect('/references');
        $this->assertSame('3a5c867f51c63676ebe4db752ce3072ace44e9450763aaeccd6725ef54ac5756', hash_file('sha256', resource_path('knowledge/legal-glossary.json')));
    }
}
