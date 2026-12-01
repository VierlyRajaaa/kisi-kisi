<?php

// Menentukan namespace model agar Laravel dapat mengenali lokasi kelas.
namespace App\Models;

// Mengimpor trait factory untuk mendukung pembuatan data uji.
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Mengimpor class dasar Eloquent untuk mendefinisikan model.
use Illuminate\Database\Eloquent\Model;

// Mendefinisikan model Siswa sebagai representasi tabel siswas.
class Siswa extends Model
{
    // Mengaktifkan dukungan factory pada model Siswa.
    use HasFactory;

    // Menentukan kolom yang boleh diisi secara massal.
    protected $fillable = [
        // Menyimpan nomor induk siswa.
        'nomor_induk',
        // Menyimpan nama lengkap siswa.
        'nama_lengkap',
        // Menyimpan jenis kelamin siswa.
        'jenis_kelamin',
        // Menyimpan tempat lahir siswa.
        'tempat_lahir',
        // Menyimpan tanggal lahir siswa.
        'tanggal_lahir',
        // Menyimpan alamat siswa.
        'alamat',
        // Menyimpan nomor telepon siswa.
        'nomor_telepon',
        // Menyimpan alamat email siswa.
        'email',
    ];
}