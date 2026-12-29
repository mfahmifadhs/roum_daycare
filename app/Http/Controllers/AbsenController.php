<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use App\Models\Anak;
use App\Models\Penalti;
use App\Models\Peserta;
use App\Models\Jadwal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;

class AbsenController extends Controller
{
    public function index(Request $request)
    {
        $auth = auth()->user();

        $query = Absen::query();

        // DEFAULT FILTER
        // Jika parameter bulan tidak dikirim, gunakan bulan sekarang.
        // Jika parameter bulan dikirim tetapi kosong, tampilkan semua bulan.
        $bulan = $request->query->has('bulan')
            ? $request->input('bulan')
            : now()->month;

        $tahun = $request->query->has('tahun')
            ? $request->input('tahun')
            : now()->year;

        // FILTER BULAN
        if ($bulan !== null && $bulan !== '') {
            $query->whereMonth('tanggal', $bulan);
        }

        // FILTER TAHUN
        if ($tahun !== null && $tahun !== '') {
            $query->whereYear('tanggal', $tahun);
        }

        // FILTER ANAK
        $query->where('anak_id', $auth->anak->id);

        // RELASI
        $query->with('anak.user');

        // SORTING
        if ($request->sort == 'terlama') {
            $query->orderBy('tanggal', 'asc');
        } else {
            $query->orderBy('tanggal', 'desc');
        }

        $absen = $query->paginate(10)->withQueryString();

        return view('pages.users.absen', compact(
            'absen',
            'bulan',
            'tahun'
        ));
    }

    public function home(Request $request)
    {
        $dataAbsen = Absen::with('anak.user')
            ->whereDate('check_in', Carbon::today())
            ->latest()
            ->get();

        return view('absen', compact('dataAbsen'));
    }

    public function store(Request $request)
    {
        $kode       = $request->kode;
        $tanggal    = Carbon::today()->toDateString();
        $anak       = Anak::where('kode', $kode)->first();

        if (!$anak) {
            return back()->with(
                'error',
                'Peserta tidak ditemukan'
            );
        }

        $jadwal     = Jadwal::whereDate('tanggal', $tanggal)->first();
        $peserta    = Peserta::where('jadwal_id', $jadwal->id)->where('anak_id', $anak->id)->first();


        if (!$anak) {
            return back()->with(
                'error',
                'Kode member tidak ditemukan'
            );
        }

        if (
            $anak->tanggal_pinalti &&
            now()->lt($anak->tanggal_pinalti)
        ) {

            return back()->with(
                'error',
                'Peserta sedang terkena pinalti'
            );
        }
        // $peserta = Peserta::where('jadwal_id', $jadwalHariIni->id)->first();

        $cekAbsen = Absen::where('tanggal', today())->where('anak_id', $anak->id)->first();

        // if ($cekAbsen->status === 'false') {
        //     return back()->with(
        //         'error',
        //         'Peserta tidak hadir'
        //     );
        // }

        // CEK KEHADIRAN
        if (!$cekAbsen) {
            $absenId = Absen::withTrashed()->count() + 1;
            Absen::firstOrCreate(
                [
                    'id'       => $absenId,
                    'anak_id'  => $anak->id,
                    'paket_id' => $anak->paket_id,
                    'tanggal'  => today(),
                    'check_in' => now()
                ],

                [
                    'status' => 'true'
                ]

            );

            if (now()->gt(today()->setTime(8, 0))) {

                Absen::where('id', $absenId)->update([
                    'status_checkin' => 'terlambat'
                ]);
            }

            if ($peserta && !$peserta->waktu_masuk) {
                Peserta::where('id', $peserta->id)->update([
                    'tanggal' => now(),
                    'waktu_masuk' => now(),
                    'status'    => 'true'
                ]);
            }

            return back()->with(
                'success',
                $anak->nama . ' check in berhasil'
            );
        }


        // CHECK OUT
        if (now()->gte(today()->setTime(8, 10))) {
            if ($cekAbsen->check_in && !$cekAbsen->check_out) {

                Absen::where('id', $cekAbsen->id)->update([
                    'check_out' => now()
                ]);

                Absen::where('id', $cekAbsen->id)->update([
                    'status_checkout' => 'terlambat'
                ]);

                // KHUSUS REGULER
                if ($anak->paket_id == 1) {
                    $penalti = new Penalti();
                    $penalti->id = Penalti::withTrashed()->count() + 1;
                    $penalti->absen_id = $cekAbsen->id;
                    $penalti->anak_id = $cekAbsen->anak_id;
                    $penalti->tanggal_mulai = now();
                    $penalti->tanggal_selesai = now()->addDay();
                    $penalti->alasan = 'terlambat pengambilan';
                    $penalti->save();
                }


                if ($peserta && !$peserta->waktu_keluar) {
                    Peserta::where('id', $peserta->id)->update([
                        'waktu_keluar' => now()
                    ]);
                }

                return back()->with(
                    'success',
                    $anak->nama . ' check out berhasil'
                );
            } else {
                return back()->with(
                    'error',
                    'Absen masuk tidak ditemukan'
                );
            }
        } else {
            return back()->with(
                'error',
                'Belum waktunya check out'
            );
        }
    }

    public function update(Request $request)
    {
        $anak = auth()->user()->anak;

        if (!$anak) {
            return back()->with('error', 'Data anak tidak ditemukan.');
        }

        $tanggal = Carbon::today()->toDateString();
        $jamSekarang = Carbon::now()->format('H:i:s');

        try {
            DB::transaction(function () use ($request, $anak, $tanggal, $jamSekarang) {

                $absen = Absen::where('anak_id', $anak->id)
                    ->where('tanggal', $tanggal)
                    ->lockForUpdate()
                    ->first();

                // ==========================================
                // LAPORAN TIDAK HADIR
                // ==========================================
                if ($request->jenis_laporan === 'tidak_hadir') {

                    if ($absen && $absen->check_in) {
                        throw new \Exception('Anak sudah melakukan check-in.');
                    }

                    if ($absen && $absen->status_checkin === false) {
                        throw new \Exception('Laporan ketidakhadiran sudah pernah dikirim.');
                    }

                    if (!$absen) {
                        $absen = new Absen();
                        $absen->id = Absen::withTrashed()->count() + 1;
                        $absen->anak_id = $anak->id;
                        $absen->tanggal = $tanggal;
                    }

                    $absen->status_checkin  = 'false';
                    $absen->status_checkout = 'false';
                    $absen->paket_id        = $anak->paket_id;
                    $absen->keterangan      = $request->keterangan;
                    $absen->status          = 'false';
                    $absen->save();

                    $jadwal     = Jadwal::whereDate('tanggal', $tanggal)->first();
                    $peserta    = Peserta::where('jadwal_id', $jadwal->id)->where('anak_id', $anak->id)->first();
                    Peserta::where('id', $peserta->id)->update([
                        'keterangan' => $request->keterangan,
                        'status'     => 'false'
                    ]);
                }

                // ==========================================
                // LAPORAN PULANG LEBIH AWAL
                // ==========================================
                if ($request->jenis_laporan === 'pulang_cepat') {

                    if (!$absen || !$absen->check_in) {
                        throw new \Exception('Anak belum melakukan check-in.');
                    }

                    if ($absen->check_out) {
                        throw new \Exception('Anak sudah melakukan check-out.');
                    }

                    $absen->check_out        = Carbon::today()->setTimeFromTimeString($request->perkiraan_waktu_jemput)->format('Y-m-d H:i:s');
                    $absen->status_checkout  = 'false';
                    $absen->keterangan       = $request->keterangan;
                    $absen->status           = 'false';
                    $absen->save();

                    $jadwal     = Jadwal::whereDate('tanggal', $tanggal)->first();
                    $peserta    = Peserta::where('jadwal_id', $jadwal->id)->where('anak_id', $anak->id)->first();
                    Peserta::where('id', $peserta->id)->update([
                        'keterangan'   => $request->keterangan,
                        'waktu_keluar' => Carbon::today()->setTimeFromTimeString($request->perkiraan_waktu_jemput)->format('Y-m-d H:i:s'),
                        'status'       => 'false'
                    ]);
                }
            });

            return redirect()->back()->with(
                'success',
                'Laporan kehadiran anak berhasil disimpan.'
            );
        } catch (\Throwable $e) {

            report($e);

            return back()->with('error', $e->getMessage());
        }
    }
}
