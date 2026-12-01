<?php

// Menentukan namespace untuk seluruh controller aplikasi.
namespace App\Http\Controllers;

// Mengimpor trait untuk memeriksa hak akses pada controller.
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
// Mengimpor trait untuk memvalidasi input pada controller.
use Illuminate\Foundation\Validation\ValidatesRequests;
// Mengimpor controller dasar Laravel sebagai BaseController.
use Illuminate\Routing\Controller as BaseController;

// Mendefinisikan controller dasar yang akan diwarisi controller lainnya.
abstract class Controller extends BaseController
{
    // Mengaktifkan fitur validasi input dan pemeriksaan otorisasi.
    use AuthorizesRequests, ValidatesRequests;
}
