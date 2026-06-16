@extends('layouts.kapolisi')

@section('title', 'Dashboard Monitoring')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/kapolisidashboard.css') }}">
@endpush

@section('content')

<div class="dashboard-header">
    <h1>Dashboard Monitoring</h1>
    <p>Pantau laporan masyarakat dan kinerja petugas.</p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <h3>{{ $totalUser }}</h3>
        <p>Total Warga</p>
    </div>

    <div class="stat-card">
        <h3>{{ $totalAdmin }}</h3>
        <p>Total Petugas</p>
    </div>

    <div class="stat-card">
        <h3>{{ $totalLaporan }}</h3>
        <p>Total Laporan</p>
    </div>

    <div class="stat-card">
        <h3>{{ $laporanSelesai }}</h3>
        <p>Laporan Selesai</p>
    </div>

    <div class="stat-card">
        <h3>{{ $totalFeedback }}</h3>
        <p>Feedback</p>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="chart-card">
    <h3>Status Laporan</h3>

    <canvas id="statusChart"></canvas>
</div>

<script>
    new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Diproses', 'Selesai'],
        datasets: [{
            data: [
                {{ $laporanDiproses }},
                {{ $laporanSelesai }}
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

<div class="chart-summary">
    <p><strong>Diproses:</strong> {{ $laporanDiproses }}</p>
    <p><strong>Selesai:</strong> {{ $laporanSelesai }}</p>
</div>
</script>

@endsection