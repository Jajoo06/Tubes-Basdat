@extends('layouts.kapolisi')

@section('title', 'Monitoring Feedback')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/kapolisi-feedback.css') }}">
@endpush

@section('content')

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
        <a href="{{ url('/kapolisi/feedback') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
    </div>

</div>