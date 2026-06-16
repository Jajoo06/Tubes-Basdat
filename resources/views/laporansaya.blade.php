<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahabat Warga</title>

    <link rel="stylesheet" href="{{ asset('css/styles2.css') }}">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
</head>

<body>

    @php
        use Illuminate\Support\Str;
    @endphp
    
    <div class="container">

        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <img src="assets/logo.jpg" alt="Sahabat Warga Logo" class="logo">
                    <h3 class="site-title">Sahabat Warga</h3>
                </div>
            </div>

            <div class="sidebar-content">
                <ul class="nav-menu">

                    <li class="nav-item">
                        <a href="home" class="nav-link">
                            <i class='bx bx-home-alt'></i>
                            <span>Home</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="buatlaporan" class="nav-link">
                            <i class='bx bx-edit'></i>
                            <span>Buat Laporan</span>
                        </a>
                    </li>

                    <li class="nav-item active">
                        <a href="laporansaya" class="nav-link">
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

            <div class="table-container">

                <h2 class="page-title">Laporan Saya</h2>

                <div class="card-custom">
                    <table>

                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. Telp</th>
                                <th>Alamat</th>
                                <th>Kantor</th>
                                <th>Tanggal Kejadian</th>
                                <th>Waktu Kejadian</th>
                                <th>Foto</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse ($buatlaporan as $laporan)

                            <tr>

                                <td>{{ $laporan->nama }}</td>

                                <td>{{ $laporan->email }}</td>

                                <td>{{ $laporan->notelp }}</td>

                                <td>{{ $laporan->alamat }}</td>

                                <td>{{ $laporan->polres }}</td>

                                <td>{{ $laporan->date }}</td>

                                <td>{{ $laporan->time }}</td>

                                <td>
                                    @if ($laporan->foto)
                                        <img src="{{ asset('storage/' . $laporan->foto) }}"
                                            alt="Foto Laporan"
                                            style="max-width:100px; max-height:100px; object-fit:cover;">
                                    @else
                                        Tidak ada foto
                                    @endif
                                </td>

                                <td style="max-width:300px;">
                                    {{ Str::limit($laporan->deskripsi, 80) }}
                                </td>

                                <td>
                                    <a href="{{ route('laporan.detail', $laporan->_id) }}"
                                        class="btn btn-primary">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" style="text-align:center;">
                                    Belum ada laporan
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>

</body>

</html>