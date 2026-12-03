@extends('layout.tampilancasis')

@section('content')

@include('layout.alert')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Beranda Calon Siswa</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Beranda</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Pengumuman -->
                @if(isset($tahunajar))
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card card-warning card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-bullhorn mr-2"></i>Pengumuman</h3>
                        </div>
                        <div class="card-body">
                            <h4 class="welcome-message">Selamat Datang, <strong>{{ Auth::user()->name }}</strong>!</h4>
                            <ul class="list-group list-group-flush custom-list">
                                <li class="list-group-item"><i class="fas fa-calendar-alt mr-2 text-primary"></i>Tahun Ajaran: <strong>{{$tahunajar->tahun_ajar}}</strong></li>
                                <li class="list-group-item"><i class="fas fa-hourglass-start mr-2 text-success"></i>Pendaftaran Dimulai: <strong>{{ \Carbon\Carbon::parse($tahunajar->mulai_pendaftaran)->format('d-m-Y') }}</strong></li>
                                <li class="list-group-item"><i class="fas fa-hourglass-end mr-2 text-danger"></i>Pendaftaran Berakhir: <strong>{{ \Carbon\Carbon::parse($tahunajar->batas_pendaftaran)->format('d-m-Y') }}</strong></li>
                                <li class="list-group-item"><i class="fas fa-clock mr-2 text-warning"></i>Tanggal Seleksi: <strong>{{ \Carbon\Carbon::parse($tahunajar->tgl_seleksi)->format('d-m-Y') }} Pukul 08:00-10:00 WIB</strong></li>
                                <li class="list-group-item"><i class="fas fa-info-circle mr-2 text-info"></i>Status Pendaftaran: <strong>{{$tahunajar->status}}</strong></li>
                                <li class="list-group-item"><i class="fas fa-users mr-2 text-secondary"></i>Kuota Pendaftar: <strong>{{$tahunajar->kuota}}</strong></li>
                            </ul>
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle mr-2"></i>Hasil Seleksi dapat diunduh setelah menyelesaikan semua TAHAP.
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Alur Pendaftaran -->
                <div class="col-lg-6 col-md-12 mb-4">
                    <div class="card card-primary card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-road mr-2"></i>Alur Pendaftaran</h3>
                        </div>
                        <div class="card-body">
                            <ul class="timeline">
                                <li><i class="fas fa-user-plus bg-primary"></i> <div class="timeline-item"><h3 class="timeline-header">Registrasi akun pada website</h3></div></li>
                                <li><i class="fas fa-file-alt bg-info"></i> <div class="timeline-item"><h3 class="timeline-header">Lengkapi data diri dan unggah dokumen</h3></div></li>
                                <li><i class="fas fa-money-bill-wave bg-success"></i> <div class="timeline-item"><h3 class="timeline-header">Lakukan pembayaran biaya pendaftaran</h3></div></li>
                                <li><i class="fas fa-check-circle bg-warning"></i> <div class="timeline-item"><h3 class="timeline-header">Verifikasi pembayaran oleh admin</h3></div></li>
                                <li><i class="fas fa-pen-fancy bg-danger"></i> <div class="timeline-item"><h3 class="timeline-header">Ikuti ujian seleksi Offline</h3></div></li>
                                <li><i class="fas fa-envelope-open-text bg-secondary"></i> <div class="timeline-item"><h3 class="timeline-header">Tunggu pengumuman hasil seleksi</h3></div></li>
                                <li><i class="fas fa-user-check bg-info"></i> <div class="timeline-item"><h3 class="timeline-header">Lanjut untuk Daftar ulang (sesuai ketentuan)</h3></div></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Tata Cara Pembayaran dan Informasi Daftar Ulang -->
                <div class="col-lg-12 mb-4">
                    <div class="card card-success card-outline elevation-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Informasi Penting</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="mb-3"><i class="fas fa-money-bill-wave mr-2 text-success"></i><strong>Tata Cara Pembayaran</strong></h5>
                                    <p>Pembayaran dapat dilakukan melalui transfer bank ke rekening berikut:</p>
                                    <div class="bank-info bg-light p-3 rounded">
                                        <p><i class="fas fa-university mr-2 text-primary"></i><strong>Bank BNI</strong></p>
                                        <p><i class="fas fa-credit-card mr-2 text-info"></i>Nomor Rekening: 1234567890</p>
                                        <p><i class="fas fa-user mr-2 text-success"></i>Atas Nama: SD Islam Terpadu Hidayah</p>
                                    </div>
                                    <div class="alert alert-warning mt-3">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>Setelah melakukan pembayaran, harap unggah bukti transfer pada menu yang telah disediakan.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="mb-3"><i class="fas fa-user-check mr-2 text-primary"></i><strong>Informasi Daftar Ulang</strong></h5>
                                    <ul class="list-group list-group-flush custom-list">
                                        <li class="list-group-item"><i class="fas fa-check-circle mr-2 text-success"></i>Daftar ulang hanya untuk calon siswa yang diterima.</li>
                                        <li class="list-group-item"><i class="fas fa-exclamation-triangle mr-2 text-warning"></i>Tidak melakukan daftar ulang dianggap mengundurkan diri.</li>
                                        <li class="list-group-item"><i class="fas fa-info-circle mr-2 text-info"></i>Biaya yang telah dibayarkan tidak dapat diambil kembali.</li>
                                        <li class="list-group-item"><i class="fas fa-calendar-alt mr-2 text-primary"></i>Pendaftaran tetap dibuka jika kuota belum terpenuhi.</li>
                                    </ul>
                                    <h6 class="mt-3"><strong>Biaya Daftar Ulang:</strong></h6>
                                    <ul class="list-group list-group-flush custom-list">
                                        <li class="list-group-item"><i class="fas fa-money-bill-wave mr-2 text-success"></i>Infaq Pengembangan: Rp 6.000.000</li>
                                        <li class="list-group-item"><i class="fas fa-tshirt mr-2 text-primary"></i>Seragam: Putra Rp 705.000 / Putri Rp 830.000</li>
                                        <li class="list-group-item"><i class="fas fa-book mr-2 text-info"></i>Buku: Rp 1.295.000</li>
                                        <li class="list-group-item"><i class="fas fa-calculator mr-2 text-warning"></i>Total: Putra Rp 8.000.000 / Putri Rp 8.125.000</li>
                                    </ul>
                                    <div class="alert alert-info mt-3">
                                        <i class="fas fa-info-circle mr-2"></i>Minimal pembayaran pertama 50%. Pelunasan maksimal 3 bulan setelah pembayaran pertama.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .content-wrapper {
        background-color: #f4f6f9;
    }
    .card {
        box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 0 15px rgba(0,0,0,.1);
        transform: translateY(-5px);
    }
    .card-outline {
        border-top: 3px solid;
    }
    .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(0,0,0,.125);
        padding: 0.75rem 1.25rem;
    }
    .welcome-message {
        color: #6c757d;
        margin-bottom: 1rem;
    }
    .custom-list .list-group-item {
        border: none;
        padding: 0.5rem 0;
    }
    .custom-list .list-group-item i {
        width: 20px;
    }
    .timeline {
        position: relative;
        padding: 0;
        list-style: none;
        margin: 0;
    }
    .timeline:before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #ddd;
        left: 31px;
        margin: 0;
        border-radius: 2px;
    }
    .timeline > li {
        position: relative;
        margin-right: 10px;
        margin-bottom: 15px;
    }
    .timeline > li:before,
    .timeline > li:after {
        content: " ";
        display: table;
    }
    .timeline > li:after {
        clear: both;
    }
    .timeline > li > .timeline-item {
        -webkit-box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        border-radius: 3px;
        margin-top: 0;
        background: #fff;
        color: #444;
        margin-left: 60px;
        margin-right: 15px;
        padding: 0;
        position: relative;
    }
    .timeline > li > .fa,
    .timeline > li > .fas,
    .timeline > li > .far {
        width: 30px;
        height: 30px;
        font-size: 15px;
        line-height: 30px;
        position: absolute;
        color: #fff;
        background: #d2d6de;
        border-radius: 50%;
        text-align: center;
        left: 18px;
        top: 0;
    }
    .timeline > .time-label > span {
        font-weight: 600;
        padding: 5px;
        display: inline-block;
        background-color: #fff;
        border-radius: 4px;
    }
    .timeline-item > .timeline-header {
        margin: 0;
        color: #555;
        border-bottom: 1px solid #f4f4f4;
        padding: 10px;
        font-size: 14px;
        line-height: 1.1;
    }
    .bank-info {
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 15px;
        margin-top: 10px;
    }
    .bank-info p {
        margin-bottom: 5px;
    }
    .alert {
        border-radius: 0.25rem;
    }
</style>
@endpush
