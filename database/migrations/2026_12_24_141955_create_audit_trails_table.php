<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditTrailsTable extends Migration
{
    public function up()
    {
        Schema::create('audit_trails', function (Blueprint $table) {

            $table->id();

            // Relasi dengan pengguna
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Nama pengguna tetap tersimpan
            // meskipun akun dihapus
            $table->string('user_name')->nullable();

            // Jenis pencatatan
            $table->string('category')->index();

            // Jenis aksi
            $table->string('action')->index();

            // Modul asal aktivitas
            $table->string('module')->index();

            // Ringkasan perubahan
            $table->text('description');

            // Informasi model yang berubah
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();

            // Detail perubahan dan informasi tambahan
            $table->json('metadata')->nullable();

            $table->timestamps();

            // Mempercepat pencarian berdasarkan kategori dan waktu
            $table->index(['category', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('audit_trails');
    }
}