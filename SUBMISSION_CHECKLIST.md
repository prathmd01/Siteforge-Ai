# Submission checklist

## Verified in this audit

- [x] PHP 8.4.28 starts Laravel 12 and the registered routes resolve.
- [x] Composer platform requirements pass for PHP 8.4.
- [x] MySQL service responds; all three project migrations report `Ran`.
- [x] Laravel storage and cache directories are writable.
- [x] Local server responds on `http://127.0.0.1:8000`; dashboard, create form, and both seeded public demo pages returned HTTP 200.
- [x] Four isolated feature tests pass: PDF upload/text extraction, input validation, grounded-response parsing/source persistence/section edit and escaped preview, conflict gating and publish visibility.
- [x] Real Gemini request attempted with the configured model and real key (key never displayed): `gemini-2.5-flash` returned HTTP 404.
- [x] One real Google Search grounded request attempted using `gemini-3.5-flash` with the same configured key; Gemini returned HTTP 429 for quota/access. No generated result was persisted.
- [x] PHP 8.4 TLS validation was repaired by configuring a trusted CA bundle; an HTTPS request to the Gemini API host passed certificate verification.
- [x] No database reset was performed. Existing MySQL demo records were added only after confirming the businesses table was empty.
- [x] `.env` and the PHP 8.6 installation were not read or modified during this audit. Environment variable values were not included in logs or output.

## Remaining before submission

- [ ] In Google AI Studio, confirm an enabled Gemini model and Google Search grounding quota/billing for the project. Privately set `GEMINI_MODEL` in `.env` to that supported model; retain the key privately. Then perform one live generation and verify source links and claims in the UI.
- [ ] Complete the manual 5-minute demo in `DEMO_SCRIPT.md` and verify the business descriptions and public source pages before presenting them as real-business concept demos.
- [ ] Open dashboard, create/edit form, preview and both public sites in Edge at desktop and narrow mobile widths. Check forms, source links, conflict banner, layout and focus/keyboard flow.
- [ ] If the assignment expects a production-ready/public service, add authentication, access policies, upload scanning and hosting hardening first; this repository is a local single-owner MVP.
- [ ] Confirm GitHub shows the initial commit after a push. A successful local commit alone is not a remote submission.

## Not verified / known limits

- Browser visual automation was intentionally not retried; no manual browser visual check was performed in this audit.
- Live Gemini grounded website generation did not succeed, despite two real attempts. The alternate-model attempt reached the API but was quota/access-limited. Do not claim live AI generation passed.
- No automated test calls Google's API; the passing generation feature test uses a labeled fake HTTP response and is not evidence of live service availability.
- Claim-to-source entailment and model conflict completeness are not automated.
