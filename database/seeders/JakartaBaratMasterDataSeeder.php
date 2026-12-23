<?php

namespace Database\Seeders;

use App\Models\MasterKecamatan;
use App\Models\MasterKelurahan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JakartaBaratMasterDataSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'Cengkareng' => [
                'Cengkareng Barat',
                'Cengkareng Timur',
                'Duri Kosambi',
                'Kapuk',
                'Kedaung Kali Angke',
                'Rawa Buaya',
            ],
            'Grogol Petamburan' => [
                'Grogol',
                'Jelambar',
                'Jelambar Baru',
                'Tanjung Duren Selatan',
                'Tanjung Duren Utara',
                'Tomang',
                'Wijaya Kusuma',
            ],
            'Kalideres' => [
                'Kalideres',
                'Kamal',
                'Pegadungan',
                'Semanan',
                'Tegal Alur',
            ],
            'Kebon Jeruk' => [
                'Duri Kepa',
                'Kedoya Selatan',
                'Kedoya Utara',
                'Kebon Jeruk',
                'Kelapa Dua',
                'Sukabumi Selatan',
                'Sukabumi Utara',
            ],
            'Kembangan' => [
                'Joglo',
                'Kembangan Selatan',
                'Kembangan Utara',
                'Meruya Selatan',
                'Meruya Utara',
                'Srengseng',
            ],
            'Palmerah' => [
                'Jati Pulo',
                'Kemanggisan',
                'Kota Bambu Selatan',
                'Kota Bambu Utara',
                'Palmerah',
                'Slipi',
            ],
            'Taman Sari' => [
                'Glodok',
                'Keagungan',
                'Krukut',
                'Mangga Besar',
                'Maphar',
                'Pinangsia',
                'Taman Sari',
                'Tangki',
            ],
            'Tambora' => [
                'Angke',
                'Duri Selatan',
                'Duri Utara',
                'Jembatan Besi',
                'Jembatan Lima',
                'Kali Anyar',
                'Krendang',
                'Pekojan',
                'Roa Malaka',
                'Tambora',
                'Tanah Sereal',
            ],
        ];

        DB::transaction(function () use ($data) {
            foreach ($data as $kecamatanName => $kelurahans) {
                $normalizedKecamatan = $this->normalize($kecamatanName);
                $kecamatan = MasterKecamatan::where('normalized_name', $normalizedKecamatan)->first();

                if (!$kecamatan) {
                    $kecamatan = new MasterKecamatan();
                    $kecamatan->name = $kecamatanName;
                    $kecamatan->is_active = true;
                    $kecamatan->save();
                }

                foreach ($kelurahans as $kelurahanName) {
                    $normalizedKelurahan = $this->normalize($kelurahanName);
                    $kelurahan = MasterKelurahan::where('kecamatan_id', $kecamatan->id)
                        ->where('normalized_name', $normalizedKelurahan)
                        ->first();

                    if (!$kelurahan) {
                        $kelurahan = new MasterKelurahan();
                        $kelurahan->kecamatan_id = $kecamatan->id;
                        $kelurahan->name = $kelurahanName;
                        $kelurahan->is_active = true;
                        $kelurahan->save();
                    }
                }
            }
        });
    }

    private function normalize($name)
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $name));
        return function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    }
}
