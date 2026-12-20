<?php

namespace Tests\Feature;

use App\Content\Kerjasama;
use App\Models\HelpdeskLaporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class KerjasamaPortalTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'PIC Pengujian', 'organisasi' => 'Organisasi Uji',
            'email' => 'mitra@example.com', 'telepon' => '+62 812 3456 7890',
            'kategori' => 'Riset Terapan & Joint Research',
            'pesan' => 'Diskusi awal mengenai pengujian model.', 'persetujuan' => '1',
        ], $overrides);
    }

    public function test_submission_records_the_partner_and_consent_and_is_visible_to_admin(): void
    {
        Mail::fake();
        $this->post(route('kemitraan.store'), $this->payload())
            ->assertRedirect(route('home').'#helpdesk')->assertSessionHas('helpdesk_kode');
        $ticket = HelpdeskLaporan::query()->sole();
        $this->assertSame('Organisasi Uji', $ticket->organisasi);
        $this->assertSame('+62 812 3456 7890', $ticket->telepon);
        $this->assertNotNull($ticket->persetujuan_pada);
        $this->assertSame(HelpdeskLaporan::BARU, $ticket->status);
        Mail::assertSent(\App\Mail\HelpdeskLaporanDiterima::class);
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/helpdesk-laporan/'.$ticket->id.'/edit')
            ->assertOk()->assertSee('Organisasi Uji')->assertSee('Nomor narahubung');
    }

    public function test_server_rejects_missing_consent_and_partner_fields_and_old_service_categories(): void
    {
        Mail::fake();
        $this->from('/alur/pengajuan')->post(route('kemitraan.store'), $this->payload([
            'organisasi' => '', 'telepon' => 'bukan nomor', 'persetujuan' => '0',
            'kategori' => 'Layanan SDM & Kepegawaian',
        ]))->assertSessionHasErrors(['organisasi', 'telepon', 'persetujuan', 'kategori']);
        $this->assertDatabaseCount('helpdesk_laporans', 0);
        $this->get('/alur/pengajuan')->assertOk()->assertSee('aria-invalid="true"', false)->assertSee('PIC Pengujian');
        Mail::assertNothingSent();
    }

    public function test_partnership_submission_uses_the_existing_rate_limit(): void
    {
        Mail::fake();
        RateLimiter::clear('helpdesk-submit:127.0.0.1');
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('kemitraan.store'), $this->payload())->assertSessionHasNoErrors();
        }
        $this->post(route('kemitraan.store'), $this->payload())->assertSessionHasErrors('email');
        $this->assertDatabaseCount('helpdesk_laporans', 5);
    }

    public function test_design_content_uses_local_logos_and_does_not_offer_unavailable_downloads(): void
    {
        $home = $this->get('/')->assertOk();
        foreach (['Ilustrasi dari mockup', 'Bidang proyek pada mockup', 'Pusat Unduhan Dokumen Resmi', 'Jejaring kemitraan'] as $claim) {
            $home->assertDontSee($claim);
        }
        // The legacy 75+/12/100% hero stats remain until the operator confirms
        // whether the "99" claim refers to them; see issue report.
        $home->assertSee('75+')->assertSee('100%')
            ->assertDontSee('data-partner-slider')->assertDontSee('partner-slider.js')->assertDontSee('Jeda animasi logo');
        $this->assertSame([], Kerjasama::partnerLogos());
        $home->assertSee('Mitra kerja sama belum dipublikasikan');
        $home->assertSee('Belum ada project yang dipublikasikan');
        foreach (Kerjasama::documents() as $document) {
            $this->assertNull($document['url']);
        }
        $this->get('/profil/visi-misi')->assertStatus(301)->assertRedirect(route('home'));
        $this->get('/proyek/mitra')->assertStatus(301)->assertRedirect(route('mitra.index'));
    }

    public function test_home_links_resolve_and_forms_use_the_partnership_endpoint(): void
    {
        $response = $this->get('/')->assertOk();
        $html = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $html->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $paths = [];
        foreach ((new \DOMXPath($html))->query('//a[@href]') as $anchor) {
            $url = $anchor->getAttribute('href');
            if (str_starts_with($url, url('/').'/')) {
                $paths[] = parse_url($url, PHP_URL_PATH);
            }
        }
        foreach (array_unique($paths) as $path) {
            $this->get($path)->assertOk();
        }
        $response->assertSee('action="'.route('kemitraan.store').'"', false);
    }

    public function test_contact_emails_from_config_are_published_and_whatsapp_is_not_used(): void
    {
        config()->set('kerjasama.emails.kerjasama', 'kerjasama@plai.test');
        config()->set('kerjasama.emails.humas', 'humas@plai.test');

        $this->get('/alur')->assertOk()
            ->assertSee('Email Biro Kerja Sama')
            ->assertSee('Email Humas')
            ->assertSee('mailto:kerjasama@plai.test', false)
            ->assertSee('mailto:humas@plai.test', false)
            ->assertDontSee('(contoh)')
            ->assertDontSee('WhatsApp');

        $this->get('/alur/pengajuan')->assertOk()
            ->assertSee('mailto:kerjasama@plai.test', false)
            ->assertSee('mailto:humas@plai.test', false)
            ->assertDontSee('WhatsApp');

        $this->get('/')->assertSee('mailto:kerjasama@plai.test', false)->assertDontSee('WhatsApp');
    }

    public function test_placeholder_email_is_marked_as_example_and_missing_email_is_not_shown(): void
    {
        config()->set('kerjasama.emails.kerjasama', 'kerja-sama@example.ac.id');
        config()->set('kerjasama.emails.humas', null);

        $contact = Kerjasama::contact();
        $this->assertTrue($contact['example']);
        $this->get('/alur')->assertOk()->assertSee('(contoh)')->assertSee('Belum dipublikasikan.');

        config()->set('kerjasama.emails.kerjasama', null);
        $this->assertNull(Kerjasama::contact()['email']);
        $this->get('/alur')->assertOk()->assertDontSee('mailto:', false);
    }
}
