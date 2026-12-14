<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\EksemplarBuku;
use App\Models\User;
use App\Services\KodeInventarisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('buku.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_book_index(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create(['judul' => 'Matematika Terapan']);
        EksemplarBuku::factory()->for($buku, 'buku')->create();

        $this->actingAs($admin)
            ->get(route('buku.index'))
            ->assertOk()
            ->assertSee('Matematika Terapan')
            ->assertSee('Tambah Buku')
            ->assertSee('Kelola Eksemplar');
    }

    public function test_kepala_sekolah_can_view_catalog_but_cannot_manage_it(): void
    {
        $kepalaSekolah = User::factory()->kepalaSekolah()->create();

        $this->actingAs($kepalaSekolah)
            ->get(route('buku.index'))
            ->assertOk()
            ->assertDontSee('Tambah Buku');

        $this->actingAs($kepalaSekolah)
            ->get(route('buku.create'))
            ->assertForbidden();

        $this->actingAs($kepalaSekolah)
            ->post(route('buku.store'), $this->validBookPayload())
            ->assertForbidden();
    }

    public function test_admin_can_create_book_with_auto_generated_inventory_codes(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('buku.store'), $this->validBookPayload([
            'kategori' => 'Pelajaran',
            'sumber_dana' => 'BOS Reguler',
            'jumlah_eksemplar' => 3,
        ]));

        $buku = Buku::sole();

        $response->assertRedirect(route('buku.show', $buku));
        $this->assertDatabaseCount('eksemplar_buku', 3);

        $tahun = now()->year;
        $this->assertSame([
            "INV-PEL-BOS-{$tahun}-0001",
            "INV-PEL-BOS-{$tahun}-0002",
            "INV-PEL-BOS-{$tahun}-0003",
        ], $buku->eksemplar()->orderBy('kode_inventaris')->pluck('kode_inventaris')->all());

        $this->assertDatabaseHas('eksemplar_buku', [
            'id_buku' => $buku->id_buku,
            'kondisi_fisik' => 'Baik',
            'status_sirkulasi' => 'Tersedia',
        ]);
    }

    public function test_admin_can_view_create_and_edit_forms(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create(['judul' => 'Buku Untuk Diedit']);

        $this->actingAs($admin)
            ->get(route('buku.create'))
            ->assertOk()
            ->assertSee('Tambah Katalog Buku')
            ->assertSee('Jumlah Eksemplar');

        $this->actingAs($admin)
            ->get(route('buku.edit', $buku))
            ->assertOk()
            ->assertSee('Edit Katalog Buku')
            ->assertSee('Buku Untuk Diedit');
    }

    public function test_create_book_validates_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('buku.store'), [])
            ->assertSessionHasErrors(['judul', 'pengarang', 'kategori', 'sumber_dana', 'lokasi_rak_default', 'jumlah_eksemplar']);
    }

    public function test_admin_can_add_copies_and_sequence_continues(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create([
            'kategori' => 'Fiksi',
            'sumber_dana' => 'Hibah',
            'lokasi_rak_default' => 'R-05',
        ]);

        $service = app(KodeInventarisService::class);
        $service->generateForBuku($buku, 2, 'R-05');

        $this->actingAs($admin)
            ->post(route('buku.eksemplar.store', $buku), [
                'jumlah_eksemplar' => 2,
                'lokasi_rak' => 'R-06',
            ])
            ->assertRedirect(route('buku.show', $buku));

        $tahun = now()->year;
        $this->assertSame([
            "INV-FIK-HIB-{$tahun}-0001",
            "INV-FIK-HIB-{$tahun}-0002",
            "INV-FIK-HIB-{$tahun}-0003",
            "INV-FIK-HIB-{$tahun}-0004",
        ], $buku->eksemplar()->orderBy('kode_inventaris')->pluck('kode_inventaris')->all());

        $this->assertDatabaseHas('eksemplar_buku', [
            'kode_inventaris' => "INV-FIK-HIB-{$tahun}-0004",
            'lokasi_rak' => 'R-06',
        ]);
    }

    public function test_admin_can_update_catalog_and_exemplar_condition(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create(['judul' => 'Judul Lama']);
        $eksemplar = EksemplarBuku::factory()->for($buku, 'buku')->create([
            'kode_inventaris' => 'INV-FIK-HIB-2026-0001',
            'lokasi_rak' => 'R-01',
        ]);

        $this->actingAs($admin)
            ->put(route('buku.update', $buku), [
                'judul' => 'Judul Baru',
                'pengarang' => 'Pengarang Baru',
                'kategori' => 'Fiksi',
                'sumber_dana' => 'Hibah',
                'lokasi_rak_default' => 'R-09',
            ])
            ->assertRedirect(route('buku.show', $buku));

        $this->assertDatabaseHas('buku', ['id_buku' => $buku->id_buku, 'judul' => 'Judul Baru']);

        $this->actingAs($admin)
            ->patch(route('buku.eksemplar.update', [$buku, $eksemplar]), [
                'kondisi_fisik' => 'Rusak Ringan',
                'lokasi_rak' => 'R-10',
            ])
            ->assertRedirect(route('buku.show', $buku));

        $this->assertDatabaseHas('eksemplar_buku', [
            'id_eksemplar' => $eksemplar->id_eksemplar,
            'kondisi_fisik' => 'Rusak Ringan',
            'lokasi_rak' => 'R-10',
        ]);
    }

    public function test_admin_cannot_delete_book_with_borrowed_copy(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create();
        EksemplarBuku::factory()->for($buku, 'buku')->dipinjam()->create();

        $this->actingAs($admin)
            ->delete(route('buku.destroy', $buku))
            ->assertSessionHasErrors('buku');

        $this->assertDatabaseHas('buku', ['id_buku' => $buku->id_buku]);
    }

    public function test_admin_can_delete_book_without_transactions(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create();
        EksemplarBuku::factory()->for($buku, 'buku')->create();

        $this->actingAs($admin)
            ->delete(route('buku.destroy', $buku))
            ->assertRedirect(route('buku.index'));

        $this->assertDatabaseCount('buku', 0);
        $this->assertDatabaseCount('eksemplar_buku', 0);
    }

    public function test_label_page_lists_all_inventory_codes(): void
    {
        $admin = User::factory()->admin()->create();
        $buku = Buku::factory()->create(['judul' => 'Buku Label']);
        $service = app(KodeInventarisService::class);
        $service->generateForBuku($buku, 2);

        $this->actingAs($admin)
            ->get(route('buku.label', $buku))
            ->assertOk()
            ->assertSee('Buku Label')
            ->assertSee($buku->eksemplar()->first()->kode_inventaris);
    }

    public function test_book_index_filters_by_status_and_keyword(): void
    {
        $admin = User::factory()->admin()->create();

        $bukuDipinjam = Buku::factory()->create(['judul' => 'Buku Status Dipinjam']);
        EksemplarBuku::factory()->for($bukuDipinjam, 'buku')->dipinjam()->create();

        $bukuTersedia = Buku::factory()->create(['judul' => 'Buku Status Tersedia']);
        EksemplarBuku::factory()->for($bukuTersedia, 'buku')->create();

        $this->actingAs($admin)
            ->get(route('buku.index', ['status_sirkulasi' => 'Dipinjam']))
            ->assertOk()
            ->assertSee('Buku Status Dipinjam')
            ->assertDontSee('Buku Status Tersedia');

        $this->actingAs($admin)
            ->get(route('buku.index', ['cari' => 'Status Tersedia']))
            ->assertOk()
            ->assertSee('Buku Status Tersedia')
            ->assertDontSee('Buku Status Dipinjam');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validBookPayload(array $overrides = []): array
    {
        return array_merge([
            'judul' => 'Matematika Kelas X',
            'pengarang' => 'Tim Penyusun',
            'kategori' => 'Pelajaran',
            'sumber_dana' => 'BOS Reguler',
            'lokasi_rak_default' => 'R-01',
            'jumlah_eksemplar' => 2,
        ], $overrides);
    }
}
