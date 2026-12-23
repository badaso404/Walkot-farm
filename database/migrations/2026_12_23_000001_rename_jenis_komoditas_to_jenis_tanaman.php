<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class RenameJenisKomoditasToJenisTanaman extends Migration
{
    public function up()
    {
        if (Schema::hasTable('master_jenis_komoditas') && !Schema::hasTable('master_jenis_tanaman')) {
            Schema::rename('master_jenis_komoditas', 'master_jenis_tanaman');
        }
    }

    public function down()
    {
        if (Schema::hasTable('master_jenis_tanaman') && !Schema::hasTable('master_jenis_komoditas')) {
            Schema::rename('master_jenis_tanaman', 'master_jenis_komoditas');
        }
    }
}
