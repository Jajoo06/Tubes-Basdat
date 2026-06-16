@extends('layouts.kapolisi')

@section('title', 'Monitoring Laporan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kapolisi-laporan.css') }}">
@endpush

@section('content')

    <div class="page-header">

        <h1 class="page-title">
            Monitoring Laporan
        </h1>

        <p class="page-subtitle">
            Pantau seluruh laporan masyarakat.
        </p>

    </div>

    <div class="filter-box">

        <form method="GET">

            <input type="text" name="search" placeholder="Cari nama pelapor..." value="{{ request('search') }}">

            <select name="status">

                <option value="">
                    Semua Status
                </option>

                <option value="Menunggu Verifikasi">
                    Menunggu Verifikasi
                </option>

                <option value="Diproses">
                    Diproses
                </option>

                <option value="Selesai">
                    Selesai
                </option>

                <option value="Ditolak">
                    Ditolak
                </option>

            </select>

            <button type="submit">
                Filter
            </button>

        </form>

    </div>

    <div class="card-table">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kantor</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>

            <tbody>

                @forelse($laporan as $item)
                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->polres }}</td>

                        <td>{{ $item->date }}</td>

                        <td>

                            @if ($item->status == 'Menunggu Verifikasi')
                                <span class="status status-menunggu">
                                    Menunggu Verifikasi
                                </span>
                            @elseif($item->status == 'Diproses')
                                <span class="status status-diproses">
                                    Diproses
                                </span>
                            @elseif($item->status == 'Selesai')
                                <span class="status status-selesai">
                                    Selesai
                                </span>
                            @else
                                <span class="status status-ditolak">
                                    Ditolak
                                    
                                
                                </span>
                            @endif

                        </td>

                        <td>

                            <button class="detail-btn"
                                onclick="showDetail(
                                    '{{ $item->nama }}',
                                    '{{ $item->email }}',
                                    '{{ $item->notelp }}',
                                    '{{ $item->alamat }}',
                                    '{{ $item->deskripsi }}',
                                    '{{ $item->foto ? asset('storage/' . $item->foto) : '' }}',
                                    '{{ $item->status }}'
                                )">Detail
                                
                                </button>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            Belum ada laporan.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

    <!-- MODAL -->

    <div id="detailModal" class="modal">

        <div class="modal-content">

            <span class="close" onclick="closeModal()">

                &times;

            </span>

            <h3>Detail Laporan</h3>

            <div class="detail-grid">

                <div class="detail-image">

                    <img id="mFoto" src="" alt="Foto Laporan">

                </div>

                <div class="detail-info">

                    <p>
                        <strong>Nama:</strong>
                        <span id="mNama"></span>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <span id="mEmail"></span>
                    </p>

                    <p>
                        <strong>No HP:</strong>
                        <span id="mTelp"></span>
                    </p>

                    <p>
                        <strong>Alamat:</strong>
                        <span id="mAlamat"></span>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <span id="mStatus"></span>
                    </p>

                    <hr>

                    <p>
                        <strong>Deskripsi:</strong>
                    </p>

                    <p id="mDeskripsi"></p>

                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script>
        function showDetail(
            nama,
            email,
            telp,
            alamat,
            deskripsi,
            foto,
            status
        ) {

            document.getElementById('mNama').innerText = nama;

            document.getElementById('mEmail').innerText = email;

            document.getElementById('mTelp').innerText = telp;

            document.getElementById('mAlamat').innerText = alamat;

            document.getElementById('mDeskripsi').innerText = deskripsi;

            document.getElementById('mStatus').innerText = status;

            document.getElementById('mFoto').src = foto;

            document.getElementById(
                'detailModal'
            ).style.display = 'flex';
        } {

            document.getElementById('mNama').innerText = nama;
            document.getElementById('mEmail').innerText = email;
            document.getElementById('mTelp').innerText = telp;
            document.getElementById('mAlamat').innerText = alamat;
            document.getElementById('mDeskripsi').innerText = deskripsi;

            document.getElementById(
                'detailModal'
            ).style.display = 'flex';
        }

        function closeModal() {
            document.getElementById(
                'detailModal'
            ).style.display = 'none';
        }
    </script>
@endpush
