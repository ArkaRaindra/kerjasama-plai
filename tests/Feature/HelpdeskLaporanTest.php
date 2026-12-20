<?php

namespace Tests\Feature;

use App\Mail\HelpdeskLaporanDiterima;
use App\Mail\HelpdeskOtpDikirim;
use App\Models\HelpdeskLaporan;
use App\Models\HelpdeskOtp;
use App\Services\HelpdeskOtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class HelpdeskLaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_saves_ticket_and_emails_code(): void
    {
        Mail::fake();

        $response = $this->post(route('kemitraan.store'), $this->payload([
            'email' => 'Raihan@PLAI.ac.id',
        ]));

        $laporan = HelpdeskLaporan::query()->first();

        $this->assertNotNull($laporan);
        $this->assertSame('raihan@plai.ac.id', $laporan->email);
        $this->assertMatchesRegularExpression('/^KSM-\d{6}-[ABCDEFGHJKLMNPQRSTUVWXYZ23456789]{4}$/', $laporan->kode);
        $this->assertSame(HelpdeskLaporan::BARU, $laporan->status);
        $response->assertRedirect(route('home').'#helpdesk');
        $response->assertSessionHas('helpdesk_kode', $laporan->kode);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($laporan->kode)
            ->assertSee('Cek status pengajuan');

        $this->get(route('helpdesk.status'))
            ->assertOk()
            ->assertSee('Kirim OTP');

        Mail::assertSent(HelpdeskLaporanDiterima::class, function (HelpdeskLaporanDiterima $mail) use ($laporan): bool {
            return $mail->hasTo($laporan->email) && $mail->laporan->is($laporan);
        });
    }

    public function test_wrong_pair_does_not_send_otp_or_reveal_the_report(): void
    {
        Mail::fake();

        $laporan = $this->laporan();

        $this->post(route('helpdesk.status.kirim'), [
            'kode' => $laporan->kode,
            'email' => 'salah@example.com',
        ])->assertRedirect(route('helpdesk.status.verifikasi'))
            ->assertSessionHas('helpdesk_otp_info');

        Mail::assertNothingSent();
        $this->assertSame(0, HelpdeskOtp::query()->count());

        $this->post(route('helpdesk.status.cek'), ['otp' => '123456'])
            ->assertSessionHasErrors('otp');

        $this->get(route('helpdesk.status.laporan'))
            ->assertRedirect(route('helpdesk.status'));

        $this->get(route('helpdesk.status.laporan'))
            ->assertDontSee($laporan->pesan);
    }

    public function test_valid_otp_shows_status_and_hides_internal_note(): void
    {
        Mail::fake();

        $laporan = $this->laporan([
            'tanggapan' => 'Berkas sedang diverifikasi program studi.',
            'catatan_internal' => 'Catatan rahasia petugas biro 8841',
        ]);

        $this->post(route('helpdesk.status.kirim'), [
            'kode' => strtolower($laporan->kode),
            'email' => 'RAIHAN@plai.ac.id',
        ])->assertRedirect(route('helpdesk.status.verifikasi'));

        $otp = null;
        Mail::assertSent(HelpdeskOtpDikirim::class, function (HelpdeskOtpDikirim $mail) use (&$otp, $laporan): bool {
            $otp = $mail->otp;

            return $mail->hasTo($laporan->email);
        });

        $this->post(route('helpdesk.status.cek'), ['otp' => $otp])
            ->assertRedirect(route('helpdesk.status.laporan'));

        $this->assertNotNull(HelpdeskOtp::query()->first()?->used_at);
        $this->assertFalse(app(HelpdeskOtpService::class)->verifikasi($laporan->fresh(), (string) $otp));

        $this->get(route('helpdesk.status.laporan'))
            ->assertOk()
            ->assertSee($laporan->kode)
            ->assertSee('Diproses')
            ->assertSee($laporan->pesan)
            ->assertSee('Berkas sedang diverifikasi program studi.')
            ->assertDontSee('Catatan rahasia petugas biro 8841');

        $this->travel(31)->minutes();

        $this->get(route('helpdesk.status.laporan'))
            ->assertRedirect(route('helpdesk.status'));
    }

    public function test_expired_or_wrong_otp_is_rejected(): void
    {
        Mail::fake();

        $laporan = $this->laporan();
        $this->post(route('helpdesk.status.kirim'), [
            'kode' => $laporan->kode,
            'email' => $laporan->email,
        ]);

        $otp = null;
        Mail::assertSent(HelpdeskOtpDikirim::class, function (HelpdeskOtpDikirim $mail) use (&$otp): bool {
            $otp = $mail->otp;

            return true;
        });

        $this->travel(11)->minutes();

        $this->post(route('helpdesk.status.cek'), ['otp' => $otp])
            ->assertSessionHasErrors('otp');

        $this->get(route('helpdesk.status.laporan'))
            ->assertRedirect(route('helpdesk.status'));
    }

    public function test_otp_locks_after_five_wrong_guesses(): void
    {
        Mail::fake();

        $laporan = $this->laporan();
        $this->post(route('helpdesk.status.kirim'), [
            'kode' => $laporan->kode,
            'email' => $laporan->email,
        ]);

        $otp = null;
        Mail::assertSent(HelpdeskOtpDikirim::class, function (HelpdeskOtpDikirim $mail) use (&$otp): bool {
            $otp = $mail->otp;

            return true;
        });

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('helpdesk.status.cek'), ['otp' => '000000'])
                ->assertSessionHasErrors('otp');
        }

        $this->post(route('helpdesk.status.cek'), ['otp' => $otp])
            ->assertSessionHasErrors('otp');

        $this->assertNotNull(HelpdeskOtp::query()->first()?->used_at);
    }

    public function test_otp_resend_waits_and_stops_after_five_per_hour(): void
    {
        Mail::fake();

        $laporan = $this->laporan();

        $this->post(route('helpdesk.status.kirim'), [
            'kode' => $laporan->kode,
            'email' => $laporan->email,
        ]);
        $this->post(route('helpdesk.status.ulang'));

        $this->assertSame(1, HelpdeskOtp::query()->count());

        for ($i = 1; $i < 5; $i++) {
            $this->travel(61)->seconds();
            $this->post(route('helpdesk.status.ulang'));
        }

        $this->assertSame(5, HelpdeskOtp::query()->count());

        $this->travel(61)->seconds();
        $this->post(route('helpdesk.status.ulang'));

        $this->assertSame(5, HelpdeskOtp::query()->count());
        Mail::assertSent(HelpdeskOtpDikirim::class, 5);
    }

    public function test_submission_is_limited_to_five_per_hour(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('kemitraan.store'), $this->payload([
                'email' => "mhs{$i}@plai.ac.id",
            ]))->assertRedirect();
        }

        $this->post(route('kemitraan.store'), $this->payload([
            'email' => 'lebih@plai.ac.id',
        ]))->assertSessionHasErrors('email');

        $this->assertSame(5, HelpdeskLaporan::query()->count());
    }

    public function test_lain_lain_category_requires_and_stores_the_other_field(): void
    {
        Mail::fake();

        $this->post(route('kemitraan.store'), $this->payload([
            'kategori' => HelpdeskLaporan::KATEGORI_LAINNYA,
            'kategori_lainnya' => '',
        ]))->assertSessionHasErrors('kategori_lainnya');
        $this->assertDatabaseCount('helpdesk_laporans', 0);

        $this->post(route('kemitraan.store'), $this->payload([
            'kategori' => HelpdeskLaporan::KATEGORI_LAINNYA,
            'kategori_lainnya' => 'Konservasi energi kampus',
        ]))->assertSessionHasNoErrors();

        $laporan = HelpdeskLaporan::query()->sole();
        $this->assertSame(HelpdeskLaporan::KATEGORI_LAINNYA, $laporan->kategori);
        $this->assertSame('Konservasi energi kampus', $laporan->kategori_lainnya);
        $this->assertSame('Lain-lain: Konservasi energi kampus', $laporan->kategoriLabel());

        Mail::assertSent(HelpdeskLaporanDiterima::class, fn (HelpdeskLaporanDiterima $mail): bool => str_contains($mail->render(), 'Lain-lain: Konservasi energi kampus'));

        $admin = \App\Models\User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin/helpdesk-laporan/'.$laporan->id.'/edit')
            ->assertOk()->assertSee('Bidang kolaborasi lainnya')->assertSee('Konservasi energi kampus');
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Muhammad Raihan Pratama',
            'email' => 'raihan@plai.ac.id',
            'kategori' => 'Riset Terapan & Joint Research',
            'organisasi' => 'Organisasi Pengujian',
            'telepon' => '081234567890',
            'persetujuan' => '1',
            'pesan' => 'Saya perlu konfirmasi pengajuan riset bersama.',
        ], $overrides);
    }

    /**
     * @param  array<string, string>  $overrides
     */
    private function laporan(array $overrides = []): HelpdeskLaporan
    {
        return HelpdeskLaporan::query()->create(array_merge([
            'kode' => 'BAP-261021-7K3M',
            'nama' => 'Muhammad Raihan Pratama',
            'email' => 'raihan@plai.ac.id',
            'kategori' => 'Riset Terapan & Joint Research',
            'pesan' => 'Mohon dicek status pengajuan kemitraan saya.',
            'status' => HelpdeskLaporan::DIPROSES,
        ], $overrides));
    }
}
