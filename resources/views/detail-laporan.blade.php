<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - Sahabat Warga</title>
</head>
<link rel="stylesheet" href="{{ asset('css/styles2.css') }}">
<link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
<link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>

<style>
    .detail-container {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .detail-title {
        margin-bottom: 25px;
        color: #333;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .detail-card {
        background: #fafafa;
        border-radius: 10px;
        padding: 20px;
        border: 1px solid #eee;
    }

    .detail-card h4 {
        margin-bottom: 15px;
        color: #4a00e0;
    }

    .detail-item {
        margin-bottom: 10px;
    }

    .detail-item strong {
        color: #333;
    }

    .report-image {
        width: 100%;
        max-width: 500px;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 20px;
        background: #fff3cd;
        color: #856404;
        font-weight: 600;
    }

    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        resize: vertical;
    }

    .btn {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        margin-top: 10px;
    }

    .btn-primary {
        background: #4a00e0;
        color: white;
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .full-width {
        margin-top: 25px;
    }

    @media(max-width:768px){
        .detail-grid{
            grid-template-columns:1fr;
        }
    }
</style>
```

</head>

<body>

<div class="container">

```
<!-- Sidebar -->
<div class="sidebar">

    <div class="sidebar-header">
        <div class="logo-container">
            <img src="{{ asset('assets/logo.jpg') }}" alt="Logo" class="logo">
            <h3 class="site-title">Sahabat Warga</h3>
        </div>
    </div>

    <div class="sidebar-content">
        <ul class="nav-menu">

            <li class="nav-item">
                <a href="{{ url('/home') }}" class="nav-link">
                    <i class='bx bx-home-alt'></i>
                    <span>Home</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('/buatlaporan') }}" class="nav-link">
                    <i class='bx bx-edit'></i>
                    <span>Buat Laporan</span>
                </a>
            </li>

            <li class="nav-item active">
                <a href="{{ url('/laporansaya') }}" class="nav-link">
                    <i class='bx bx-clipboard-detail'></i>
                    <span>Laporan Saya</span>
                </a>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link logout-btn">
                        <i class='bx bx-arrow-out-right-square-half'></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>

        </ul>
    </div>

    <div class="sidebar-footer">
        <p>© 2026 Sahabat Warga</p>
    </div>

</div>

<!-- Content -->
<div class="content">

    <div class="detail-container">

        <h2 class="detail-title">Detail Laporan</h2>

        <div class="detail-grid">

            <!-- Detail Laporan -->
            <div class="detail-card">

                <h4>Informasi Laporan</h4>

                <div class="detail-item">
                    <strong>Nama :</strong> {{ $laporan->nama }}
                </div>

                <div class="detail-item">
                    <strong>Email :</strong> {{ $laporan->email }}
                </div>

                <div class="detail-item">
                    <strong>No Telp :</strong> {{ $laporan->notelp }}
                </div>

                <div class="detail-item">
                    <strong>Alamat :</strong> {{ $laporan->alamat }}
                </div>

                <div class="detail-item">
                    <strong>Kantor :</strong> {{ $laporan->polres }}
                </div>

                <div class="detail-item">
                    <strong>Tanggal :</strong> {{ $laporan->date }}
                </div>

                <div class="detail-item">
                    <strong>Waktu :</strong> {{ $laporan->time }}
                </div>

                <div class="detail-item">
                    <strong>Deskripsi :</strong><br>
                    {{ $laporan->deskripsi }}
                </div>

            </div>

            <!-- Foto -->
            <div class="detail-card">

                <h4>Foto Laporan</h4>

                @if($laporan->foto)
                    <img src="{{ asset('storage/'.$laporan->foto) }}"
                         alt="Foto Laporan"
                         class="report-image">
                @else
                    <p>Tidak ada foto.</p>
                @endif

            </div>

        </div>

        <!-- Status -->
        <div class="detail-card full-width">

            <h4>Status Laporan</h4>

            <span class="status-badge">
                {{ $laporan->status ?? 'Menunggu Verifikasi' }}
            </span>

        </div>

        <!-- Notifikasi -->
        <div class="detail-card full-width">

            <h4>Notifikasi</h4>

            <p>Belum ada notifikasi dari admin.</p>

        </div>

        <!-- Feedback -->
        <div class="detail-card full-width">

            <h4>Berikan Feedback</h4>

            <form action="{{ route('feedback.store') }}" method="POST">
                @csrf

                <input type="hidden"
                       name="laporan_id"
                       value="{{ $laporan->_id }}">

                <textarea
                    name="feedback"
                    rows="5"
                    placeholder="Masukkan feedback atau penilaian Anda terhadap tindak lanjut laporan..."></textarea>

                <br>

                <button type="submit" class="btn btn-success">
                    Kirim Feedback
                </button>

                <a href="{{ url('/laporansaya') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>
```

</div>

</body>
</html>
