<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\Timeline;
use File;
use Alert;


class LogAkunController extends Controller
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

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                //'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'password' => ['required', 'confirmed'],
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => "Calon Peserta",
                'password' => Hash::make($request->password),
                'created_at' => now()
            ]);
            $usersid = User::orderBy('id', 'DESC')->first();
            ProfileUsers::create([
                'user_id' => $usersid->id,
                'nama' => $request->name,
                'email' => $request->email,
                'created_at' => now()
            ]);
            Timeline::create([
                'user_id' => $usersid->id,
                'status' => "Bergabung",
                'pesan' => 'Membuat Akun baru',
                'tgl_update' => now(),
                'created_at' => now()
            ]);
            event(new Registered($user));

            //Auth::login($user);

            return redirect("/")->with(['success' => 'Data Telah Tersimpan!']);
        } catch (\Exception $th) {
            //throw $th;
            return redirect()->back()->with(['errorregist' => 'Data Tidak Tersimpan!']);
        }
    }

    //profil
    public function dataprofil()
    {
        return view('profil');
    }

    //
    public function editprofil(Request $a)
    {
        $message = [
            'nama.required' => 'Nama tidak boleh kosong',
            'tempat.required' => 'Tempat lahir tidak boleh kosong',
            'tanggal.required' => 'Tanggal lahir tidak boleh kosong',
            'jk.required' => 'Jenis Kelamin harus dipilih',
            'hp.required' => 'Family card cannot be empty',
            'alamat.required' => 'School name must be filled',
        ];

        $cekValidasi = $a->validate([
            'nama' => 'required',
            'tempat' => 'required',
            'tanggal' => 'required',
            'jk' => 'required',
            'hp' => 'required',
            'alamat' => 'required',
        ], $message);

        $file = $a->file('foto');
        if (file_exists($file)) {
            $nama_file = time() . "-" . $file->getClientOriginalName();
            $namaFolder = 'foto profil';
            $file->move($namaFolder, $nama_file);
            $pathFoto = $namaFolder . "/" . $nama_file;
        } else {
            $pathFoto = $a->pathFoto;
        }

        ProfileUsers::where("user_id", Auth::user()->id)->update([
            'nama' => $a->nama,
            'foto' => $pathFoto,
            'tempat_lahir' => $a->tempat,
            'tanggal_lahir' => $a->tanggal,
            'gender' => $a->jk,
            'no_hp' => $a->hp,
            'alamat' => $a->alamat,
            'instagram' => $a->ig
        ]);
        User::where("id", Auth::user()->id)->update([
            'name' => $a->nama
        ]);
        Timeline::create([
            'user_id' => Auth::user()->id,
            'status' => 'Memperbaharui Profile Akun',
            'pesan' => Auth::user()->id . 'Memperbaharui Profile Akunnya',
            'tgl_update' => now(),
            'created_at' => now()
        ]);
        return redirect('/profile')->with('success', 'Profil Akun Terubah!');

    }

    public function editakun(Request $a)
    {
        $message = [
            'passwordbaru.required' => 'Password baru tidak boleh kosong',
            'passwordbaru2.required' => 'Ulangi password baru tidak boleh kosong',
            'passwordbaru2.same' => 'Ulangi password baru harus sama',
        ];

        $user = Auth::user();

        // Samakan perilaku dengan admin: cukup set password baru (tanpa wajib cek password lama).
        $rules = [
            'passwordbaru' => 'required|min:1|max:255',
            'passwordbaru2' => 'required|same:passwordbaru|min:1|max:255',
        ];

        $a->validate($rules, $message);

        User::where('id', $user->id)->update([
            'password' => Hash::make($a->passwordbaru),
        ]);

        Timeline::create([
            'user_id' => $user->id,
            'status' => 'Memperbaharui Kata Sandi',
            'pesan' => $user->id . ' Memperbaharui Kata Sandi Akunnya',
            'tgl_update' => now(),
            'created_at' => now()
        ]);

        return redirect('/profile')->with('success', 'Kata Sandi Akun Terubah!');
    }
}
