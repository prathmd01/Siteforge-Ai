<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Services\GeminiWebsiteBuilder;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class WebsiteWorkflowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $repository = $this->app->make('migration.repository');
        if (!$repository->repositoryExists()) $repository->createRepository();
        $this->app->make(Migrator::class)->run([database_path('migrations')]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(storage_path('framework/testing/disks/local'));
        parent::tearDown();
    }

    public function test_profile_creation_stores_upload_and_extracts_pdf_text(): void
    {
        Storage::fake('local');

        $response = $this->post('/businesses', [
            'name' => 'Acme Studio',
            'city' => 'Bengaluru',
            'description' => 'Owner supplied profile text.',
            'files' => [UploadedFile::fake()->createWithContent('facts.pdf', $this->simplePdf('Verified PDF source text.'))],
        ]);

        $business = Business::where('slug', 'acme-studio')->firstOrFail();
        $source = $business->sources()->where('kind', 'pdf')->firstOrFail();

        $response->assertRedirect(route('business.edit', $business));
        Storage::disk('local')->assertExists($source->file_path);
        $this->assertStringContainsString('Verified PDF source text.', $source->extracted_text);
        $this->assertDatabaseHas('sources', ['business_id' => $business->id, 'kind' => 'owner']);
    }

    public function test_validation_rejects_invalid_urls_and_too_many_files(): void
    {
        $this->from('/businesses/create')->post('/businesses', [
            'name' => 'Invalid Studio',
            'website_url' => 'javascript:alert(1)',
            'files' => array_fill(0, 9, UploadedFile::fake()->image('photo.jpg')),
        ])->assertSessionHasErrors(['website_url', 'files']);

        $this->assertDatabaseCount('businesses', 0);
    }

    public function test_grounded_response_is_persisted_and_section_edits_render_escaped(): void
    {
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => 'test-model']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => ['parts' => [['text' => json_encode([
                    'sections' => [[
                        'type' => 'hero', 'title' => 'Welcome',
                        'content' => ['headline' => 'A sourced headline', 'body' => 'Grounded body.', 'source' => 'https://example.org/about'],
                    ]],
                    'conflicts' => [],
                ])]]],
                'groundingMetadata' => ['groundingChunks' => [['web' => ['uri' => 'https://example.org/about', 'title' => 'Example source']]]],
            ]],
        ])]);

        $business = Business::create(['name' => 'Example Co', 'slug' => 'example-co', 'description' => 'Owner-provided fact.']);
        $this->post(route('business.generate', $business))->assertSessionHasNoErrors();

        $business->refresh();
        $section = $business->sections()->firstOrFail();
        $this->assertSame('https://example.org/about', $section->content['source']);
        $this->assertDatabaseHas('sources', ['business_id' => $business->id, 'kind' => 'web', 'url' => 'https://example.org/about']);

        $this->put(route('sections.update', [$business, $section]), [
            'title' => 'Edited', 'headline' => '<script>alert(1)</script>', 'body' => 'Edited body',
            'source' => 'Owner-provided information', 'visible' => '1',
        ])->assertSessionHasNoErrors();

        $this->get(route('business.preview', $business))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_conflicts_block_publishing_until_confirmed_and_public_site_requires_published_status(): void
    {
        $business = Business::create([
            'name' => 'Draft Studio', 'slug' => 'draft-studio',
            'unresolved_conflicts' => [['field' => 'city', 'provided' => 'A', 'researched' => 'B', 'source' => 'https://example.org']],
        ]);

        $this->get('/site/draft-studio')->assertNotFound();
        $this->post(route('business.publish', $business))->assertSessionHasErrors('conflicts');
        $this->post(route('business.confirm-conflicts', $business))->assertSessionHasNoErrors();
        $this->post(route('business.publish', $business))->assertSessionHasNoErrors();
        $this->get('/site/draft-studio')->assertOk()->assertSee('Draft Studio');
    }

    public function test_gemini_404_is_reported_as_model_or_generation_access_failure_without_response_body(): void
    {
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => 'restricted-model']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'error' => ['code' => 404, 'message' => 'restricted model detail must not be echoed'],
        ], 404)]);
        $business = Business::create(['name' => 'Example Co', 'slug' => 'example-co']);

        try {
            app(GeminiWebsiteBuilder::class)->researchAndGenerate($business);
            $this->fail('Expected the Gemini model-access error.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('unavailable to this account (HTTP 404)', $exception->getMessage());
            $this->assertStringNotContainsString('restricted model detail', $exception->getMessage());
            $this->assertStringNotContainsString('test-key', $exception->getMessage());
        }
    }

    public function test_generation_requires_an_explicit_model_in_configuration(): void
    {
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => null]);
        $business = Business::create(['name' => 'Example Co', 'slug' => 'example-co']);

        try {
            app(GeminiWebsiteBuilder::class)->researchAndGenerate($business);
            $this->fail('Expected explicit model configuration to be required.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Set GEMINI_MODEL in .env', $exception->getMessage());
        }
    }

    private function simplePdf(string $text): string
    {
        $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $stream = "BT /F1 12 Tf 72 720 Td ({$escaped}) Tj ET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            "<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream",
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $i => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$object}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref' ."\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) $pdf .= sprintf("%010d 00000 n \n", $offset);
        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }
}
