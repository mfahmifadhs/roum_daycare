@extends('pages.app')

@section('content')
<div class="pc-container">
    <div class="pc-content">

        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h3 class="mb-1">Daftar Kehadiran</h3>
                        <p class="text-muted mb-0">
                            Kelola data kehadiran anak
                        </p>
                    </div>

                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <button class="btn btn-success rounded-pill px-4 shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#modalTambahJadwal">
                            <i class="ti ti-plus me-1"></i>
                            Tambah Kehadiran
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('u.absen') }}">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Bulan</label>

                            <select class="form-select" name="bulan" onchange="this.form.submit()">

                                <option value="" {{ $bulan === null || $bulan === '' ? 'selected' : '' }}>
                                    Semua Bulan
                                </option>

                                @foreach(range(1, 12) as $itemBulan)
                                <option
                                    value="{{ $itemBulan }}"
                                    {{ (string) $bulan === (string) $itemBulan ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($itemBulan)->locale('id')->translatedFormat('F') }}
                                </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- FILTER TAHUN -->
                        <div class="col-md-4">
                            <label class="form-label">Tahun</label>

                            <select class="form-select" name="tahun" onchange="this.form.submit()">
                                @foreach(range(2024, now()->year + 1) as $tahun)
                                <option
                                    value="{{ $tahun }}"
                                    {{ (string) request('tahun', now()->year) === (string) $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- SORTING -->
                        <div class="col-md-4">

                            <label class="form-label">
                                Sorting
                            </label>

                            <select
                                class="form-select"
                                name="sort" onchange="this.form.submit()">

                                <option value="terbaru"
                                    {{ request('sort') == 'terbaru' ? 'selected' : '' }}>

                                    Terbaru

                                </option>

                                <option value="terlama"
                                    {{ request('sort') == 'terlama' ? 'selected' : '' }}>

                                    Terlama

                                </option>

                            </select>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        <!-- Table -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th class="ps-4">Tanggal</th>
                                <th class="text-center">Waktu Masuk</th>
                                <th class="text-center">Waktu Keluar</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Laporan</th>
                            </tr>
                        </thead>

                        <tbody id="jadwalTable">

                            <!-- Jadwal 1 -->
                            @foreach ($absen as $data)
                            <tr>
                                <td>{{ $loop->iteration + ($absen->currentPage() - 1) * $absen->perPage() }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($data->tanggal)->locale('id')->isoFormat('dddd') }} <br>
                                    {{ \Carbon\Carbon::parse($data->tanggal)->locale('id')->isoFormat('DD-MM-Y') }}
                                </td>
                                <td class="text-center">
                                    @if ($data->status_checkin == 'true')
                                    <span class="badge bg-success text-xs">Hadir</span>
                                    @elseif ($data->status_checkin == 'terlambat')
                                    <span class="badge bg-warning text-xs">Terlambat</span>
                                    @endif <br>

                                    {{ \Carbon\Carbon::parse($data->check_in)->locale('id')->isoFormat('HH:mm') }}
                                </td>
                                <td class="text-center">
                                    @if ($data->status_checkout == 'true')
                                    <span class="badge bg-success text-xs">Hadir</span>
                                    @elseif ($data->status_checkout == 'terlambat')
                                    <span class="badge bg-warning text-xs">Terlambat</span>
                                    @endif <br>

                                    {{ \Carbon\Carbon::parse($data->check_out)->locale('id')->isoFormat('HH:mm') }}
                                </td>
                                <td class="text-center">
                                    @if (Auth::user()->anak->peserta->where('tanggal', $data->tanggal)->first()->keterangan)
                                    <span class="badge bg-success">Hadir</span>
                                    @else
                                    <span class="badge bg-danger">Tidak Hadir</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($data->anak->laporan->where('tanggal', $data->tanggal)->count() > 0)
                                    <a href="{{ route('laporan.detail', $data->anak->laporan->where('tanggal', $data->tanggal)->first()->id) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill">
                                        <i class="ti ti-file-text me-1"></i>
                                        Lihat Laporan
                                    </a>
                                    @else
                                    <span class="text-muted">Tidak ada laporan</span>
                                    @endif
                                </td>

                            </tr>
                            @endforeach

                        </tbody>

                    </table>

                    <form
                        id="formDelete"
                        method="POST"
                        style="display:none;">

                        @csrf

                    </form>

                </div>

            </div>

            <!-- Pagination -->
            <div class="card-footer bg-white border-0">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <!-- INFO -->
                    <small class="text-muted">

                        Menampilkan
                        {{ $absen->firstItem() }}
                        sampai
                        {{ $absen->lastItem() }}

                        dari
                        {{ $absen->total() }}
                        data

                    </small>

                    <!-- PAGINATION -->
                    <nav>

                        {{ $absen->links('pagination::bootstrap-5') }}

                    </nav>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection
