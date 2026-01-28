<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ProgramStudi;
use App\Models\Sekolah;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use App\Models\Pengumuman;
use App\Models\Timeline;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use File;
use RealRashid\SweetAlert\Facades\Alert;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (session('success')) {
                Alert::success(session('success'));
            }

            if (session('error')) {
                Alert::error(session('error'));
            }

            return $next($request);
        });
    }
    public function dashboard()
    {
        $tahunIni = Carbon::now()->year;

        $dataPendaftar = Pendaftaran::select(DB::raw('count(*) as jmlpendaftar'), 'tahun_masuk')
            ->groupBy('tahun_masuk')->get();
        $data = Pendaftaran::select('status_pendaftaran', DB::raw('count(*) as jumlah'), )
            ->groupBy('status_pendaftaran')->get();
        $pendaftar = Pendaftaran::all();
        $jmlpendaftar = Pendaftaran::count();
        $dataUser = User::all();
        $timeline = Timeline::all()->sortBy('desc');
        $jmluser = User::count();
        $jmlbayar = Pembayaran::where('status', true)->count();
        $totalPesertaBimbel = User::where('role', 'Calon Peserta')->count();
        $pendaftarTahunIni = User::where('role', 'Calon Peserta')
            ->whereYear('created_at', $tahunIni)
            ->count();
        $jmlpendaftarperkursus = Pendaftaran::select('pil1', DB::raw('count(*) as jmldaftarkursus'), )
            ->groupBy('pil1')->get();
        $jmlpengumuman = Pengumuman::select('hasil_seleksi', DB::raw('count(*) as jumlah'), )
            ->groupBy('hasil_seleksi')->get();
        $kursus = ProgramStudi::orderBy('id_kursus')->get();
        return view('dashboard', [
            'timeline' => $timeline,
            'viewDataUser' => $dataUser,
            'viewTotal' => $data,
            'viewTahunini' => $dataPendaftar,
            'pendaftar' => $pendaftar,
            'jmlpengumuman' => $jmlpengumuman,
            'jmlpendaftar' => $jmlpendaftar,
            'jmlpendaftarkursus' => $jmlpendaftarperkursus,
            'jmluser' => $jmluser,
            'kursus' => $kursus,
            'jmlbayar' => $jmlbayar,

            // dashboard-user stats
            'tahunIni' => $tahunIni,
            'totalPesertaBimbel' => $totalPesertaBimbel,
            'pendaftarTahunIni' => $pendaftarTahunIni,
        ]);
    }
}
