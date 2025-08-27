<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create armada table
        Schema::create('armada', function (Blueprint $table) {
            $table->id('id_armada');
            $table->string('no_polisi', 20)->unique();
            $table->string('tipe', 50);
            $table->integer('kapasitas')->nullable();
            $table->enum('status', ['aktif', 'non-aktif'])->default('aktif');
            $table->timestamps();
            $table->softDeletes();
        });

        // Create driver table
        Schema::create('driver', function (Blueprint $table) {
            $table->id('id_driver');
            $table->foreignId('id_user')->constrained('users');
            $table->unsignedBigInteger('id_armada');
            $table->foreign('id_armada')->references('id_armada')->on('armada');
            $table->string('kontak', 15)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Create jadwal table
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->unsignedBigInteger('id_armada');
            $table->foreign('id_armada')->references('id_armada')->on('armada');
            $table->string('tujuan', 100);
            $table->dateTime('waktu_berangkat');
            $table->dateTime('estimasi_tiba');
            $table->timestamps();
            $table->softDeletes();
        });

        // Create riwayat_perjalanan table
        Schema::create('riwayat_perjalanan', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->unsignedBigInteger('id_jadwal');
            $table->foreign('id_jadwal')->references('id_jadwal')->on('jadwal');
            $table->decimal('jarak_tempuh', 10, 2)->nullable();
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_selesai')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Create tracking table
        Schema::create('tracking', function (Blueprint $table) {
            $table->id('id_tracking');
            $table->unsignedBigInteger('id_armada');
            $table->foreign('id_armada')->references('id_armada')->on('armada');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->timestamp('waktu')->useCurrent();
            $table->enum('status', ['On Time', 'Delayed', 'Out of Route'])->default('On Time');
            $table->timestamps();
            $table->softDeletes();
        });

        // Create notifikasi table
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->unsignedBigInteger('id_armada');
            $table->foreign('id_armada')->references('id_armada')->on('armada');
            $table->text('pesan');
            $table->timestamp('waktu')->useCurrent();
            $table->enum('status', ['terkirim', 'dibaca'])->default('terkirim');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('tracking');
        Schema::dropIfExists('riwayat_perjalanan');
        Schema::dropIfExists('jadwal');
        Schema::dropIfExists('driver');
        Schema::dropIfExists('armada');
    }
};
