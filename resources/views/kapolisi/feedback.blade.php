@extends('layouts.kapolisi')

@section('title', 'Monitoring Feedback')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kapolisi-feedback.css') }}">
@endpush

@section('content')

    <div class="page-header">

        <h1 class="page-title">
            Monitoring Feedback
        </h1>

        <p class="page-subtitle">
            Pantau masukan dan saran dari masyarakat.
        </p>

    </div>

    <div class="card-table">

        <table>

            <thead>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Feedback</th>
                    <th>Detail Laporan</th>
                    <th>Tanggal</th>
                </tr>

            </thead>

            <tbody>

                @forelse($feedbacks as $item)
                    <tr>

                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            {{ Str::limit($item->deskripsi, 80) }}
                        </td>
                        <td>
                            <a href="{{ route('kapolisi.detail', $item->laporan_id) }}" class="btn btn-sm btn-info">
                                Lihat Laporan
                            </a>
                        </td>
                        <td>
                            {{ $item->created_at }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            Belum ada feedback.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

@endsection
