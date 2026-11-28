# Five-minute SiteForge AI demonstration

## Before presenting

- Run the app with PHP 8.4 and MySQL; open `http://127.0.0.1:8000`.
- Confirm the two concept demos exist and load at `/site/ikoi-tokyo-demo` and `/site/kora-bengaluru-demo`.
- Confirm the Gemini model in `.env` is available to the account and Google Search grounding quota is enabled. The audit's configured `gemini-2.5-flash` request returned HTTP 404 and a second real grounded request returned HTTP 429; do not promise live generation until a fresh live call succeeds.
- Keep `.env` and API keys off-screen. Explain the two examples are independent concept demos referencing public business websites, not official or affiliated websites.

## Run of show (5 minutes)

**0:00–0:30 — Dashboard**
Show the business dashboard and explain that each project has editable profile information, sources, website sections and a publication URL.

**0:30–1:20 — IKOI Tokyo concept demo**
Open the IKOI project in the editor. Point out owner/profile fields, source records, section-level source notes, preview and the conflict confirmation gate. Open its preview and public page. State clearly that this is an independent concept showcase, not IKOI's official site.

**1:20–2:10 — Kora Bengaluru concept demo**
Open the Kora project and public page. Compare its different content and source links. Note that the example does not invent phone numbers, reviews, prices or operating hours. It is also an independent concept demo, not Kora's official website.

**2:10–3:15 — Create and source a business**
Open Create Website. Enter only verified facts for a demo profile (or use a consented test business), then attach a selectable-text PDF and image. Explain that the app stores source metadata and extracted PDF text privately; scanned PDFs do not receive OCR.

**3:15–4:10 — Draft, review and edit**
If a fresh real Gemini grounded request has been verified, run generation once and inspect the returned source records and section source. Edit one section, save it, and show escaped rendering in Preview. If Gemini is unavailable, state that directly and use the seeded source-backed demo sections to demonstrate editing—do not represent them as AI-generated during this run.

**4:10–5:00 — Conflicts and publishing**
Show a flagged conflict if one is present; explain publishing is blocked until the owner confirms their profile. Preview before publishing, then show the unique `/site/{slug}` URL. Close with current limitations: local single-owner access, manual social links, no OCR, and the need for authentication before public deployment.
