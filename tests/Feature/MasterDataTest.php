<?php

namespace Tests\Feature;

use App\Models\MasterKecamatan;
use App\Models\MasterKelurahan;
use App\Models\MasterJenisTanaman;
use App\Models\MasterSatuan;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    public function test_kecamatan_duplicate_normalization_is_rejected()
    {
        $name = 'Verifikasi Duplikat Kecamatan';
        $this->post(route('master-data.kecamatan.store'), ['name' => $name])
            ->assertRedirect();

        $this->from('/master-data/kecamatan/create')
            ->post(route('master-data.kecamatan.store'), ['name' => '  verifikasi   duplikat kecamatan  '])
            ->assertSessionHasErrors('name');

        MasterKecamatan::where('normalized_name', 'verifikasi duplikat kecamatan')->delete();
    }

    public function test_kelurahan_requires_kecamatan_and_is_related()
    {
        $kecamatan = MasterKecamatan::create(['name' => 'Verifikasi Relasi Kecamatan']);
        $kelurahanName = 'Verifikasi Relasi Kelurahan';

        $this->post(route('master-data.kelurahan.store'), [
            'kecamatan_id' => $kecamatan->id,
            'name' => $kelurahanName,
        ])->assertRedirect();

        $kelurahan = MasterKelurahan::where('name', $kelurahanName)->first();
        $this->assertTrue($kelurahan->kecamatan->is($kecamatan));

        $kelurahan->delete();
        $kecamatan->delete();
    }

    public function test_kelurahan_dropdown_can_be_filtered_by_kecamatan()
    {
        $kecamatan = MasterKecamatan::create(['name' => 'Verifikasi Dropdown Kecamatan']);
        $kelurahan = MasterKelurahan::create(['kecamatan_id' => $kecamatan->id, 'name' => 'Verifikasi Dropdown Kelurahan']);

        $this->getJson('/api/master-data/kelurahans?kecamatan_id=' . $kecamatan->id)
            ->assertOk()
            ->assertJsonFragment(['name' => 'Verifikasi Dropdown Kelurahan']);

        $kelurahan->delete();
        $kecamatan->delete();
    }

    public function test_kecamatan_with_kelurahan_cannot_be_deleted_permanently()
    {
        $kecamatan = MasterKecamatan::create(['name' => 'Verifikasi Proteksi Kecamatan']);
        $kelurahan = MasterKelurahan::create(['kecamatan_id' => $kecamatan->id, 'name' => 'Verifikasi Proteksi Kelurahan']);

        $this->delete(route('master-data.kecamatan.destroy', $kecamatan->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('master_kecamatans', ['id' => $kecamatan->id]);

        $kelurahan->delete();
        $kecamatan->delete();
    }

    public function test_kecamatan_can_be_updated_and_status_toggled()
    {
        $kecamatan = MasterKecamatan::create(['name' => 'Verifikasi Sebelum Edit']);

        $this->put(route('master-data.kecamatan.update', $kecamatan->id), [
            'name' => 'Verifikasi Sesudah Edit',
        ])->assertRedirect();

        $kecamatan->refresh();
        $this->assertSame('Verifikasi Sesudah Edit', $kecamatan->name);

        $this->patch(route('master-data.kecamatan.status', $kecamatan->id))
            ->assertRedirect();

        $kecamatan->refresh();
        $this->assertFalse($kecamatan->is_active);
        $kecamatan->delete();
    }

    public function test_jenis_tanaman_and_satuan_duplicate_validation()
    {
        $this->post(route('master-data.jenis-tanaman.store'), ['name' => 'Verifikasi Jenis Tanaman'])
            ->assertRedirect();
        $this->from('/master-data/jenis-tanaman/create')
            ->post(route('master-data.jenis-tanaman.store'), ['name' => ' verifikasi   jenis tanaman '])
            ->assertSessionHasErrors('name');

        $this->post(route('master-data.satuan.store'), ['name' => 'Verifikasi Satuan'])
            ->assertRedirect();
        $this->from('/master-data/satuan/create')
            ->post(route('master-data.satuan.store'), ['name' => ' verifikasi   satuan '])
            ->assertSessionHasErrors('name');

        MasterJenisTanaman::where('normalized_name', 'verifikasi jenis tanaman')->delete();
        MasterSatuan::where('normalized_name', 'verifikasi satuan')->delete();
    }

    public function test_latest_dropdown_endpoints_return_active_master_data()
    {
        foreach ([
            '/api/master-data/kecamatans',
            '/api/master-data/kelurahans',
            '/api/master-data/jenis-tanaman',
            '/api/master-data/satuans',
        ] as $endpoint) {
            $this->get($endpoint)
                ->assertOk()
                ->assertHeader('Content-Type', 'application/json');
        }
    }

    public function test_unknown_master_data_resource_returns_consistent_json_404()
    {
        $this->get('/api/master-data/resource-tidak-dikenal')
            ->assertStatus(404)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJson([
                'error' => 'Master Data resource tidak ditemukan.',
            ]);
    }

    public function test_edit_and_status_work_for_all_master_data_resources()
    {
        $kecamatan = MasterKecamatan::create(['name' => 'Audit Edit Kecamatan']);
        $kelurahan = MasterKelurahan::create([
            'kecamatan_id' => $kecamatan->id,
            'name' => 'Audit Edit Kelurahan',
        ]);
        $jenisTanaman = MasterJenisTanaman::create(['name' => 'Audit Edit Jenis Tanaman']);
        $satuan = MasterSatuan::create(['name' => 'Audit Edit Satuan']);

        $this->put(route('master-data.kecamatan.update', $kecamatan->id), [
            'name' => 'Audit Edit Kecamatan Baru',
        ])->assertRedirect();
        $this->patch(route('master-data.kecamatan.status', $kecamatan->id))->assertRedirect();

        $this->put(route('master-data.kelurahan.update', $kelurahan->id), [
            'kecamatan_id' => $kecamatan->id,
            'name' => 'Audit Edit Kelurahan Baru',
        ])->assertRedirect();
        $this->patch(route('master-data.kelurahan.status', $kelurahan->id))->assertRedirect();

        $this->put(route('master-data.jenis-tanaman.update', $jenisTanaman->id), [
            'name' => 'Audit Edit Jenis Tanaman Baru',
        ])->assertRedirect();
        $this->patch(route('master-data.jenis-tanaman.status', $jenisTanaman->id))->assertRedirect();

        $this->put(route('master-data.satuan.update', $satuan->id), [
            'name' => 'Audit Edit Satuan Baru',
        ])->assertRedirect();
        $this->patch(route('master-data.satuan.status', $satuan->id))->assertRedirect();

        $kecamatan->refresh();
        $kelurahan->refresh();
        $jenisTanaman->refresh();
        $satuan->refresh();

        $this->assertSame('Audit Edit Kecamatan Baru', $kecamatan->name);
        $this->assertFalse((bool) $kecamatan->is_active);
        $this->assertSame('Audit Edit Kelurahan Baru', $kelurahan->name);
        $this->assertFalse((bool) $kelurahan->is_active);
        $this->assertSame('Audit Edit Jenis Tanaman Baru', $jenisTanaman->name);
        $this->assertFalse((bool) $jenisTanaman->is_active);
        $this->assertSame('Audit Edit Satuan Baru', $satuan->name);
        $this->assertFalse((bool) $satuan->is_active);

        $kelurahan->delete();
        $kecamatan->delete();
        $jenisTanaman->delete();
        $satuan->delete();
    }
}
