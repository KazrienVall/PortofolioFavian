<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    private string $tempInquiryFile;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempInquiryFile = sys_get_temp_dir().'/lokakala_test_inquiries_'.uniqid('', true).'.json';
        config(['portfolio.inquiry_storage_path' => $this->tempInquiryFile]);
        Cache::flush();
    }

    protected function tearDown(): void
    {
        if (is_file($this->tempInquiryFile)) {
            @unlink($this->tempInquiryFile);
        }

        parent::tearDown();
    }

    public function test_homepage_renders_lokakala_portfolio_with_verified_identity(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Muhammad Favian Gunawan');
        $response->assertSee('LokaKala Network');
        $response->assertSee('lokakalanetwork.my.id');
        $response->assertSee('codevall@lokakalanetwork.my.id');
        $response->assertSee('LokaKala Web Store &amp; QRIS Auto-Fulfillment', false);
        $response->assertSee('LokakalaProxyBridge (Velocity &amp; Paper)', false);
    }

    public function test_homepage_category_filter_filters_projects_and_handles_invalid_category(): void
    {
        $filtered = $this->get('/?kategori=web-payment');
        $filtered->assertStatus(200);
        $filtered->assertSee('LokaKala Web Store &amp; QRIS Auto-Fulfillment', false);
        $filtered->assertDontSee('LokakalaNightVision Crossplay');

        $fallback = $this->get('/?kategori=tidak-ada');
        $fallback->assertStatus(200);
        $fallback->assertSee('LokaKala Network (Multi-Mode Server)');
        $fallback->assertSee('LokakalaNightVision Crossplay');
    }

    public function test_project_detail_pages_work_for_all_configured_slugs_and_404_for_unknown(): void
    {
        foreach (config('portfolio.projects') as $project) {
            $response = $this->get('/proyek/'.$project['slug']);
            $response->assertStatus(200);
            $response->assertSee($project['title']);
        }

        $this->get('/proyek/proyek-tidak-ditemukan')->assertStatus(404);
    }

    public function test_server_status_endpoint_returns_online_payload_from_store_api(): void
    {
        Http::fake([
            'https://lokakalanetwork.my.id/api/server-status' => Http::response([
                'online' => true,
                'ip' => 'lokakalanetwork.my.id',
                'players' => [
                    'online' => 3,
                    'max' => 20,
                    'list' => ['Codevall', 'PlayerSatu', '.BedrockUser'],
                ],
                'motd' => 'Lokakala Network - Survival & Semi-Vanilla 1.21',
            ], 200),
        ]);

        $response = $this->getJson('/api/server-status?refresh=1');

        $response->assertStatus(200)
            ->assertJson([
                'online' => true,
                'reachable' => true,
                'ip' => 'lokakalanetwork.my.id',
                'players' => [
                    'online' => 3,
                    'max' => 20,
                    'list' => ['Codevall', 'PlayerSatu', '.BedrockUser'],
                ],
                'source' => 'lokakala-store-api',
            ]);
    }

    public function test_server_status_endpoint_returns_honest_unavailable_fallback_when_unreachable(): void
    {
        Http::fake([
            '*' => Http::response([], 503),
        ]);

        $response = $this->getJson('/api/server-status?refresh=1');

        $response->assertStatus(200)
            ->assertJson([
                'online' => false,
                'reachable' => false,
                'ip' => 'lokakalanetwork.my.id',
                'source' => 'unavailable',
            ]);
    }

    public function test_contact_form_validates_input_and_persists_json_submission(): void
    {
        $invalid = $this->postJson('/kontak', [
            'name' => '',
            'email' => 'bukan-email',
            'minecraft_ign' => 'invalid user!',
            'subject' => 'Hi',
            'message' => 'Pendek',
        ]);

        $invalid->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'minecraft_ign', 'subject', 'message']);

        $valid = $this->postJson('/kontak', [
            'name' => 'Raka Pratama',
            'email' => 'raka@contoh.id',
            'minecraft_ign' => '.RakaBedrock',
            'subject' => 'Kolaborasi Event Survival',
            'message' => 'Halo admin LokaKala, saya ingin berdiskusi tentang kolaborasi event akhir pekan.',
        ]);

        $valid->assertStatus(201)
            ->assertJson(['ok' => true])
            ->assertJsonStructure(['ok', 'message', 'reference_code']);

        $this->assertFileExists($this->tempInquiryFile);
        $stored = json_decode((string) file_get_contents($this->tempInquiryFile), true);
        $this->assertCount(1, $stored);
        $this->assertSame('Raka Pratama', $stored[0]['name']);
        $this->assertSame('.RakaBedrock', $stored[0]['minecraft_ign']);
    }

    public function test_contact_form_standard_post_redirects_with_flash_confirmation(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Dian',
            'email' => 'dian@contoh.id',
            'minecraft_ign' => 'DianJava',
            'subject' => 'Pertanyaan Teknis Plugin',
            'message' => 'Apakah LokakalaProxyBridge berjalan di Paper 1.21 dan Velocity?',
        ]);

        $response->assertRedirect(route('portfolio.home').'#kontak');
        $response->assertSessionHas('inquiry_success');
    }
}
