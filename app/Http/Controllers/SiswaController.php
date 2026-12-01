<?php

namespace App\Http\Controllers;



use App\Models\Siswa;

use Illuminate\Http\Request;



class SiswaController extends Controller
{
// Menampilkan daftar siswa beserta hasil pencarian.
public function index(Request $request)
{
$search = $request->input('search');

// Tambahkan filter pencarian berdasarkan nama lengkap atau nomor induk.
$siswas = Siswa::when($search, function ($query, $search) {
return $query->where('nama_lengkap', 'like', "%{$search}%")
->orWhere('nomor_induk', 'like', "%{$search}%");
})->paginate(10);

return view('siswa.index', compact('siswas', 'search'));
}

// Menampilkan form untuk menambahkan data siswa baru.
public function create()
{
return view('siswa.create');
}

// Memvalidasi dan menyimpan data siswa baru.
public function store(Request $request)
{
$request->validate([
'nomor_induk' => 'required|unique:siswas',

'nama_lengkap' => 'required',

'jenis_kelamin' => 'required',

'tempat_lahir' => 'required',

'tanggal_lahir' => 'required|date',

'alamat' => 'required',

'nomor_telepon' => 'required',
'email' => 'required|email|unique:siswas',
]);

// Simpan seluruh data yang sudah lolos validasi.
Siswa::create($request->all());

return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
}

// Menampilkan detail satu data siswa.
public function show(Siswa $siswa)
{
return view('siswa.show', compact('siswa'));
}

// Menampilkan form edit beserta data siswa yang dipilih.
public function edit(Siswa $siswa)
{
return view('siswa.edit', compact('siswa'));
}

// Memvalidasi dan memperbarui data siswa.
public function update(Request $request, Siswa $siswa)
{
$request->validate([
'nomor_induk' => 'required|unique:siswas,nomor_induk,' . $siswa->id,

'nama_lengkap' => 'required',

'jenis_kelamin' => 'required',

'tempat_lahir' => 'required',

'tanggal_lahir' => 'required|date',

'alamat' => 'required',

'nomor_telepon' => 'required',
'email' => 'required|email|unique:siswas,email,' . $siswa->id,
]);

// Perbarui data siswa berdasarkan data yang sudah lolos validasi.
$siswa->update($request->all());

return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
}

// Menghapus data siswa yang dipilih.
public function destroy(Siswa $siswa)
{
$siswa->delete();

return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');

}

}