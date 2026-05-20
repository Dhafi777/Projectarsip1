<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded shadow-sm max-w-lg">
        <h3 class="mb-4">Edit Arsip: {{ $letter->nomor_agenda }}</h3>

        @if ($errors->any())
            <div class="alert alert-danger">Pengecekan gagal. Periksa kembali form.</div>
        @endif

        <form action="{{ route('surat-masuk.update', $letter->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="page" value="{{ request('page', 1) }}">

            <div class="mb-3">
                <label>Tanggal Surat Fisik</label>
                <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $letter->tanggal_surat) }}" required>
            </div>

            <div class="mb-3">
                <label>Nomor Surat (Dari Pengirim)</label>
                <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $letter->nomor_surat) }}" required>
            </div>

            <div class="mb-3">
                <label>Jenis Surat</label>
                <select name="jenis_surat" class="form-select" required>
                    <option value="Internal" {{ old('jenis_surat', $letter->jenis_surat) == 'Internal' ? 'selected' : '' }}>Internal (Antar Divisi/Unit)</option>
                    <option value="Eksternal" {{ old('jenis_surat', $letter->jenis_surat) == 'Eksternal' ? 'selected' : '' }}>Eksternal (Instansi Luar)</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Asal / Pengirim</label>
                <input type="text" name="pengirim" class="form-control" value="{{ old('pengirim', $letter->pengirim) }}" required>
            </div>

            <div class="mb-3">
                <label>Perihal</label>
                <textarea name="perihal" class="form-control" rows="3" required>{{ old('perihal', $letter->perihal) }}</textarea>
            </div>

            <div class="mb-4">
                <label>Arahkan Disposisi Ke</label>
                <select name="disposition_id" class="form-select">
                    <option value="">-- Kosongkan / Tentukan Nanti --</option>
                    @foreach ($dispositions as $jabatan)
                        <option value="{{ $jabatan->id }}" {{ old('disposition_id', $letter->disposition_id) == $jabatan->id ? 'selected' : '' }}>
                            {{ $jabatan->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Perbarui Arsip</button>
            <a href="{{ route('surat-masuk.index', ['page' => request('page', 1)]) }}" class="btn btn-secondary w-100 mt-2">Batal</a>
        </form>
    </div>
</body>
</html>