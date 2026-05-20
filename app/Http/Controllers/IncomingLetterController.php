<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\IncomingLetter;
    use App\Models\Disposition;
    use Illuminate\Support\Facades\Storage;

    class IncomingLetterController extends Controller
    {
        /**
         * Display a listing of the resource.
         */
        public function index(Request $request)
        {
            $keyword = $request->input('search');
            
            // Menangkap parameter klik dari URL (default-nya urut berdasarkan data terbaru)
            $sort = $request->input('sort', 'created_at'); 
            $direction = $request->input('direction', 'desc');

            // 1. Siapkan pondasi query dengan LEFT JOIN agar bisa membaca nama jabatan
            $query = IncomingLetter::query()
                        ->select('incoming_letters.*') // Wajib agar ID surat tidak tertimpa ID jabatan
                        ->leftJoin('dispositions', 'incoming_letters.disposition_id', '=', 'dispositions.id')
                        ->with('disposition');

            // 2. Logika Pencarian (Search)
            if ($keyword) {
                $query->where(function($q) use ($keyword) {
                    // Tambahkan awalan 'incoming_letters.' agar database tidak kebingungan
                    $q->where('incoming_letters.perihal', 'like', "%" . $keyword . "%")
                    ->orWhere('incoming_letters.pengirim', 'like', "%" . $keyword . "%")
                    ->orWhere('incoming_letters.nomor_surat', 'like', "%" . $keyword . "%")
                    ->orWhere('incoming_letters.nomor_agenda', 'like', "%" . $keyword . "%");
                });
            }

            // 3. Logika Pengurutan (Sorting)
            if ($sort === 'disposisi') {
                // Mengurutkan khusus untuk kolom relasi
                $query->orderBy('dispositions.name', $direction);
            } else {
                // Validasi kolom untuk mencegah serangan SQL Injection dari URL
                $allowedSorts = ['nomor_urut', 'nomor_agenda', 'tanggal_masuk', 'pengirim', 'created_at'];
                if (in_array($sort, $allowedSorts)) {
                    $query->orderBy("incoming_letters.{$sort}", $direction);
                } else {
                    $query->orderBy('incoming_letters.created_at', 'desc');
                }
            }

            // 4. Eksekusi paginasi (tetap menyertakan query string agar sort & search tidak hilang saat pindah halaman)
            $letters = $query->paginate(10)->withQueryString();
            
            return view('incoming_letters.index', compact('letters'));
        }

        /**
         * Show the form for creating a new resource.
         */
        public function create()
        {
            //
            $dispositions = Disposition::all(); // Ambil semua data jabatan untuk dropdown
            return view('incoming_letters.create', compact('dispositions'));
        }

        /**
         * Store a newly created resource in storage.
         */
        public function store(Request $request)
            {
            $validatedData = $request->validate([
                'tanggal_surat' => 'required|date',
                'nomor_surat'   => 'required|string',
                'jenis_surat'   => 'required|in:Internal,Eksternal',
                'pengirim'      => 'required|string',
                'perihal'       => 'required|string',
                'disposition_id'=> 'nullable|exists:dispositions,id',
                'file_surat'    => 'nullable|file|mimes:pdf,jpg,png|max:2048', // Validasi file
            ]);

            if ($request->hasFile('file_surat')) {
                $validatedData['file_path'] = $request->file('file_surat')->store('arsip_surat', 'public');
            }
            unset($validatedData['file_surat']);

            IncomingLetter::create($validatedData);
            return redirect()->route('surat-masuk.index')->with('success', 'Arsip dan dokumen berhasil disimpan.');
            }

        /**
         * Display the specified resource.
         */
        public function show(string $id)
        {
            //
        }

        /**
         * Show the form for editing the specified resource.
         */
        public function edit(string $id)
        {
            $letter = IncomingLetter::findOrFail($id);
            $dispositions = Disposition::all();
            
            // Fungsi edit tetap sama, request() otomatis membaca parameter 'page' dari URL untuk diteruskan ke View
            return view('incoming_letters.edit', compact('letter', 'dispositions'));
        }

        /**
         * Update the specified resource in storage.
         */
        public function update(Request $request, string $id)
        {
        $validatedData = $request->validate([
                'tanggal_surat' => 'required|date',
                'nomor_surat'   => 'required|string|max:255',
                'jenis_surat'   => 'required|in:Internal,Eksternal',
                'pengirim'      => 'required|string|max:255',
                'perihal'       => 'required|string',
                'disposition_id'=> 'nullable|exists:dispositions,id',
                'file_surat'    => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            ]);

            $letter = IncomingLetter::findOrFail($id);

            if ($request->hasFile('file_surat')) {
                if ($letter->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($letter->file_path)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($letter->file_path);
                }
                $validatedData['file_path'] = $request->file('file_surat')->store('arsip_surat', 'public');
            }

            unset($validatedData['file_surat']);
            $letter->update($validatedData);

            // --- PERUBAHAN DI SINI ---
            // Tangkap nomor halaman yang dititipkan dari form hidden input tadi (jika tidak ada, default ke halaman 1)
            $targetPage = $request->input('page', 1);

            // Alihkan user kembali ke halaman indeks dengan menyertakan parameter halaman asal
            return redirect()->route('surat-masuk.index', ['page' => $targetPage])
                            ->with('success', 'Data arsip berhasil diperbarui.');
        }

        /**
         * Remove the specified resource from storage.
         */
        public function destroy(string $id)
        {
            $letter = IncomingLetter::findOrFail($id);
            if ($letter->file_path && Storage::disk('public')->exists($letter->file_path)) {
                Storage::disk('public')->delete($letter->file_path);
            }
            $letter->delete();
            return redirect()->route('surat-masuk.index')->with('success', 'Arsip dihapus permanen.');
            }
    }
