@extends('pages.app')

@section('content')
<div class="pc-container">
    <div class="pc-content">

        {{-- PAGE HEADER --}}
        <div class="page-header mb-4">
            <div class="page-block">
                <div class="row align-items-center">

                    <div class="col-md-8">

                        <h3 class="mb-1 fw-bold">
                            Detail Data Anak
                        </h3>

                        <p class="text-muted mb-0">
                            Informasi anak, skrining dan riwayat penitipan
                        </p>

                    </div>

                </div>
            </div>
        </div>

        <div class="row">

            {{-- LEFT --}}
            <div class="col-lg-4">

                {{-- DATA ANAK --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-body text-center">

                        @if ($anak->foto)

                        <img src="{{ asset('storage/' . $anak->foto) }}"
                            class="rounded-circle border mb-3"
                            width="120"
                            height="120"
                            style="object-fit:cover;">

                        @else

                        <div class="rounded-circle bg-light-success d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width:120px;height:120px;">

                            <i class="ti ti-user text-success"
                                style="font-size:50px;"></i>

                        </div>

                        @endif

                        <h4 class="fw-bold mb-1">
                            {{ $anak->nama }}
                        </h4>

                        <p class="text-muted mb-4">
                            {{ $anak->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </p>

                        <div class="text-start d-flex flex-column gap-4">

                            <div>

                                <small class="text-muted d-block">
                                    Tempat, Tanggal Lahir
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->tempat_lahir }},
                                    {{ \Carbon\Carbon::parse($anak->tanggal_lahir)->translatedFormat('d F Y') }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Golongan Darah
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->golongan_darah ?? '-' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Orang Tua
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->user->nama ?? '-' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Unit Kerja
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->user->uker->nama_uker ?? '-' }}
                                </span>

                            </div>

                            <div>
                                <small class="text-muted d-block">
                                    Laporan
                                </small>

                                <span class="fw-semibold">
                                    <a href="javascript:void(0)"
                                        class="text-decoration-none"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalLaporanBulanan">
                                        <i class="ti ti-calendar-month me-1"></i>
                                        Laporan Bulanan
                                    </a>
                                </span>
                            </div>



                        </div>

                    </div>

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="col-lg-8">

                {{-- SKRINING --}}
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-0 pt-4">

                        <h5 class="fw-bold mb-1">
                            Skrining Anak
                        </h5>

                        <p class="text-muted small mb-0">
                            Data kesehatan dan kebutuhan khusus
                        </p>

                    </div>

                    <div class="card-body">

                        @if ($anak->skrining)

                        <div class="d-flex flex-column gap-3">

                            <div>

                                <small class="text-muted d-block">
                                    Berat Badan
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->berat_badan }} Kg
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Tinggi Badan
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->tinggi_badan }} Cm
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Alergi
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->alergi ?? '-' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Riwayat Penyakit
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->riwayat_penyakit ?? '-' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Kebutuhan Khusus
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->kebutuhan_khusus ?? '-' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Konsumsi Obat
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->konsumsi_obat ?? '-' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Riwayat Rawat Inap
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->riwayat_rawat_inap ?? '-' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Imunisasi Dasar
                                </small>

                                <span class="badge bg-{{ $anak->skrining->imunisasi_dasar == 'true' ? 'success' : 'danger' }}">
                                    {{ $anak->skrining->imunisasi_dasar == 'true' ? 'Sudah' : 'Belum' }}
                                </span>

                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    Catatan Orang Tua
                                </small>

                                <span class="fw-semibold">
                                    {{ $anak->skrining->catatan_orang_tua ?? '-' }}
                                </span>

                            </div>

                        </div>

                        @else

                        <div class="text-center py-4 text-muted">

                            <i class="ti ti-stethoscope fs-1 d-block mb-2"></i>

                            Belum ada data skrining

                        </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>


<div class="modal fade" id="modalLaporanBulanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold">
                        <i class="ti ti-file-description text-success me-2"></i>
                        Laporan Bulanan
                    </h5>
                    <small class="text-muted">
                        Pilih periode laporan anak yang ingin dicetak.
                    </small>
                </div>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>
            </div>

            <div class="modal-body p-4">

                <form action="{{ route('laporan.bulanan', $anak->id) }}"
                    method="GET"
                    target="_blank">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Pilih Bulan
                        </label>

                        <select name="bulan" class="form-select rounded-3" required>
                            @foreach (range(1, 12) as $bulan)
                            <option value="{{ $bulan }}"
                                {{ $bulan == now()->month ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Pilih Tahun
                        </label>

                        <select name="tahun" class="form-select rounded-3" required>
                            @for ($tahun = now()->year; $tahun >= now()->year - 5; $tahun--)
                            <option value="{{ $tahun }}"
                                {{ $tahun == now()->year ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                            @endfor
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button"
                            class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                            class="btn btn-success rounded-pill px-4">
                            <i class="ti ti-printer me-1"></i>
                            Cetak Laporan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>



@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.49.1/apexcharts.min.js"></script>
<script>
    $('#filterKehadiran, #filterPenilaian').on('change', function() {

        let kehadiran = $('#filterKehadiran').val();
        let penilaian = $('#filterPenilaian').val();

        let visible = 0;

        $('.riwayat-item').each(function() {

            let dataKehadiran = $(this).data('kehadiran');
            let dataPenilaian = $(this).data('penilaian');

            let matchKehadiran = !kehadiran || dataKehadiran == kehadiran;

            let matchPenilaian = !penilaian || dataPenilaian == penilaian;

            if (matchKehadiran && matchPenilaian) {

                $(this).show();
                visible++;

            } else {

                $(this).hide();

            }

        });

        if (visible == 0) {

            $('#emptyRiwayat').removeClass('d-none');

        } else {

            $('#emptyRiwayat').addClass('d-none');

        }

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.progress-bar[data-width]').forEach(function(bar) {
            let width = parseInt(bar.dataset.width, 10) || 0;

            width = Math.min(100, Math.max(0, width));

            bar.style.width = width + '%';
        });
    });
</script>
@endsection
@endsection
