<?php

// Mengimpor class dasar untuk membuat migration Laravel.
use Illuminate\Database\Migrations\Migration;
// Mengimpor class Blueprint untuk mendefinisikan struktur tabel.
use Illuminate\Database\Schema\Blueprint;
// Mengimpor facade Schema untuk mengelola tabel database.
use Illuminate\Support\Facades\Schema;

// Mendefinisikan migration anonim untuk tabel siswa.
return new class extends Migration
{
    // Menjalankan migration untuk membuat atau menyiapkan tabel siswa.
    public function up(): void
    {
        // Mengecek apakah tabel siswas sudah ada.
        if (Schema::hasTable('siswas')) {
            // Menghentikan proses pembuatan jika tabel sudah tersedia.
            return;
        }

        // Membuat tabel baru bernama siswas.
        Schema::create('siswas', function (Blueprint $table) {
            // Membuat kolom primary key dengan nama id.
            $table->id();
            // Membuat kolom nomor_induk dengan nilai unik.
            $table->string('nomor_induk')->unique();
            // Membuat kolom nama_lengkap bertipe string.
            $table->string('nama_lengkap');
            // Membuat kolom jenis_kelamin bertipe string.
            $table->string('jenis_kelamin');
            // Membuat kolom tempat_lahir bertipe string.
            $table->string('tempat_lahir');
            // Membuat kolom tanggal_lahir bertipe tanggal.
            $table->date('tanggal_lahir');
            // Membuat kolom alamat bertipe teks.
            $table->text('alamat');
            // Membuat kolom nomor_telepon bertipe string.
            $table->string('nomor_telepon');
            // Membuat kolom email dengan nilai unik.
            $table->string('email')->unique();
            // Membuat kolom created_at dan updated_at otomatis.
            $table->timestamps();
        });
    }

    // Membatalkan migration dengan menghapus tabel siswa.
    public function down(): void
    {
        // Menghapus tabel siswas jika tabel tersebut ada.
        Schema::dropIfExists('siswas');
    }
};
