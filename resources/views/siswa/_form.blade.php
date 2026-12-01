@if ($errors->any())
    <div class="alert alert-danger app-alert">
        <strong><i class="bi bi-exclamation-circle-fill me-2"></i>Periksa kembali data berikut:</strong>
        <ul class="mt-2 mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" class="content-card form-card">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-grid">
        <div class="form-field">
            <label for="nomor_induk">Nomor Induk <span>*</span></label>
            <input id="nomor_induk" type="text" name="nomor_induk" value="{{ old('nomor_induk', $siswa->nomor_induk ?? '') }}" placeholder="Contoh: 2026001" required>
        </div>
        <div class="form-field">
            <label for="nama_lengkap">Nama Lengkap <span>*</span></label>
            <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap ?? '') }}" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="form-field">
            <label for="jenis_kelamin">Jenis Kelamin <span>*</span></label>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="">Pilih jenis kelamin</option>
                <option value="Laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'Laki-laki')>Laki-laki</option>
                <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'Perempuan')>Perempuan</option>
            </select>
        </div>
        <div class="form-field">
            <label for="tempat_lahir">Tempat Lahir <span>*</span></label>
            <input id="tempat_lahir" type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}" placeholder="Masukkan tempat lahir" required>
        </div>
        <div class="form-field">
            <label for="tanggal_lahir">Tanggal Lahir <span>*</span></label>
            <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ?? '') }}" required>
        </div>
        <div class="form-field">
            <label for="nomor_telepon">Nomor Telepon <span>*</span></label>
            <input id="nomor_telepon" type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $siswa->nomor_telepon ?? '') }}" placeholder="Contoh: 081234567890" required>
        </div>
        <div class="form-field form-wide">
            <label for="alamat">Alamat <span>*</span></label>
            <textarea id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required>{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
        </div>
        <div class="form-field form-wide">
            <label for="email">Email <span>*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email', $siswa->email ?? '') }}" placeholder="nama@email.com" required>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('siswa.index') }}" class="btn btn-light app-btn">Batal</a>
        <button type="submit" class="btn btn-primary app-btn"><i class="bi bi-check-lg"></i> Simpan Data</button>
    </div>
</form>
