<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterKelurahansTable extends Migration
{
    public function up()
    {
        Schema::create('master_kelurahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('master_kecamatans')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('normalized_name', 180);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['kecamatan_id', 'normalized_name']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_kelurahans');
    }
}
