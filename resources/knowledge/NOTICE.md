# Legal glossary attribution

Source: Bayhaqieee, **NusantaraLaw-Corpus**, `Glosarium-MA/GMA-all.json`.

- Repository: https://github.com/Bayhaqieee/NusantaraLaw-Corpus
- Pinned revision: `677c411d09027c2d8f98e4fdcc53dcb99ad40821`
- Upstream file: https://github.com/Bayhaqieee/NusantaraLaw-Corpus/blob/677c411d09027c2d8f98e4fdcc53dcb99ad40821/Glosarium-MA/GMA-all.json
- Import date: 2026-11-12 (Asia/Jakarta)
- Records: 204
- SHA-256: `3a5c867f51c63676ebe4db752ce3072ace44e9450763aaeccd6725ef54ac5756`
- Database license supplied by upstream: Open Database License (ODbL) 1.0. The upstream license file is preserved as `LICENSE_DATA.txt` (its contents are HTML in the upstream repository).
- Upstream origin statement: https://kepaniteraan.mahkamahagung.go.id/glosarium-hukum, retained in `UPSTREAM_README.md`.

`legal-glossary.json` is an unmodified copy, not a new authoritative legal publication. Users can download the complete snapshot at `/references/dataset`. Attribution, source links, license link, revision, and coverage notes are displayed at `/references` and linked from each legal result.

The case reference search returns source extracts, without generating or rewriting legal answers. This snapshot can contain errors and historical legal references. No claim is made that all entries have been legally reviewed or reflect current law. The upstream first record cites Pasal 1863 KUHPerdata for a burden-of-proof statement; that record remains in the unmodified archival snapshot but is excluded from reference search pending verification. Verify original instruments before applying a reference to a case.

The platform usage FAQ is original Mediasiku documentation maintained separately in `app/Services/LegalKnowledge.php`; it is not represented as GitHub legal material. Search code and interface are original project code, not copied from upstream.

To update: inspect the upstream revision and license, validate the JSON structure, replace the unmodified snapshot, update the pinned revision in `LegalKnowledge`, and update the checksum, import date, record count, and source-page translations. Run the knowledge and case-intake tests and review sample results before release. No remote updates are executed during case-reference requests.

## User-provided interview questionnaire

`interview-mediasi-adat.json` is separate from the ODbL glossary. It contains 30 research questions in nine sections extracted from the user-provided `daftar pertanyaan penelitian mediasi.docx` on 2026-11-14. Original paragraph numbers and the original file's SHA-256 are retained in the JSON for provenance. No original DOCX download is published.

The supplied document contains no interviewee answers, interviewee identity, or interview date; those values remain null. All questions start with `answer: null` and `reviewed: false`. They are shown as an unanswered interview guide, not as legal facts or interview findings. Only a non-empty answer with `reviewed: true` is searchable as an interview answer. Add actual authorized interview answers and review them before enabling those records. Do not fill answers by guessing from the question wording. Review whether answer text is suitable for the public reference page before publishing it.

The case-intake flow first searches the available answered references. If nothing sufficiently relevant is found, it reveals the mediation form in the authenticated case-submission flow. Related unanswered questionnaire sections are cited as coverage information only. No case is created until the applicant submits the final form. Ambiguous terms still prompt clarification before escalation.
