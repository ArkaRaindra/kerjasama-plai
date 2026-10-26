<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PartnershipMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_database_has_the_partnership_author_default(): void
    {
        $id = $this->publication('fresh', []);

        $this->assertSame('Biro Bisnis dan Kerja Sama', DB::table('publikasis')->where('id', $id)->value('penulis'));
    }

    public function test_upgrade_preserves_records_custom_authors_and_legacy_content(): void
    {
        Schema::table('publikasis', function (Blueprint $table): void {
            $table->string('penulis')->default('BOSDMU')->change();
        });
        $inherited = $this->publication('inherited', ['portal_kerjasama' => true]);
        $custom = $this->publication('custom', ['penulis' => 'Tim Riset Mitra', 'portal_kerjasama' => true]);
        $legacy = $this->publication('legacy', ['portal_kerjasama' => false]);
        $before = DB::table('publikasis')->where('id', $inherited)->first();
        $migration = require database_path('migrations/2026_10_26_000001_normalize_partnership_publication_author.php');

        $migration->up();
        $migration->down();
        $migration->up();

        $this->assertDatabaseCount('publikasis', 3);
        $this->assertDatabaseHas('publikasis', ['id' => $custom, 'penulis' => 'Tim Riset Mitra']);
        $this->assertDatabaseHas('publikasis', ['id' => $legacy, 'penulis' => 'BOSDMU']);
        $after = DB::table('publikasis')->where('id', $inherited)->first();
        $this->assertSame('Biro Bisnis dan Kerja Sama', $after->penulis);
        unset($before->penulis, $after->penulis);
        $this->assertEquals($before, $after);

        $new = $this->publication('after-upgrade', []);
        $this->assertDatabaseHas('publikasis', ['id' => $new, 'penulis' => 'Biro Bisnis dan Kerja Sama']);
    }

    private function publication(string $slug, array $attributes): int
    {
        return DB::table('publikasis')->insertGetId(array_merge([
            'judul' => 'Publikasi '.$slug, 'slug' => $slug,
            'isi' => 'Isi publikasi yang harus dipertahankan.', 'tanggal' => today()->toDateString(),
            'terbit' => true,
        ], $attributes));
    }
}
