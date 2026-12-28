<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran TPA - DayCare Kemenkes</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #009688, #00bfa5, #4dd0e1);
            min-height: 100vh;
            padding: 35px 20px;
        }

        .register-wrapper {
            width: 100%;
            max-width: 1450px;
            margin: auto;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        /* LEFT SIDE */
        .left-side {
            background: linear-gradient(180deg, #e8fffb, #f4fffe);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            flex-direction: column;
            padding: 45px;
            position: relative;
            overflow: hidden;
        }

        .left-side::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: rgba(0, 150, 136, 0.08);
            border-radius: 50%;
            top: -100px;
            left: -100px;
        }

        .left-side::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            background: rgba(77, 208, 225, 0.12);
            border-radius: 50%;
            bottom: -80px;
            right: -80px;
        }

        .logo-kemenkes {
            width: 110px;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }

        .illustration {
            width: 100%;
            max-width: 300px;
            position: relative;
            z-index: 2;
            margin: 20px 0;
        }

        .left-text {
            text-align: center;
            margin-top: 20px;
            position: relative;
            z-index: 2;
        }

        .left-text h3 {
            font-size: 28px;
            font-weight: 700;
            color: #00695c;
        }

        .left-text p {
            color: #687781;
            font-size: 13px;
            line-height: 1.8;
        }

        .feature-list {
            position: relative;
            z-index: 2;
            margin-top: 30px;
            width: 100%;
            max-width: 300px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
            color: #47716b;
            font-size: 12px;
        }

        .feature-item i {
            background: #d6f5ed;
            color: #009688;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        /* RIGHT SIDE */
        .right-side {
            padding: 45px 55px;
            background: #fff;
        }

        .register-title {
            font-size: 27px;
            font-weight: 700;
            color: #00695c;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #89949e;
            font-size: 13px;
            margin-bottom: 30px;
        }

        /* SECTION */
        .form-section {
            margin-bottom: 32px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 15px;
            margin-bottom: 22px;
            border-bottom: 1px solid #edf1f3;
        }

        .section-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #e4f8f3;
            color: #009688;
            font-size: 21px;
        }

        .section-heading h5 {
            font-size: 15px;
            font-weight: 700;
            color: #34434b;
            margin: 0;
        }

        .section-heading p {
            color: #98a2aa;
            font-size: 11px;
            margin: 4px 0 0;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #52616b;
            margin-bottom: 8px;
        }

        .required {
            color: #e05252;
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border-radius: 11px;
            border: 1px solid #dce5e8;
            padding: 10px 14px;
            font-size: 12px;
            color: #46545c;
        }

        textarea.form-control {
            min-height: 90px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #00a896;
            box-shadow: 0 0 0 0.15rem rgba(0, 168, 150, 0.12);
        }

        .form-control::placeholder {
            color: #b1bbc1;
        }

        .form-text {
            font-size: 10px;
            color: #9aa5ad;
        }

        /* SCREENING */
        .screening-card {
            background: #f8fbfb;
            border: 1px solid #e8efef;
            border-radius: 13px;
            padding: 17px 18px;
            margin-bottom: 14px;
        }

        .screening-question {
            font-size: 12px;
            font-weight: 600;
            color: #46545c;
            margin-bottom: 12px;
        }

        .screening-card .form-check-label {
            font-size: 12px;
            color: #697780;
        }

        .form-check-input:checked {
            background-color: #00a896;
            border-color: #00a896;
        }

        .screening-detail {
            display: none;
            margin-top: 13px;
        }

        .screening-detail.show {
            display: block;
        }

        .info-box {
            background: #eaf9f5;
            border: 1px solid #ccefe5;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 11px;
            color: #47766c;
            line-height: 1.8;
        }

        .btn-submit {
            min-height: 52px;
            border-radius: 12px;
            background: linear-gradient(to right, #00a896, #00c2a8);
            border: none;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-submit:hover {
            background: linear-gradient(to right, #009688, #00bfa5);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 168, 150, .2);
        }

        .bottom-link {
            font-size: 12px;
            color: #7b8794;
        }

        .bottom-link a {
            text-decoration: none;
            color: #009688;
            font-weight: 600;
        }

        .footer-note {
            font-size: 10px;
            color: #a0aab1;
        }

        @media(max-width: 991px) {
            body {
                padding: 15px;
            }

            .left-side {
                display: none;
            }

            .right-side {
                padding: 35px 25px;
            }
        }

        @media(max-width: 576px) {
            body {
                padding: 8px;
            }

            .register-wrapper {
                border-radius: 16px;
            }

            .right-side {
                padding: 28px 18px;
            }

            .register-title {
                font-size: 22px;
            }

            .section-heading h5 {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <div class="register-wrapper">

        <div class="row g-0">

            <!-- LEFT SIDE -->
            <div class="col-lg-4 left-side">

                <img src="{{ asset('dist/images/logo-kemenkes.png') }}" alt="Logo Kemenkes" class="logo-kemenkes">

                <img src="https://cdn-icons-png.flaticon.com/512/6195/6195699.png" alt="DayCare Illustration"
                    class="illustration">

                <div class="left-text">
                    <h3>DayCare Kemenkes</h3>
                    <p>
                        Sistem Informasi Pelayanan dan Monitoring DayCare
                        <br>
                        Kementerian Kesehatan Republik Indonesia
                    </p>
                </div>

                <div class="feature-list">
                    <div class="feature-item">
                        <i class="bi bi-person-check"></i>
                        <span>Pendaftaran penitipan anak secara online</span>
                    </div>

                    <div class="feature-item">
                        <i class="bi bi-shield-check"></i>
                        <span>Data identitas dan kesehatan anak</span>
                    </div>

                    <div class="feature-item">
                        <i class="bi bi-heart"></i>
                        <span>Pelayanan penitipan anak yang terpantau</span>
                    </div>
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="col-lg-8 right-side">

                <!-- HEADER -->
                <div class="text-center">
                    <h2 class="register-title">Pendaftaran Baru</h2>

                    <div class="subtitle">
                        Formulir Pendaftaran Penitipan Anak (TPA) Kemenkes
                        <br>
                        Silakan lengkapi seluruh data dengan benar.
                    </div>
                </div>

                <form id="formPendaftaran" action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <!-- ================================== -->
                    <!-- SECTION 1: IDENTITAS ORANG TUA -->
                    <!-- ================================== -->

                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>

                            <div>
                                <h5>Identitas Orang Tua / Wali</h5>
                                <p>Lengkapi informasi identitas dan kepegawaian orang tua atau wali.</p>
                            </div>
                        </div>

                        <div class="row g-3">

                            <!-- Nama Lengkap -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    Nama Lengkap <span class="required">*</span>
                                </label>
                                <input type="text" name="nama_orang_tua" class="form-control"
                                    placeholder="Masukkan nama lengkap" value="{{ old('nama_orang_tua') }}" required>
                            </div>

                            <!-- NIK -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    NIK <span class="required">*</span>
                                </label>
                                <input type="text" name="nik_orang_tua" class="form-control"
                                    placeholder="Masukkan 16 digit NIK" maxlength="16" minlength="16"
                                    pattern="[0-9]{16}" inputmode="numeric" value="{{ old('nik_orang_tua') }}" required>
                            </div>

                            <!-- Hubungan dengan Anak -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    Hubungan dengan Anak <span class="required">*</span>
                                </label>
                                <select name="hubungan_anak" class="form-select" required>
                                    <option value="">Pilih hubungan</option>
                                    <option value="Ayah" @selected(old('hubungan_anak') == 'Ayah')>Ayah</option>
                                    <option value="Ibu" @selected(old('hubungan_anak') == 'Ibu')>Ibu</option>
                                    <option value="Wali" @selected(old('hubungan_anak') == 'Wali')>Wali</option>
                                </select>
                            </div>

                            <!-- Status Kepegawaian -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    Status Kepegawaian <span class="required">*</span>
                                </label>
                                <select name="status_kepegawaian" id="status_kepegawaian" class="form-select" required>

                                    <option value="">Pilih status kepegawaian</option>
                                    <option value="ASN" @selected(old('status_kepegawaian') == 'ASN')>ASN</option>
                                    <option value="Non ASN" @selected(old('status_kepegawaian') == 'Non ASN')>Non ASN</option>
                                </select>
                            </div>

                            <!-- FIELD KHUSUS ASN -->
                            <div id="fieldASN" class="row g-3 mx-0 px-0 d-none">

                                {{-- UNIT UTAMA --}}
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Unit Utama <span class="text-danger">*</span>
                                    </label>

                                    <select name="unit_utama" id="unit_utama" class="form-select" required>
                                        <option value="">-- Pilih Unit Utama --</option>

                                        @foreach ($utama as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('unit_utama') == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_utama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- UNIT KERJA --}}
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Unit Kerja <span class="text-danger">*</span>
                                    </label>

                                    <select name="unit_kerja" id="unit_kerja" class="form-select" required disabled>
                                        <option value="">-- Pilih Unit Kerja --</option>
                                    </select>
                                </div>

                                <!-- NIP -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        NIP <span class="required">*</span>
                                    </label>

                                    <input type="text" name="nip" id="nip" class="form-control"
                                        placeholder="Masukkan 18 digit NIP" maxlength="18" minlength="18"
                                        pattern="[0-9]{18}" inputmode="numeric" value="{{ old('nip') }}">
                                </div>

                                <!-- Pangkat / Golongan -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Pangkat / Golongan <span class="required">*</span>
                                    </label>

                                    <select name="pangkat_golongan" id="pangkat_golongan" class="form-select">

                                        <option value="">Pilih Pangkat / Golongan</option>
                                        <option value="II/a">Pengatur Muda (II/a)</option>
                                        <option value="II/b">Pengatur Muda Tingkat I (II/b)</option>
                                        <option value="II/c">Pengatur (II/c)</option>
                                        <option value="II/d">Pengatur Tingkat I (II/d)</option>
                                        <option value="III/a">Penata Muda (III/a)</option>
                                        <option value="III/b">Penata Muda Tingkat I (III/b)</option>
                                        <option value="III/c">Penata (III/c)</option>
                                        <option value="III/d">Penata Tingkat I (III/d)</option>
                                        <option value="IV/a">Pembina (IV/a)</option>
                                        <option value="IV/b">Pembina Tingkat I (IV/b)</option>
                                        <option value="IV/c">Pembina Utama Muda (IV/c)</option>
                                        <option value="IV/d">Pembina Utama Madya (IV/d)</option>
                                        <option value="IV/e">Pembina Utama (IV/e)</option>
                                    </select>
                                </div>

                                <!-- Jabatan ASN -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Jabatan <span class="required">*</span>
                                    </label>

                                    <input type="text" name="jabatan" id="jabatan_asn" class="form-control"
                                        placeholder="Masukkan jabatan"
                                        value="{{ old('status_kepegawaian') == 'ASN' ? old('jabatan') : '' }}">
                                </div>

                            </div>

                            <!-- FIELD KHUSUS NON ASN -->
                            <div id="fieldNonASN" class="row g-3 mx-0 px-0 d-none">

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Jabatan <span class="required">*</span>
                                    </label>

                                    <input type="text" name="jabatan_non_asn" id="jabatan_non_asn"
                                        class="form-control" placeholder="Masukkan jabatan"
                                        value="{{ old('status_kepegawaian') == 'Non ASN' ? old('jabatan_non_asn') : '' }}">
                                </div>

                            </div>

                            <!-- Nomor HP -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    Nomor Handphone <span class="required">*</span>
                                </label>
                                <input type="tel" name="no_hp_orang_tua" class="form-control"
                                    placeholder="Contoh: 081234567890" value="{{ old('no_hp_orang_tua') }}" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">
                                    Email <span class="required">*</span>
                                </label>
                                <input type="email" name="email_orang_tua" class="form-control"
                                    placeholder="nama@email.com" value="{{ old('email_orang_tua') }}" required>
                            </div>

                            <!-- Alamat -->
                            <div class="col-12">
                                <label class="form-label">
                                    Alamat Domisili <span class="required">*</span>
                                </label>
                                <textarea name="alamat_orang_tua" class="form-control" placeholder="Masukkan alamat lengkap" required>{{ old('alamat_orang_tua') }}</textarea>
                            </div>

                        </div>
                    </div>



                    <!-- ================================== -->
                    <!-- SECTION 2: IDENTITAS ANAK -->
                    <!-- ================================== -->

                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-icon">
                                <i class="bi bi-emoji-smile"></i>
                            </div>

                            <div>
                                <h5>Identitas Anak</h5>
                                <p>Lengkapi informasi identitas anak yang akan dititipkan.</p>
                            </div>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">
                                    Nama Lengkap Anak <span class="required">*</span>
                                </label>
                                <input type="text" name="nama_anak" class="form-control"
                                    placeholder="Masukkan nama lengkap anak" value="{{ old('nama_anak') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    NIK Anak
                                </label>
                                <input type="text" name="nik_anak" class="form-control"
                                    placeholder="Masukkan NIK anak" value="{{ old('nik_anak') }}" maxlength="16">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Tempat Lahir <span class="required">*</span>
                                </label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    placeholder="Masukkan tempat lahir" value="{{ old('tempat_lahir') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Tanggal Lahir <span class="required">*</span>
                                </label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Jenis Kelamin <span class="required">*</span>
                                </label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="L" @selected(old('jenis_kelamin') == 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('jenis_kelamin') == 'P')>Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Golongan Darah
                                </label>
                                <select name="golongan_darah" class="form-select">
                                    <option value="">Pilih golongan darah</option>
                                    @foreach (['A', 'B', 'AB', 'O', 'Tidak Diketahui'] as $golongan)
                                        <option value="{{ $golongan }}" @selected(old('golongan_darah') == $golongan)>
                                            {{ $golongan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Berat Badan (kg)
                                </label>
                                <input type="number" name="berat_badan" class="form-control"
                                    placeholder="Contoh: 12.5" step="0.1" min="0"
                                    value="{{ old('berat_badan') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Tinggi Badan (cm)
                                </label>
                                <input type="number" name="tinggi_badan" class="form-control"
                                    placeholder="Contoh: 85" step="0.1" min="0"
                                    value="{{ old('tinggi_badan') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Anak Ke-
                                </label>
                                <input type="number" name="anak_ke" class="form-control" placeholder="Contoh: 1"
                                    min="1" value="{{ old('anak_ke') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Jumlah Saudara
                                </label>
                                <input type="number" name="jumlah_saudara" class="form-control"
                                    placeholder="Contoh: 2" min="0" value="{{ old('jumlah_saudara') }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Nama Kontak Darurat <span class="required">*</span>
                                </label>
                                <input type="text" name="nama_kontak_darurat" class="form-control"
                                    placeholder="Nama kontak darurat" value="{{ old('nama_kontak_darurat') }}"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Nomor Kontak Darurat <span class="required">*</span>
                                </label>
                                <input type="tel" name="no_kontak_darurat" class="form-control"
                                    placeholder="Nomor handphone" value="{{ old('no_kontak_darurat') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Akta Kelahiran / Kartu Keluarga
                                </label>
                                <input type="file" name="dokumen_anak" class="form-control"
                                    accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">Format PDF/JPG/PNG, maksimal 2 MB.</div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Foto Anak
                                </label>
                                <input type="file" name="foto_anak" class="form-control"
                                    accept=".jpg,.jpeg,.png">
                                <div class="form-text">Format JPG/PNG, maksimal 2 MB.</div>
                            </div>

                        </div>
                    </div>


                    <!-- ================================== -->
                    <!-- SECTION 3: SKRINING DATA ANAK -->
                    <!-- ================================== -->

                    <div class="form-section">

                        <div class="section-heading">
                            <div class="section-icon">
                                <i class="bi bi-clipboard2-pulse"></i>
                            </div>

                            <div>
                                <h5>Skrining Data Anak</h5>
                                <p>Informasi riwayat kesehatan dan kebutuhan khusus anak.</p>
                            </div>
                        </div>

                        <div class="info-box mb-4">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Mohon isi informasi berikut dengan jujur dan lengkap untuk
                            membantu petugas TPA memahami kondisi dan kebutuhan anak
                            selama mengikuti layanan penitipan.
                        </div>

                        <!-- Alergi -->
                        <div class="screening-card">
                            <div class="screening-question">
                                1. Apakah anak memiliki riwayat alergi?
                                <span class="required">*</span>
                            </div>

                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="riwayat_alergi" value="Ya" id="alergi_ya"
                                        data-target="detail_alergi" @checked(old('riwayat_alergi') == 'Ya') required>
                                    <label class="form-check-label" for="alergi_ya">Ya</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="riwayat_alergi" value="Tidak" id="alergi_tidak"
                                        data-target="detail_alergi" @checked(old('riwayat_alergi') == 'Tidak')>
                                    <label class="form-check-label" for="alergi_tidak">Tidak</label>
                                </div>
                            </div>

                            <div class="screening-detail {{ old('riwayat_alergi') == 'Ya' ? 'show' : '' }}"
                                id="detail_alergi">
                                <label class="form-label">Jelaskan jenis alergi</label>
                                <textarea name="detail_alergi" class="form-control"
                                    placeholder="Contoh: alergi susu sapi, telur, debu, atau lainnya">{{ old('detail_alergi') }}</textarea>
                            </div>
                        </div>

                        <!-- Penyakit -->
                        <div class="screening-card">
                            <div class="screening-question">
                                2. Apakah anak memiliki riwayat penyakit tertentu?
                                <span class="required">*</span>
                            </div>

                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="riwayat_penyakit" value="Ya" id="penyakit_ya"
                                        data-target="detail_penyakit" @checked(old('riwayat_penyakit') == 'Ya') required>
                                    <label class="form-check-label" for="penyakit_ya">Ya</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="riwayat_penyakit" value="Tidak" id="penyakit_tidak"
                                        data-target="detail_penyakit" @checked(old('riwayat_penyakit') == 'Tidak')>
                                    <label class="form-check-label" for="penyakit_tidak">Tidak</label>
                                </div>
                            </div>

                            <div class="screening-detail {{ old('riwayat_penyakit') == 'Ya' ? 'show' : '' }}"
                                id="detail_penyakit">
                                <label class="form-label">Jelaskan riwayat penyakit</label>
                                <textarea name="detail_penyakit" class="form-control" placeholder="Tuliskan riwayat penyakit dan informasi terkait">{{ old('detail_penyakit') }}</textarea>
                            </div>
                        </div>

                        <!-- Obat -->
                        <div class="screening-card">
                            <div class="screening-question">
                                3. Apakah anak sedang mengonsumsi obat-obatan secara rutin?
                                <span class="required">*</span>
                            </div>

                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="konsumsi_obat" value="Ya" id="obat_ya" data-target="detail_obat"
                                        @checked(old('konsumsi_obat') == 'Ya') required>
                                    <label class="form-check-label" for="obat_ya">Ya</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="konsumsi_obat" value="Tidak" id="obat_tidak"
                                        data-target="detail_obat" @checked(old('konsumsi_obat') == 'Tidak')>
                                    <label class="form-check-label" for="obat_tidak">Tidak</label>
                                </div>
                            </div>

                            <div class="screening-detail {{ old('konsumsi_obat') == 'Ya' ? 'show' : '' }}"
                                id="detail_obat">
                                <label class="form-label">Nama obat dan keterangan</label>
                                <textarea name="detail_obat" class="form-control"
                                    placeholder="Tuliskan nama obat, dosis, dan petunjuk penggunaannya">{{ old('detail_obat') }}</textarea>
                            </div>
                        </div>

                        <!-- Imunisasi -->
                        <div class="screening-card">
                            <div class="screening-question">
                                4. Bagaimana status imunisasi anak?
                                <span class="required">*</span>
                            </div>

                            <select name="status_imunisasi" class="form-select" required>
                                <option value="">Pilih status imunisasi</option>
                                <option value="Lengkap" @selected(old('status_imunisasi') == 'Lengkap')>
                                    Lengkap sesuai usia
                                </option>
                                <option value="Belum Lengkap" @selected(old('status_imunisasi') == 'Belum Lengkap')>
                                    Belum lengkap
                                </option>
                                <option value="Tidak Diketahui" @selected(old('status_imunisasi') == 'Tidak Diketahui')>
                                    Tidak diketahui
                                </option>
                            </select>
                        </div>

                        <!-- Makanan -->
                        <div class="screening-card">
                            <div class="screening-question">
                                5. Apakah anak memiliki pantangan atau kesulitan dalam mengonsumsi makanan?
                                <span class="required">*</span>
                            </div>

                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="pantangan_makanan" value="Ya" id="makanan_ya"
                                        data-target="detail_makanan" @checked(old('pantangan_makanan') == 'Ya') required>
                                    <label class="form-check-label" for="makanan_ya">Ya</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="pantangan_makanan" value="Tidak" id="makanan_tidak"
                                        data-target="detail_makanan" @checked(old('pantangan_makanan') == 'Tidak')>
                                    <label class="form-check-label" for="makanan_tidak">Tidak</label>
                                </div>
                            </div>

                            <div class="screening-detail {{ old('pantangan_makanan') == 'Ya' ? 'show' : '' }}"
                                id="detail_makanan">
                                <label class="form-label">Jelaskan pantangan atau kesulitan makan</label>
                                <textarea name="detail_makanan" class="form-control"
                                    placeholder="Contoh: tidak boleh mengonsumsi makanan tertentu, sulit makan, dan sebagainya">{{ old('detail_makanan') }}</textarea>
                            </div>
                        </div>

                        <!-- Tumbuh Kembang -->
                        <div class="screening-card">
                            <div class="screening-question">
                                6. Apakah terdapat kondisi atau kebutuhan khusus terkait tumbuh kembang anak?
                                <span class="required">*</span>
                            </div>

                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="kebutuhan_khusus" value="Ya" id="khusus_ya"
                                        data-target="detail_khusus" @checked(old('kebutuhan_khusus') == 'Ya') required>
                                    <label class="form-check-label" for="khusus_ya">Ya</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input screening-radio" type="radio"
                                        name="kebutuhan_khusus" value="Tidak" id="khusus_tidak"
                                        data-target="detail_khusus" @checked(old('kebutuhan_khusus') == 'Tidak')>
                                    <label class="form-check-label" for="khusus_tidak">Tidak</label>
                                </div>
                            </div>

                            <div class="screening-detail {{ old('kebutuhan_khusus') == 'Ya' ? 'show' : '' }}"
                                id="detail_khusus">
                                <label class="form-label">Jelaskan kondisi atau kebutuhan khusus anak</label>
                                <textarea name="detail_kebutuhan_khusus" class="form-control"
                                    placeholder="Tuliskan informasi yang perlu diketahui oleh pengasuh">{{ old('detail_kebutuhan_khusus') }}</textarea>
                            </div>
                        </div>

                        <!-- Tambahan -->
                        <div class="mb-3">
                            <label class="form-label">
                                Informasi Tambahan Mengenai Anak
                            </label>

                            <textarea name="informasi_tambahan" class="form-control"
                                placeholder="Informasi lain yang perlu diketahui pengelola TPA, misalnya kebiasaan tidur, cara menenangkan anak, dan kebutuhan sehari-hari.">{{ old('informasi_tambahan') }}</textarea>
                        </div>

                    </div>


                    <!-- PERNYATAAN -->
                    <div class="info-box mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="persetujuan_data" value="1"
                                id="persetujuan_data" required>

                            <label class="form-check-label" for="persetujuan_data">
                                Saya menyatakan bahwa seluruh informasi yang diisi
                                dalam formulir pendaftaran ini adalah benar dan dapat
                                dipertanggungjawabkan. Saya bersedia memberikan
                                informasi tambahan apabila diperlukan oleh pengelola
                                TPA Kemenkes.
                                <span class="required">*</span>
                            </label>
                        </div>
                    </div>


                    <!-- BUTTON -->
                    <div class="d-flex flex-column flex-md-row gap-3">

                        <a href="{{ route('login') }}" class="btn btn-light border w-100"
                            style="min-height:52px;border-radius:12px;font-size:13px;font-weight:600;padding-top:15px;">
                            <i class="bi bi-arrow-left me-2"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-submit w-100" id="btnSubmit">
                            <i class="bi bi-send me-2"></i>
                            Kirim Pendaftaran
                        </button>

                    </div>

                    <div class="text-center mt-4 bottom-link">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}">Login Sekarang</a>
                    </div>

                    <div class="text-center mt-4 footer-note">
                        © {{ date('Y') }} DayCare Kementerian Kesehatan Republik Indonesia
                    </div>

                </form>

            </div>

        </div>
    </div>


    <!-- SCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Tampilkan/sembunyikan detail berdasarkan pilihan Ya/Tidak
        document.querySelectorAll('.screening-radio').forEach(function(radio) {

            radio.addEventListener('change', function() {

                const targetId = this.dataset.target;
                const target = document.getElementById(targetId);

                const selected = document.querySelector(
                    'input[name="' + this.name + '"]:checked'
                );

                if (selected && selected.value === 'Ya') {
                    target.classList.add('show');
                } else {
                    target.classList.remove('show');

                    const textarea = target.querySelector('textarea');
                    if (textarea) textarea.value = '';
                }

            });

        });


        // Loading ketika form dikirim

        document.getElementById('formPendaftaran').addEventListener('submit', function(e) {

            e.preventDefault();

            const form = this;

            // =====================================
            // 1. VALIDASI FORM
            // =====================================

            if (!form.checkValidity()) {

                const invalidFields = form.querySelectorAll(':invalid');
                const firstInvalid = invalidFields[0];

                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap!',
                    html: `
                <p class="mb-1">Masih terdapat data yang wajib diisi.</p>
                <small class="text-muted">
                    Silakan lengkapi seluruh formulir sebelum melanjutkan pendaftaran.
                </small>
            `,
                    confirmButtonText: 'Lengkapi Data',
                    confirmButtonColor: '#00a896',
                    allowOutsideClick: false
                }).then(() => {

                    // Arahkan ke input yang belum diisi
                    firstInvalid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    firstInvalid.focus({
                        preventScroll: true
                    });

                });

                return;
            }


            // =====================================
            // 2. KONFIRMASI PENDAFTARAN
            // =====================================

            Swal.fire({
                icon: 'question',
                title: 'Konfirmasi Pendaftaran',
                html: `
            <p class="mb-1">Apakah data yang Anda masukkan sudah benar?</p>
            <small class="text-muted">
                Pastikan seluruh identitas orang tua, identitas anak,
                dan data skrining sudah sesuai.
            </small>
        `,
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-check-circle me-1"></i> Ya, Kirim Pendaftaran',
                cancelButtonText: 'Periksa Kembali',
                confirmButtonColor: '#00a896',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                allowOutsideClick: false
            }).then((result) => {

                if (result.isConfirmed) {

                    // =====================================
                    // 3. LOADING
                    // =====================================

                    Swal.fire({
                        title: 'Mengirim Pendaftaran...',
                        html: `
                    <div class="d-flex flex-column align-items-center">
                        <div class="spinner-border mb-3"
                            role="status"
                            style="width: 3rem; height: 3rem; color: #00a896;">
                        </div>
                        <small class="text-muted">
                            Mohon tunggu, data pendaftaran Anda sedang diproses.
                        </small>
                    </div>
                `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });

                    // Disable tombol submit
                    const button = document.getElementById('btnSubmit');

                    button.disabled = true;

                    button.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2"></span>
                Mengirim Pendaftaran...
            `;

                    // Submit form ke Laravel
                    form.submit();

                }

            });

        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const status = document.getElementById('status_kepegawaian');

            const fieldASN = document.getElementById('fieldASN');
            const fieldNonASN = document.getElementById('fieldNonASN');

            const unitUtama = document.getElementById('unit_utama');
            const unitKerja = document.getElementById('unit_kerja');

            // Data Unit Kerja dari database
            const dataUker = @json($uker);

            // Menyimpan pilihan Unit Kerja sebelumnya
            const oldUker = @json(old('unit_kerja', ''));


            // Atur field wajib dan disabled
            function setRequired(container, required) {

                container.querySelectorAll('input, select, textarea').forEach(function(el) {

                    el.required = required;
                    el.disabled = !required;

                });

            }


            // Tampilkan field sesuai status kepegawaian
            function toggleStatus() {

                fieldASN.classList.add('d-none');
                fieldNonASN.classList.add('d-none');

                setRequired(fieldASN, false);
                setRequired(fieldNonASN, false);

                if (status.value === 'ASN') {

                    fieldASN.classList.remove('d-none');
                    setRequired(fieldASN, true);

                    loadUnitKerja(unitUtama.value, oldUker);

                } else if (status.value === 'Non ASN') {

                    fieldNonASN.classList.remove('d-none');
                    setRequired(fieldNonASN, true);

                }

            }


            // Dropdown Unit Kerja berdasarkan Unit Utama
            function loadUnitKerja(utamaId, selectedUker = '') {

                unitKerja.innerHTML = '<option value="">-- Pilih Unit Kerja --</option>';

                if (!utamaId) {

                    unitKerja.disabled = true;
                    return;

                }

                // Filter Unit Kerja berdasarkan ID Unit Utama
                const filteredUker = dataUker.filter(function(item) {

                    return String(item.utama_id) === String(utamaId);

                });

                filteredUker.forEach(function(item) {

                    const option = document.createElement('option');

                    option.value = item.id;
                    option.textContent = item.nama_uker;

                    if (String(item.id) === String(selectedUker)) {
                        option.selected = true;
                    }

                    unitKerja.appendChild(option);

                });

                unitKerja.disabled = filteredUker.length === 0;

            }


            // Event perubahan status kepegawaian
            status.addEventListener('change', function() {

                // Reset pilihan Unit Kerja saat status berubah
                if (status.value !== 'ASN') {
                    unitKerja.innerHTML = '<option value="">-- Pilih Unit Kerja --</option>';
                }

                toggleStatus();

            });


            // Event perubahan Unit Utama
            unitUtama.addEventListener('change', function() {

                // Reset pilihan lama saat Unit Utama berubah
                loadUnitKerja(this.value);

            });


            // Inisialisasi saat halaman pertama kali dibuka
            toggleStatus();

        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: @json(session('error')),
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

</body>

</html>
