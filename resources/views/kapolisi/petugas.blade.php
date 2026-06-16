@extends('layouts.kapolisi')

@section('title', 'Monitoring Petugas')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/kapolisi-petugas.css') }}">
@endpush

@section('content')

<div class="page-header">

    <h1 class="page-title">
        Monitoring Petugas
    </h1>

    <p class="page-subtitle">
        Pantau kinerja petugas dalam menangani laporan.
    </p>

</div>

<div class="card-table">

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Laporan Ditangani</th>
                <th>Laporan Selesai</th>
                <th>Kinerja</th>
            </tr>
        </thead>

        <tbody>

            @forelse($petugas as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->name }}</td>

                <td>{{ $item->email }}</td>

                <td>{{ $item->laporan_ditangani }}</td>

                <td>{{ $item->laporan_selesai }}</td>

                <td>

                    <div class="progress-bar">
                        <div
                            class="progress-fill"
                            style="width:
                            {{ $item->persentase }}%;">
                        </div>
                    </div>

                    <small>
                        {{ $item->persentase }}%
                    </small>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="6">
                    Belum ada petugas.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection