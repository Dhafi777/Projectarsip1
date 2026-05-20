<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container bg-white p-4 rounded shadow-sm">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="flex-grow-1 text-center">
                <h3>Arsip Surat Masuk Direksi PTPN 4 Regional 3</h3>
            </div>
            <a href="{{ route('surat-masuk.create') }}" class="btn btn-success text-nowrap">Surat Baru</a>
        </div>
        
        <form action="{{ route('surat-masuk.index') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan perihal, pengirim, no surat, atau no agenda..." value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Cari Arsip</button>
                
                @if(request('search'))
                    <a href="{{ route('surat-masuk.index') }}" class="btn btn-outline-danger">Reset</a>
                @endif
            </div>
        </form>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="text-nowrap" style="width: 5%;">File</th>
                        
                        <th class="text-nowrap" style="width: 8%;">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'nomor_urut', 'direction' => request('sort') == 'nomor_urut' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                No. Urut
                                @if(request('sort') == 'nomor_urut')
                                    {!! request('direction') == 'asc' ? '&#9650;' : '&#9660;' !!}
                                @endif
                            </a>
                        </th>

                        <th class="text-nowrap" style="width: 12%;">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'nomor_agenda', 'direction' => request('sort') == 'nomor_agenda' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                No. Agenda
                                @if(request('sort') == 'nomor_agenda')
                                    {!! request('direction') == 'asc' ? '&#9650;' : '&#9660;' !!}
                                @endif
                            </a>
                        </th>

                        <th class="text-nowrap" style="width: 12%;">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'tanggal_masuk', 'direction' => request('sort') == 'tanggal_masuk' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                Tgl Masuk
                                @if(request('sort') == 'tanggal_masuk')
                                    {!! request('direction') == 'asc' ? '&#9650;' : '&#9660;' !!}
                                @endif
                            </a>
                        </th>

                        <th style="width: 15%;">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'pengirim', 'direction' => request('sort') == 'pengirim' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                Pengirim
                                @if(request('sort') == 'pengirim')
                                    {!! request('direction') == 'asc' ? '&#9650;' : '&#9660;' !!}
                                @endif
                            </a>
                        </th>

                        <th>Perihal</th>

                        <th class="text-nowrap" style="width: 10%;">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'disposisi', 'direction' => request('sort') == 'disposisi' && request('direction') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                Disposisi
                                @if(request('sort') == 'disposisi')
                                    {!! request('direction') == 'asc' ? '&#9650;' : '&#9660;' !!}
                                @endif
                            </a>
                        </th>

                        <th class="text-nowrap" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                
                <tbody>
                    @forelse ($letters as $surat)
                        <tr>
                            <td>
                                @if($surat->file_path)
                                    <a href="{{ asset('storage/' . $surat->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Dokumen</a>
                                @else
                                    <span class="badge bg-secondary">Tidak ada file</span>
                                @endif
                            </td>
                            <td>{{ $surat->nomor_urut }}</td>
                            <td><strong>{{ $surat->nomor_agenda }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($surat->tanggal_masuk)->locale('id')->translatedFormat('l, d M Y') }}</td>
                            <td>{{ $surat->pengirim }} <br> <small class="text-muted">No: {{ $surat->nomor_surat }}</small></td>
                            <td>{{ $surat->perihal }}</td>
                            <td>
                                @if($surat->disposition)
                                    <span class="badge bg-primary">{{ $surat->disposition->name }}</span>
                                @else
                                    <span class="badge bg-secondary">Belum Ditentukan</span>
                                @endif
                            </td>
                            
                            <td>
                                <a href="{{ route('surat-masuk.edit', [$surat->id, 'page' => request('page', 1)]) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                                <form action="{{ route('surat-masuk.destroy', $surat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus arsip ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger mb-1">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data surat masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div> <div class="d-flex justify-content-center mt-4">
            {{ $letters->links() }}
        </div>

    </div> </body>
</html>