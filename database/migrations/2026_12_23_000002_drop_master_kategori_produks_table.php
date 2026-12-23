<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class DropMasterKategoriProduksTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('master_kategori_produks');
    }

    public function down()
    {
        // The removed legacy table is not recreated automatically.
    }
}
