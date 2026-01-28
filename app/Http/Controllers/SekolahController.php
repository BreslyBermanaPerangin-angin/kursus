<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sekolah;
use Alert;

class SekolahController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (session('success')) {
                Alert::success(session('success'));
            }

            if (session('error')) {
                Alert::error(session('error'));
            }

            if (session('warning')) {
                Alert::warning(session('warning'));
            }
            return $next($request);
        });
    }

    //data sekolah kompliit
    public function datasekolah()
    {
        $viewData = Sekolah::all();
        return view('sekolah.data-school-admin', compact('viewData'));
    }

    public function simpansekolah(Request $a)
    {
        //$dataUser = Pengguna::all();
        try {
            Sekolah::create([
                'npsn' => $a->id,
                'nama_sekolah' => $a->nama,
                'alamat' => $a->Address,
                'kota' => $a->kota

            ]);
            return redirect('/data-sekolah')->with('success', 'Data Tersimpan!!');
        } catch (\Exception $e) {
            echo $e;
            //return redirect()->back()->with('error', 'Data Tidak Berhasil Disimpan!');
        }
    }
    public function updatesekolah(Request $a, $NPSN)
    {
        //$dataUser = Pengguna::all();
        try {
            Sekolah::where("NPSN", "$NPSN")->update([
                'nama_sekolah' => $a->nama,
                'alamat' => $a->Address,
                'kota' => $a->kota
            ]);
            return redirect('/data-sekolah')->with('success', 'Data Terubah!!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data Tidak Berhasil Diubah!');
        }
    }

    public function hapussekolah($id)
    {
        //$dataUser = Pengguna::all();
        try {
            $dataSekolah = Sekolah::find($id);
            // dd($dataSekolah);
            $dataSekolah->delete();
            return redirect('/data-sekolah')->with('success', 'Data Terhapus!!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data Tidak Terhapus!');
        }
    }

    /**
     * Get or create sekolah from API data
     * Jika NPSN sudah ada di database, return ID yang ada
     * Jika belum ada, buat baru dan return ID baru
     */
    public function getOrCreateSekolah(Request $request)
    {
        try {
            $npsn = $request->npsn;
            $namaSekolah = $request->nama_sekolah;
            $alamat = $request->alamat;
            $kota = $request->kota;

            // Cek apakah sekolah sudah ada berdasarkan NPSN
            $sekolah = Sekolah::where('npsn', $npsn)->first();

            if ($sekolah) {
                // Sekolah sudah ada, return ID yang ada
                return response()->json([
                    'success' => true,
                    'id' => $sekolah->id,
                    'message' => 'Sekolah sudah ada di database'
                ]);
            }

            // Sekolah belum ada, buat baru
            $sekolah = Sekolah::create([
                'npsn' => $npsn,
                'nama_sekolah' => $namaSekolah,
                'alamat' => $alamat,
                'kota' => $kota
            ]);

            return response()->json([
                'success' => true,
                'id' => $sekolah->id,
                'message' => 'Sekolah baru berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan sekolah: ' . $e->getMessage()
            ], 500);
        }
    }
}
