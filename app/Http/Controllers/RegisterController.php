<?php

namespace App\Http\Controllers;

use App\Models\Uker;
use App\Models\User;
use App\Models\Utama;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function index()
    {
        $utama = Utama::orderBy('nama_utama')->get();
        $uker  = Uker::orderBy('nama_uker')->get();
        return view('register', compact('utama', 'uker'));
    }

    public function store(Request $request)
    {
        dd($request->all());
        /*
        |--------------------------------------------------------------------------
        | VALIDASI DASAR ORANG TUA / WALI
        |--------------------------------------------------------------------------
        */

        $rules = [
            'nama_orang_tua' => [
                'required',
                'string',
                'max:150',
            ],

            'nik_orang_tua' => [
                'required',
                'digits:16',
            ],

            'hubungan' => [
                'required',
                Rule::in(['Ayah', 'Ibu', 'Wali']),
            ],

            'status_kepegawaian' => [
                'required',
                Rule::in(['ASN', 'Non ASN']),
            ],

            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            /*
            |--------------------------------------------------------------------------
            | VALIDASI IDENTITAS ANAK
            |--------------------------------------------------------------------------
            */

            'nama_anak' => [
                'required',
                'string',
                'max:150',
            ],

            'nik_anak' => [
                'nullable',
                'digits:16',
            ],

            'tempat_lahir' => [
                'required',
                'string',
                'max:100',
            ],

            'tanggal_lahir' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            'golongan_darah' => [
                'nullable',
                Rule::in(['A', 'B', 'AB', 'O', 'Tidak Tahu']),
            ],

            'berat_badan' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'tinggi_badan' => [
                'nullable',
                'numeric',
                'min:0',
                'max:200',
            ],

            'anak_ke' => [
                'nullable',
                'integer',
                'min:1',
                'max:20',
            ],

            'jumlah_saudara' => [
                'nullable',
                'integer',
                'min:0',
                'max:20',
            ],

            'kontak_darurat' => [
                'required',
                'string',
                'max:20',
            ],

            /*
            |--------------------------------------------------------------------------
            | VALIDASI SKRINING KESEHATAN
            |--------------------------------------------------------------------------
            */

            'riwayat_alergi' => [
                'required',
                Rule::in(['Ya', 'Tidak']),
            ],

            'detail_alergi' => [
                'nullable',
                'required_if:riwayat_alergi,Ya',
                'string',
                'max:1000',
            ],

            'riwayat_penyakit' => [
                'required',
                Rule::in(['Ya', 'Tidak']),
            ],

            'detail_penyakit' => [
                'nullable',
                'required_if:riwayat_penyakit,Ya',
                'string',
                'max:1000',
            ],

            'obat_rutin' => [
                'required',
                Rule::in(['Ya', 'Tidak']),
            ],

            'detail_obat' => [
                'nullable',
                'required_if:obat_rutin,Ya',
                'string',
                'max:1000',
            ],

            'imunisasi' => [
                'required',
                Rule::in(['Lengkap', 'Belum Lengkap', 'Tidak Tahu']),
            ],

            'pantangan_makanan' => [
                'required',
                Rule::in(['Ya', 'Tidak']),
            ],

            'detail_pantangan' => [
                'nullable',
                'required_if:pantangan_makanan,Ya',
                'string',
                'max:1000',
            ],

            'kebutuhan_khusus' => [
                'required',
                Rule::in(['Ya', 'Tidak']),
            ],

            'detail_kebutuhan' => [
                'nullable',
                'required_if:kebutuhan_khusus,Ya',
                'string',
                'max:1000',
            ],

            'informasi_tambahan' => [
                'nullable',
                'string',
                'max:2000',
            ],

            /*
            |--------------------------------------------------------------------------
            | UPLOAD DOKUMEN
            |--------------------------------------------------------------------------
            */

            'dokumen_anak' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],

            'foto_anak' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'persetujuan' => [
                'accepted',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KHUSUS ASN
        |--------------------------------------------------------------------------
        */

        if ($request->status_kepegawaian === 'ASN') {

            $rules['unit_utama'] = [
                'required',
                'exists:utama,id',
            ];

            $rules['unit_kerja'] = [
                'required',
                'exists:uker,id',
            ];

            $rules['pangkat_golongan'] = [
                'required',
                'string',
                'max:50',
            ];

            $rules['jabatan'] = [
                'required',
                'string',
                'max:150',
            ];

            $rules['nip'] = [
                'required',
                'digits:18',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KHUSUS NON ASN
        |--------------------------------------------------------------------------
        */

        if ($request->status_kepegawaian === 'Non ASN') {

            $rules['jabatan_non_asn'] = [
                'required',
                'string',
                'max:150',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | EKSEKUSI VALIDASI
        |--------------------------------------------------------------------------
        */

        $messages = [
            'required' => ':attribute wajib diisi.',
            'digits' => ':attribute harus terdiri dari :digits digit.',
            'email' => 'Format email tidak valid.',
            'exists' => 'Pilihan :attribute tidak ditemukan.',
            'required_if' => ':attribute wajib diisi.',
            'accepted' => 'Anda harus menyetujui pernyataan pendaftaran.',
            'mimes' => 'Format file :attribute tidak sesuai.',
            'max.file' => 'Ukuran file maksimal 2 MB.',
            'before_or_equal' => ':attribute tidak boleh melebihi hari ini.',
        ];

        $attributes = [
            'nama_orang_tua' => 'Nama orang tua/wali',
            'nik_orang_tua' => 'NIK orang tua/wali',
            'status_kepegawaian' => 'Status kepegawaian',
            'unit_utama' => 'Unit utama',
            'unit_kerja' => 'Unit kerja',
            'pangkat_golongan' => 'Pangkat/golongan',
            'jabatan' => 'Jabatan',
            'jabatan_non_asn' => 'Jabatan',
            'nip' => 'NIP',
            'nama_anak' => 'Nama anak',
            'nik_anak' => 'NIK anak',
            'tanggal_lahir' => 'Tanggal lahir',
            'dokumen_anak' => 'Dokumen anak',
            'foto_anak' => 'Foto anak',
        ];

        $validated = $request->validate(
            $rules,
            $messages,
            $attributes
        );

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KESESUAIAN UNIT KERJA DENGAN UNIT UTAMA
        |--------------------------------------------------------------------------
        */

        if ($request->status_kepegawaian === 'ASN') {

            $unitKerjaValid = Uker::where('id', $request->unit_kerja)
                ->where('utama_id', $request->unit_utama)
                ->exists();

            if (!$unitKerjaValid) {
                throw ValidationException::withMessages([
                    'unit_kerja' => 'Unit kerja tidak sesuai dengan unit utama yang dipilih.',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PENYIMPANAN DATA
        |--------------------------------------------------------------------------
        */

        $dokumenPath = null;
        $fotoPath = null;

        try {

            DB::beginTransaction();

            if ($request->hasFile('dokumen_anak')) {
                $dokumenPath = $request->file('dokumen_anak')
                    ->store('pendaftaran/dokumen', 'public');
            }

            if ($request->hasFile('foto_anak')) {
                $fotoPath = $request->file('foto_anak')
                    ->store('pendaftaran/foto', 'public');
            }

            // Hilangkan field yang tidak digunakan sesuai status pegawai
            if ($request->status_kepegawaian === 'ASN') {
                $validated['jabatan_non_asn'] = null;
            } else {
                $validated['unit_utama'] = null;
                $validated['unit_kerja'] = null;
                $validated['pangkat_golongan'] = null;
                $validated['jabatan'] = null;
                $validated['nip'] = null;
            }

            unset($validated['persetujuan']);

            $validated['dokumen_anak'] = $dokumenPath;
            $validated['foto_anak'] = $fotoPath;

            Pendaftaran::create($validated);

            DB::commit();

            return redirect()
                ->route('login')
                ->with('success', 'Pendaftaran berhasil dikirim. Silakan menunggu proses verifikasi.');
        } catch (\Throwable $e) {

            DB::rollBack();

            if ($dokumenPath) {
                Storage::disk('public')->delete($dokumenPath);
            }

            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba kembali.');
        }
    }

    public function checkNip(Request $request)
    {
        $exists = User::where('nip', $request->nip)
            ->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }
}
