# LIVE_GEMINI_CHECKLIST.md

Statuses reflect the checks performed on 2026-11-28. `PASS` may identify an isolated feature test; notes distinguish it from live Gemini or MySQL verification.

## A. Configuration

- [PASS] API key configured — `GEMINI_API_KEY` variable exists and the Laravel runtime reports a non-empty configured key; the value was never displayed.
- [PASS] Model configured — `.env` supplies `GEMINI_MODEL=gemini-2.5-flash` (value is a model identifier, not a secret).
- [PASS] API endpoint verified — application uses the documented v1beta `models/{model}:generateContent` HTTPS route and the `x-goog-api-key` header.
- [NOT VERIFIED] Grounding support verified — Gemini 2.5 docs list Google Search grounding, but the configured account's actual grounding entitlement was not confirmed. The actual grounded request returned HTTP 404. Gemini 3.8 Flash is listed for this key and supports `generateContent`; grounding is documented on paid tier, but this account's eligibility is unknown.

## B. Live API

- [PASS] API connectivity — PHP TLS validation succeeds; the API model metadata endpoint responds.
- [FAIL] Model availability — `gemini-2.5-flash` metadata lookup returned HTTP 200 with `generateContent`, but the real generation route returned HTTP 404. Generation access is unavailable for the current configuration/account.
- [FAIL] Google Search grounding — real app call included `google_search`, but did not succeed; no live grounding result was received. A prior real `gemini-3.5-flash` grounded call returned HTTP 429.
- [FAIL] Successful response — no successful live grounded response.
- [NOT VERIFIED] Response parsing — a feature test parsed a structured fake response; the live API returned no response to parse.
- [NOT VERIFIED] Source extraction — seeded demo source references display, but no live Gemini grounding chunks were returned.

## C. Application

- [PASS] Business creation — route and upload/PDF extraction passed an isolated feature test using in-memory SQLite; no new MySQL business was created in this live check.
- [FAIL] Live generation — actual IKOI edit/generate route returned HTTP 200 after redirect with a Gemini HTTP 404 error; no generation succeeded.
- [NOT VERIFIED] Generated sections saved — IKOI retained its existing two sections and one existing source; no live output was saved.
- [PASS] Source references displayed — existing IKOI owner/demo source references appear in the editor and preview. No new Gemini citations were available.
- [PASS] Section editing — a feature test saved an edited section and confirmed escaped output.
- [NOT VERIFIED] Section regeneration — not retried after the live generation failure, to avoid repeated API calls.
- [PASS] Conflict handling — isolated feature test confirmed unresolved conflicts block publishing until confirmed. The existing IKOI record has no live conflict to review.
- [PASS] Preview — existing IKOI preview returned HTTP 200.
- [PASS] Publishing — the actual publish POST on the already-published IKOI record returned HTTP 200 with the success message, and its public URL returned HTTP 200. Existing sections and sources were retained; `published_at` was refreshed.

## D. Final demo readiness

- [FAIL] Real business example works — the IKOI public concept page opens, but live grounded generation for it failed.
- [NOT VERIFIED] No fabricated business facts — no newly generated copy was produced to fact-check; existing concept-demo copy has source notes but should be manually reviewed.
- [PASS] No API secrets exposed — no key or database password was printed, logged, committed, or included in docs.
- [PASS] Published page opens — both `/site/ikoi-tokyo-demo` and `/site/kora-bengaluru-demo` returned HTTP 200.
- [FAIL] No critical application errors — core routes render, but the requested live Gemini workflow fails for the current model/account setup.

## Diagnostic facts and limits

- The application sent the real request through `GeminiWebsiteBuilder` via the running Laravel HTTP route; it was not a mock. The route returned HTTP 404.
- Model metadata for `gemini-2.5-flash` returned HTTP 200 and listed `generateContent`. This does not establish generation access.
- Model metadata for `gemini-3.8-flash` returned HTTP 200 and listed `generateContent`. Google's pricing docs show Search grounding for this model is available on the paid tier; the account's tier/quota was not verified. No model is claimed as live-grounding-verified for this account.
- The 2.5 model endpoint, `google_search` payload, API key header, and response/source parsing are structurally consistent with the Gemini Developer API. The upstream 404 body was intentionally not logged or retained, so its exact vendor message is unavailable.
- No database reset occurred. The live generation failure did not replace IKOI sections or add AI/web source rows.
- Browser visual QA was not performed. The existing local server on port 8000 remains available.

## Required before recording a final demo

1. In Google AI Studio, confirm an available model, paid/free-tier grounding eligibility, and remaining quota.
2. Privately set `GEMINI_MODEL` in `.env` to a model verified for this account. Keep the key private.
3. Run `& 'C:\php84\php.exe' artisan config:clear`, then trigger one generation for IKOI from the editor.
4. Confirm generated sections and Google Search source references are saved, inspect every factual claim, then edit, preview and publish.
5. Manually inspect dashboard/editor/preview/public pages in Edge at desktop and mobile widths.
