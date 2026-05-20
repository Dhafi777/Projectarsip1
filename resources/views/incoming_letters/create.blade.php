<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded shadow-sm max-w-lg">
        <h3 class="mb-4">Input Surat Masuk Baru</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                Pengecekan gagal. Pastikan semua kolom wajib disi dengan benar.
            </div>
        @endif

        <form action="{{ route('surat-masuk.store') }}" method="POST" enctype="multipart/form-data">
            
            @csrf
            <form action="{{ route('surat-masuk.store') }}" method="POST" enctype="multipart/form-data">
            
            @csrf

            <div class="mb-3">
                <label class="form-label">Tanggal Masuk</label>
                <input type="text" class="form-control bg-light text-muted" 
                       value="{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}" 
                       disabled>
                <small class="text-muted">Kolom ini diisi otomatis oleh sistem.</small>
            </div>
            <div class="mb-3">
                <label>Tanggal Surat Fisik</label>
                <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat') }}" required>
            </div>
        
            <div class="mb-3">
                <label>Nomor Surat</label>
                <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat') }}" required>
            </div>

            <div class="mb-3">
                <label>Jenis Surat</label>
                <select name="jenis_surat" class="form-select" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Internal" {{ old('jenis_surat') == 'Internal' ? 'selected' : '' }}>Internal (Antar Divisi/Unit)</option>
                    <option value="Eksternal" {{ old('jenis_surat') == 'Eksternal' ? 'selected' : '' }}>Eksternal (Instansi Luar)</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Asal / Pengirim</label>
                <input type="text" name="pengirim" class="form-control" value="{{ old('pengirim') }}" required>
            </div>

            <div class="mb-3">
                <label>Perihal</label>
                <textarea name="perihal" class="form-control" rows="3" required>{{ old('perihal') }}</textarea>
            </div>

            <div class="mb-4">
                <label>Arahkan Disposisi Ke (Opsional)</label>
                <select name="disposition_id" class="form-select">
                    <option value="">-- Tentukan Nanti --</option>
                    @foreach ($dispositions as $jabatan)
                        <option value="{{ $jabatan->id }}" {{ old('disposition_id') == $jabatan->id ? 'selected' : '' }}>
                            {{ $jabatan->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Upload File (PDF/JPG/PNG)</label>
                <input type="file" name="file_surat" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan Arsip</button>
            <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary w-100 mt-2">Batal / Kembali</a>
        </form>
    </div>
</body>
</html>