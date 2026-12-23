<?php

namespace Database\Seeders;

use App\Models\MasterJenisTanaman;
use Illuminate\Database\Seeder;

class JenisTanamanRequestedSeeder extends Seeder
{
    public function run()
    {
        $plants = [
            'Bayam', 'Kangkung', 'Pakcoy', 'Sawi Hijau', 'Selada', 'Caisim', 'Kailan',
            'Kubis', 'Brokoli', 'Kembang Kol', 'Wortel', 'Lobak', 'Kentang', 'Tomat',
            'Terong', 'Cabai Merah', 'Cabai Rawit', 'Timun', 'Pare', 'Labu Siam',
            'Buncis', 'Kacang Panjang', 'Oyong', 'Seledri', 'Daun Bawang',
            'Jeruk Nipis', 'Jeruk Lemon', 'Jeruk Limo', 'Jambu Biji', 'Pepaya', 'Pisang',
            'Melon', 'Semangka', 'Stroberi', 'Markisa', 'Mangga', 'Alpukat',
            'Jahe', 'Kunyit', 'Lengkuas', 'Kencur', 'Temulawak', 'Serai', 'Daun Mint',
            'Lidah Buaya', 'Kumis Kucing', 'Sirih',
            'Aglaonema', 'Monstera', 'Anthurium', 'Calathea', 'Puring', 'Bougenville',
            'Kembang Sepatu', 'Mawar', 'Melati', 'Anggrek', 'Lidah Mertua', 'Sirih Gading',
            'Pucuk Merah', 'Palem',
        ];

        $added = 0;
        foreach ($plants as $name) {
            $name = preg_replace('/\s+/u', ' ', trim($name));
            $normalized = $this->normalize($name);

            if (MasterJenisTanaman::where('normalized_name', $normalized)->exists()) {
                continue;
            }

            $jenisTanaman = new MasterJenisTanaman();
            $jenisTanaman->name = $name;
            $jenisTanaman->is_active = true;
            $jenisTanaman->save();
            $added++;
        }

        $this->command->info('Jenis Tanaman ditambahkan: ' . $added);
        $this->command->info('Total Jenis Tanaman: ' . MasterJenisTanaman::count());
    }

    private function normalize($name)
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $name));
        return function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    }
}
