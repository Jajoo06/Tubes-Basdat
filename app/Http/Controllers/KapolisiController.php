<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BuatLaporan;
use App\Models\Feedback;
use Illuminate\Http\Request;

class KapolisiController extends Controller
{
    public function dashboard()
    {
        $totalUser =
            User::where('role', 'user')->count();

        $totalAdmin =
            User::where('role', 'admin')->count();

        $totalLaporan =
            BuatLaporan::count();

        $laporanSelesai =
            BuatLaporan::where(
                'status',
                'Selesai'
            )->count();

        $laporanDiproses =
            BuatLaporan::where(
                'status',
                'Diproses'
            )->count();

        $totalFeedback =
            Feedback::count();

        return view(
            'kapolisi.dashboard',
            compact(
                'totalUser',
                'totalAdmin',
                'totalLaporan',
                'laporanSelesai',
                'laporanDiproses',
                'totalFeedback'
            )
        );
    }

    public function laporan(Request $request)
    {
        $query = BuatLaporan::query();

        if ($request->status) {
            $query->where(
                'status',
                $request->status
            );
        }

        if ($request->search) {
            $query->where(
                'nama',
                'like',
                '%' . $request->search . '%'
            );
        }

        $laporan = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view(
            'kapolisi.laporan',
            compact('laporan')
        );
    }

    public function feedback()
    {
        $feedbacks = Feedback::orderBy(
            'created_at',
            'desc'
        )->get();

        return view(
            'kapolisi.feedback',
            compact('feedbacks')
        );
    }

    public function detail($id)
    {
    $laporan = BuatLaporan::find($id);

    if (!$laporan) {
        abort(404, 'Laporan tidak ditemukan');
    }

    return view(
        'kapolisi.detail-laporan-kapolisi',
        compact('laporan')
    );
    }
    
    public function petugas()
    {
        $petugas = User::where(
            'role',
            'admin'
        )->get();

        foreach ($petugas as $admin) {

            $admin->laporan_ditangani =
                BuatLaporan::where(
                    'admin_id',
                    $admin->_id
                )->count();

            $admin->laporan_selesai =
                BuatLaporan::where(
                    'admin_id',
                    $admin->_id
                )
                ->where(
                    'status',
                    'Selesai'
                )
                ->count();

            $admin->persentase =
                $admin->laporan_ditangani > 0
                ? round(
                    (
                        $admin->laporan_selesai /
                        $admin->laporan_ditangani
                    ) * 100
                )
                : 0;
        }

        return view(
            'kapolisi.petugas',
            compact('petugas')
        );
    }
}
