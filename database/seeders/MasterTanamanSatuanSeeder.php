<?php

namespace Database\Seeders;

use App\Models\MasterSatuan;
use Illuminate\Database\Seeder;

class MasterTanamanSatuanSeeder extends Seeder
{
    public function run()
    {
        $satuans = [
            'Buah',
            'Batang',
            'Ikat',
            'Kilogram',
            'Gram',
            'Liter',
            'Pot',
            'Polybag',
            'Rumpun',
            'Pack',
            'Pcs',
        ];

        foreach ($satuans as $name) {
            $normalized = $this->normalize($name);
            if (!MasterSatuan::where('normalized_name', $normalized)->exists()) {
                $satuan = new MasterSatuan();
                $satuan->name = $name;
                $satuan->is_active = true;
                $satuan->save();
            }
        }
    }

    private function normalize($name)
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $name));
        return function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    }
}
