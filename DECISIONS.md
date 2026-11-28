# Architectural decisions

## Current implementation

- **Laravel 12, PHP 8.2+ constraint, Blade:** routes, validation, persistence and pages stay in one Laravel application. PHP 8.4 is the verified local runtime. There is no frontend package build; Tailwind CSS and fonts load from CDNs.
- **MySQL in development; relational persistence:** businesses, sources and ordered sections use separate Eloquent models and migrations. Website section copy is flexible JSON. The test suite uses per-process SQLite in memory so it cannot reset the developer's MySQL data.
- **Gemini Developer API over HTTPS:** the key is read from Laravel's `GEMINI_API_KEY` configuration and sent in the `x-goog-api-key` header. Google Search grounding is requested. The service accepts a section only when its section source matches a returned grounding URL or is marked as owner input; it stores the returned grounding URLs and any model-reported conflicts.
- **Conservative output:** the generation prompt explicitly forbids invented hours, prices, reviews and contact facts. Blade output uses escaped interpolation. URL fields are restricted to HTTP/HTTPS. A matched URL is provenance evidence, not proof that every claim is entailed by that page.
- **Owner review and publication gate:** a draft is previewable before publication. Conflicts returned by Gemini block publication until an owner confirms the profile. The model may fail to detect a conflict, so review remains necessary.
- **Private local upload storage:** PDF/image uploads are stored outside the public document root. PDF text is extracted with `smalot/pdfparser`; scanned PDFs and OCR are out of scope. Images are retained but not yet selectable as website media.
- **Stable public routes and demos:** slug uniqueness is enforced in application code and by a unique database index. Published pages are served at `/site/{slug}`. Two seed records demonstrate IKOI Tokyo and Kora Bengaluru as independently authored concept demos with public-source references.

## Trade-offs and limitations

- There is no login or authorization. Anyone with local dashboard access can manage the records; deployment requires authentication, policies and workspace isolation.
- The profile and generated copy do not have field-by-field citation objects. The section-level source check cannot establish claim-level entailment or guarantee that a source supports every displayed sentence.
- Conflict detection depends on model output. Confirmation currently clears the conflict list rather than retaining a resolution audit.
- The Gemini API/account must support the selected model and Google Search grounding. Availability and quota are external dependencies. Errors are translated to safe user-facing messages without exposing response bodies or credentials.
- The dashboard is responsive Blade/Tailwind markup but has not received manual cross-browser visual QA in this audit. CDN assets require network connectivity.
- `composer.json` has no license metadata, so Composer validation reports that advisory warning.

## Next improvements

1. Add user authentication, authorization policies, tenant isolation, throttling and audit history.
2. Store claim-level source associations, grounding support spans, conflict evidence and resolution notes.
3. Add image selection, responsive image derivatives, alt-text review and malware scanning.
4. Bundle frontend assets, add accessibility and browser/device coverage, and move from the development server to a hardened deployment.
5. Add retry/backoff with quota-aware handling and an integration test against an explicitly configured staging Gemini account.
