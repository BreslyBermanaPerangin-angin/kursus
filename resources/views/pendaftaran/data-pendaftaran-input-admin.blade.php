@extends('master.master-admin')

@section('title')
    Bimbel Cosinus Medan
@endsection

@section('header')
@endsection

@section('navbar')
    @parent
@endsection

@section('menunya')
    Data Pendaftaran
@endsection

@section('menu')
    @auth
        <ul class="metismenu" id="menu">
            <li><a href="{{ route('dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span class="nav-text">Beranda</span>
                </a>
            </li>
            @if (auth()->user()->role == 'Administrator')
                <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="fa fa-book"></i>
                        <span class="nav-text">Data Master </span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('data-user') }}">Pengguna</a></li>
                        <li><a href="{{ route('data-sekolah') }}">Sekolah</a></li>
                        <li><a href="{{ route('data-kursus') }}">Program Bimbel</a></li>
                    </ul>
                </li>
                <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="fa fa-database"></i>
                        <span class="nav-text">Data History</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('data-registration') }}">Pendaftaran</a></li>
                        <li><a href="{{ route('data-pembayaran') }}">Pembayaran</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('data-pengumuman') }}" aria-expanded="false">
                        <i class="fa fa-file"></i>
                        <span class="nav-text">Pengumuman</span>
                    </a>
                </li>
            @else
                <li class="mm-active"><a href="{{ route('data-registration') }}" aria-expanded="false">
                        <i class="fa fa-database"></i>
                        <span class="nav-text">Pendaftaran</span>
                    </a>
                </li>
            @endif
        </ul>
    @endauth
@endsection

@section('content')
    <div class="row">
        <form action="/save-registration" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="userid" value="{{ auth()->user()->id }}">
            <div class="col-xl-12">
                <div class="custom-accordion">
                    <div class="card">
                        <a href="#personal-data" class="text-dark" data-bs-toggle="collapse">
                            <div class="p-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3"> <i class="uil uil-receipt text-primary h2"></i>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="font-size-16 mb-1">Data Pribadi</h5>
                                        <p class="text-muted text-truncate mb-0">NISN, NIK, Nama, Jenis Kelamin, Pas
                                            Photo, TTL, dsb</p>
                                    </div>
                                    <div class="flex-shrink-0"> <i
                                            class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                </div>
                            </div>
                        </a>
                        <div id="personal-data" class="collapse show">
                            <div class="p-4 border-top">
                                <div class="row">
                                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                    <input type="hidden" name="id" value="{{ auth()->user()->id }}">
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nisn">NISN</label>
                                            <input type="text" class="form-control" id="personal-data-nisn"
                                                name="nisn" placeholder="Masukkan NISN" value="{{ old('nisn') }}" required>
                                            @error('nisn')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nik">NIK</label>
                                            <input type="text" class="form-control" id="personal-data-nik" name="nik"
                                                placeholder="Masukkan NIK" value="{{ old('nik') }}" required>
                                            @error('nik')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-name">Nama</label>

                                            @if ( auth()->user()->profile->nama  != null)
                                                <input type="text" class="form-control" id="basicpill" name="nama"
                                                    placeholder="Masukkan Nama Lengkap" value="{{ auth()->user()->profile->nama }}" required>
                                            @else
                                                <input type="text" class="form-control" id="personal-data-name"
                                                    name="nama" placeholder="Masukkan Nama Lengkap"
                                                    value="{{ old('nama') }}" required>
                                            @endif
                                            @error('nama')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-gender">Jenis
                                                Kelamin</label>
                                            @if (auth()->user()->profile->gender != null)
                                                @if (auth()->user()->profile->gender == 'Perempuan')
                                                    <select class="form-control wide" name="jk"
                                                        value="{{ old('jk') }}">
                                                        <option value="{{ auth()->user()->profile->gender }}" selected>
                                                            {{ auth()->user()->profile->gender }}</option>
                                                        <option value="Laki-laki">Laki-laki</option>
                                                    </select>
                                                @else
                                                    <select class="form-control wide" name="jk"
                                                        value="{{ old('jk') }}">
                                                        <option value="{{ auth()->user()->profile->gender }}" selected>
                                                            {{ auth()->user()->profile->gender }}</option>
                                                        <option value="Perempuan">Perempuan</option>
                                                    </select>
                                                @endif
                                            @else
                                                <select class="form-control wide" name="jk"
                                                    value="{{ old('jk') }}">
                                                    <option value="{{ old('jk') }}" disabled selected>Pilih
                                                        Jenis Kelamin </option>
                                                    <option value="Laki-laki">Laki-aki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                </select>
                                            @endif

                                            @error('jk')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data">Agama</label>
                                            <select class="form-control wide" name="agama"
                                                value="{{ old('agama') }}">
                                                <option value="{{ old('agama') }}" disabled selected>Pilih agama
                                                </option>
                                                <option value="Islam">Islam</option>
                                                <option value="Kristen">Kristen</option>
                                                <option value="Hindu">Hindu</option>
                                                <option value="Budha">Budha</option>
                                                <option value="Kong Hu Chu ">Kong Hu Chu</option>
                                                <option value="Lainnya">Etc</option>
                                            </select>
                                            @error('agama')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-4 mb-lg-0">
                                            <label class="form-label">Tempat lahir</label>
                                            @if (auth()->user()->profile->tempat_lahir != null)
                                                <input type="text" class="form-control" id="basicpill"
                                                    name="tempatlahir" placeholder="Masukkan Tempat Lahir"
                                                    value="{{ auth()->user()->profile->tempat_lahir }}" required>
                                            @else
                                                <input type="text" class="form-control" id="basicpill"
                                                    name="tempatlahir" placeholder="Masukkan Tempat Lahir"
                                                    value="{{ old('tempatlahir') }}" required>
                                            @endif
                                            @error('tempatlahir')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-4 mb-lg-0">
                                            <label class="form-label" for="billing-city">Tanggal lahir</label>
                                            @if (auth()->user()->profile->tanggal_lahir != null)
                                                <input type="date" class="form-control" id="basicpill"
                                                    name="tanggallahir" placeholder="Masukkan Tanggal Lahir"
                                                    value="{{ auth()->user()->profile->tanggal_lahir }}" required>
                                            @else
                                                <input type="date" class="form-control" id="basicpill"
                                                    name="tanggallahir" placeholder="Masukkan Tanggal Lahir"
                                                    value="{{ old('tanggallahir') }}" required>
                                            @endif
                                            @error('tanggallahir')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                            <!--<input name="tanggallahir" class="datepicker-default form-control" id="datepicker" >-->
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-0">
                                            <label class="form-label" for="zip-code">Pas Photo</label>
                                            <div class="input-group">
                                                <span class="input-group-text">Upload</span>
                                                <div class="form-file">
                                                    <input type="file" class="form-file-input form-control"
                                                        name="foto" value="{{ old('foto') }}" accept="image/png, image/jpg, image/jpeg" required>
                                                </div>
                                            </div>
                                            <small class="text-danger">Format: PNG, JPG, JPEG</small>
                                            @error('foto')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label" for="billing-address">Alamat</label>

                                    @if (auth()->user()->profile->alamat != null)
                                        <textarea class="form-control" id="billing-address" rows="3" name="alamat" required
                                            placeholder="Masukkan alamat lengkap">{{ auth()->user()->profile->alamat }}</textarea>
                                    @else
                                        <textarea class="form-control" id="billing-address" rows="3" name="alamat" required
                                            placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                                    @endif
                                    @error('alamat')
                                        <div class="alert alert-warning" role="alert">
                                            <strong>Peringatan!</strong>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nisn">Email</label>
                                            <input type="email" class="form-control" id="personal-data-nisn"
                                                name="email" placeholder="Masukkan email"
                                                value="{{ auth()->user()->email }}" required>
                                            @error('email')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nik">No
                                                Hp/WhatsApp</label>
                                            @if (auth()->user()->profile->no_hp != null)
                                                <input type="number" class="form-control" id="basicpill" name="nohp"
                                                    placeholder="Masukkan Tanggal Lahir" value="{{ auth()->user()->profile->no_hp }}" required>
                                            @else
                                                <input type="number" class="form-control" id="basicpill" name="nohp"
                                                    placeholder="Masukkan nomor telepon" value="{{ old('nohp') }}" required>
                                            @endif
                                            @error('nohp')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <a href="#registration-data" class="collapsed text-dark" data-bs-toggle="collapse">
                            <div class="p-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3"> <i class="uil uil-truck text-primary h2"></i>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="font-size-16 mb-1">Data Pendaftaran</h5>
                                        <p class="text-muted text-truncate mb-0">Pilihan Program Bimbel </p>
                                    </div>
                                    <div class="flex-shrink-0"> <i
                                            class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                </div>
                            </div>
                        </a>
                        <div id="registration-data" class="collapse">
                            <div class="p-4 border-top">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nisn">Program Bimbel</label>
                                                <select name="pil1" id=""
                                                class="form-control">
                                                    @foreach ($viewkursus as $item)
                                                        <option value="{{$item->id}}">{{$item->nama_kursus}}</option>
                                                    @endforeach
                                                </select>
                                            @error('pil1')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <a href="#parental-data" class="collapsed text-dark" data-bs-toggle="collapse">
                            <div class="p-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3"> <i class="uil uil-bill text-primary h2"></i>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="font-size-16 mb-1">Data Orang Tua</h5>
                                        <p class="text-muted text-truncate mb-0">Data orang tua, keuangan dan data.
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0"> <i
                                            class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                </div>
                            </div>
                        </a>
                        <div id="parental-data" class="collapse">
                            <div class="p-4 border-top">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-name">Nama
                                                Ayah</label>
                                            <input type="text" class="form-control" id="personal-data-name"
                                                name="ayah" placeholder="Masukkan Nama Ayah"
                                                value="{{ old('ayah') }}" required>
                                            @error('ayah')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-gender">Pekerjaan
                                                Ayah</label>
                                            <input class="form-control" list="datalistOptionsOccupation"
                                                id="exampleDataList" placeholder="Masukkan Jenis Pekerjaan..."
                                                name="pekerjaanayah" value="{{ old('pekerjaanayah') }}" required>
                                            <datalist id="datalistOptionsOccupation">
                                                <option value="Karyawan Swasta"></option>
                                                <option value="Karyawan BUMN"></option>
                                                <option value="Karyawan BUMD"></option>
                                                <option value="Karyawan Honorer"></option>
                                                <option value="PNS"></option>
                                                <option value="Wirausaha"></option>
                                                <option value="PNS"></option>
                                                <option value="Buruh"></option>
                                                <option value="Asisten Rumah Tangga"></option>
                                                <option value="Seniman"></option>
                                                <option value="Dokter"></option>
                                                <option value="Perawat"></option>
                                                <option value="Bidan"></option>
                                                <option value="Apoteker"></option>
                                                <option value="Pengajar"></option>
                                                <option value="Notaris"></option>
                                            </datalist>
                                            @error('pekerjaanayah')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nik">No HP
                                                Ayah</label>
                                            <input type="number" class="form-control" id="personal-data-no"
                                                name="noayah" placeholder="Masukkan Telepon Ayah" required
                                                value="{{ old('noayah') }}">
                                            @error('pekerjaanayah')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-name">Nama Ibu</label>
                                            <input type="text" class="form-control" id="personal-data-name" required
                                                name="ibu" placeholder="Masukkan Nama Ibu"
                                                value="{{ old('ibu') }}">
                                            @error('ibu')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-gender">Pekerjaan
                                                Ibu</label>
                                            <input class="form-control" list="datalistOptionsOccupation"
                                                id="exampleDataList" placeholder="Cari Pekerjaan Ibu.."
                                                name="pekerjaanibu" value="{{ old('pekerjaanibu') }}" required>
                                            <datalist id="datalistOptionsOccupation">
                                                <option value="Karyawan Swasta"></option>
                                                <option value="Karyawan BUMN"></option>
                                                <option value="Karyawan BUMD"></option>
                                                <option value="Karyawan Honorer"></option>
                                                <option value="PNS"></option>
                                                <option value="Wirausaha"></option>
                                                <option value="PNS"></option>
                                                <option value="Buruh"></option>
                                                <option value="Asisten Rumah Tangga"></option>
                                                <option value="Seniman"></option>
                                                <option value="Dokter"></option>
                                                <option value="Perawat"></option>
                                                <option value="Bidan"></option>
                                                <option value="Apoteker"></option>
                                                <option value="Pengajar"></option>
                                                <option value="Notaris"></option>
                                            </datalist>
                                            @error('pekerjaanibu')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nik">No Telepon
                                                Ibu</label>
                                            <input type="number" class="form-control" id="personal-data-no"
                                                name="noibu" placeholder="Masukkan Telepon Ibu"
                                                value="{{ old('noibu') }}" required>
                                            @error('noibu')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nisn">Penghasilan Ayah</label>
                                            <select class="form-control wide" title="Recipient" name="penghasilan_ayah" required>
                                                <option value="{{ old('penghasilan_ayah') }}" disabled selected>Pilih gaji
                                                </option>
                                                <option value="< 1.0000.000">
                                                    < 1.000.000</option>
                                                <option value="1.000.000 - 2.500.000">1.000.000 -
                                                    2.500.000
                                                </option>
                                                <option value="2.500.000 - 5.000.000">2.500.000 - 5.000.000</option>
                                                <option value="5.000.000 - 7.500.000">5.000.000 - 7.500.000</option>
                                                <option value="7.500.000 - 10.000.000">7.500.000 - 10.000.000
                                                </option>
                                                <option value="> 10.0000.000"> > 10.000.000</option>
                                            </select>
                                            @error('penghasilan_ayah')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nisn">Penghasilan Ibu</label>
                                            <select class="form-control wide" title="Recipient" name="penghasilan_ibu" required>
                                                <option value="{{ old('penghasilan_ibu') }}" disabled selected>Pilih gaji
                                                </option>
                                                <option value="< 1.0000.000">
                                                    < 1.000.000</option>
                                                <option value="1.000.000 - 2.500.000">1.000.000 -
                                                    2.500.000
                                                </option>
                                                <option value="2.500.000 - 5.000.000">2.500.000 - 5.000.000</option>
                                                <option value="5.000.000 - 7.500.000">5.000.000 - 7.500.000</option>
                                                <option value="7.500.000 - 10.000.000">7.500.000 - 10.000.000
                                                </option>
                                                <option value="> 10.0000.000"> > 10.000.000</option>
                                            </select>
                                            @error('penghasilan_ibu')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data-nisn">Slip Gaji</small>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">Upload</span>
                                                <div class="form-file">
                                                    <input type="file" class="form-file-input form-control"
                                                        name="ftberkas_ortu" value="{{ old('ftberkas_ortu') }}" accept="application/pdf" required>
                                                </div>
                                            </div>
                                            <small class="text-danger">Format: PDF</small>
                                            @error('ftberkas_ortu')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <a href="#school-data" class="collapsed text-dark" data-bs-toggle="collapse">
                            <div class="p-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3"> <i class="uil uil-truck text-primary h2"></i>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="font-size-16 mb-1">Data sekolah asal dan nilai</h5>
                                        <p class="text-muted text-truncate mb-0">Sekolah asal, jurusan, nilai
                                            raport dan ijazah</p>
                                    </div>
                                    <div class="flex-shrink-0"> <i
                                            class="mdi mdi-chevron-up accor-down-icon font-size-24"></i> </div>
                                </div>
                            </div>
                        </a>
                        <div id="school-data" class="collapse">
                            <div class="p-4 border-top">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="sekolah-search">Nama Sekolah</label>
                                            <div class="position-relative">
                                                <input type="text" 
                                                    class="form-control" 
                                                    id="sekolah-search" 
                                                    placeholder="Ketik minimal 3 huruf untuk mencari sekolah..."
                                                    autocomplete="off"
                                                    value="{{ old('nama_sekolah') }}" 
                                                    required>
                                                <div id="sekolah-loading" class="position-absolute" style="right: 10px; top: 50%; transform: translateY(-50%); display: none;">
                                                    <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                                                </div>
                                                <div id="sekolah-results" class="position-absolute w-100 bg-white border rounded shadow-sm" style="z-index: 1000; max-height: 300px; overflow-y: auto; display: none;"></div>
                                            </div>
                                            <small class="text-muted">Data dari API Sekolah Indonesia</small>
                                            
                                            <!-- Hidden fields untuk menyimpan data sekolah -->
                                            <input type="hidden" name="sekolah" id="sekolah-id" value="{{ old('sekolah') }}">
                                            <input type="hidden" name="npsn_sekolah" id="sekolah-npsn" value="{{ old('npsn_sekolah') }}">
                                            <input type="hidden" name="nama_sekolah" id="sekolah-nama" value="{{ old('nama_sekolah') }}">
                                            <input type="hidden" name="alamat_sekolah" id="sekolah-alamat" value="{{ old('alamat_sekolah') }}">
                                            <input type="hidden" name="kota_sekolah" id="sekolah-kota" value="{{ old('kota_sekolah') }}">
                                            
                                            <!-- Info sekolah yang dipilih -->
                                            <div id="sekolah-selected" class="mt-2 p-2 bg-light rounded" style="display: none;">
                                                <small class="d-block"><strong>NPSN:</strong> <span id="selected-npsn"></span></small>
                                                <small class="d-block"><strong>Alamat:</strong> <span id="selected-alamat"></span></small>
                                                <small class="d-block"><strong>Kota:</strong> <span id="selected-kota"></span></small>
                                                <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="clearSekolahSelection()">
                                                    <i class="fa fa-times"></i> Ganti Sekolah
                                                </button>
                                            </div>
                                            
                                            @error('sekolah')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    {{-- <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="personal-data">Jurusan</label>
                                            <input class="form-control" list="datalistOptionsJurusan"
                                                id="exampleDataList" placeholder="Cari Jurusan..." name="jurusan"
                                                value="{{ old('jurusan') }}">
                                            <datalist id="datalistOptionsJurusan">
                                                <option value="IPA"></option>
                                                <option value="IPS"></option>
                                                <option value="Bahasa"></option>
                                                <option value="Agama"></option>
                                                <option value="Teknik"></option>
                                                <option value="Tata Boga"></option>
                                                <option value="Tata Busana"></option>
                                                <option value="Administrasi Perkantoran"></option>
                                            </datalist>
                                            @error('jurusan')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div> --}}
                                </div>
                                <div class="row">
                                    <div class="col-lg-2">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label">Semester 1</label>
                                            <input type="number" class="form-control" name="smt1"
                                                placeholder="Masukkan Rata Nilai Semester" value="{{ old('smt1') }}" required>
                                            @error('smt1')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label">Semester 2</label>
                                            <input type="number" class="form-control" name="smt2"
                                                placeholder="Masukkan Rata Nilai Semester" value="{{ old('smt2') }}" required>
                                            @error('smt2')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label">Semester 3</label>
                                            <input type="number" class="form-control" name="smt3"
                                                placeholder="Masukkan Rata Nilai Semester" value="{{ old('smt3') }}" required>
                                            @error('smt3')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label">Semester 4</label>
                                            <input type="number" class="form-control" name="smt4"
                                                placeholder="Masukkan Rata Nilai Semester" value="{{ old('smt4') }}" required>
                                            @error('smt4')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label">Semester 5</label>
                                            <input type="number" class="form-control" name="smt5"
                                                placeholder="Masukkan Rata Nilai Semester" value="{{ old('smt5') }}" required>
                                            @error('smt5')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label">Semester 6 <small><i>*jika ada</i></small></label>
                                            <input type="number" class="form-control" name="smt6"
                                                placeholder="Masukkan Rata Nilai Semester" value="{{ old('smt6') }}">
                                            @error('smt5')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="billing-address">Raport</label>
                                            <div class="input-group">
                                                <span class="input-group-text">Upload</span>
                                                <div class="form-file">
                                                    <input type="file" class="form-file-input form-control"
                                                        name="ftberkas_siswa" value="{{ old('ftberkas_siswa') }}" accept="application/pdf" required>
                                                </div>
                                            </div>
                                            <small class="text-danger">Format: PDF</small>
                                            @error('ftberkas_siswa')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3 mb-4">
                                            <label class="form-label" for="billing-address">Prestasi <small>(jika
                                                    ada)</small></label>
                                            <div class="input-group">
                                                <span class="input-group-text">Upload</span>
                                                <div class="form-file">
                                                    <input type="file" class="form-file-input form-control"
                                                        name="ftprestasi" value="{{ old('ftprestasi') }}" accept="application/pdf" >
                                                </div>
                                            </div>
                                            <small class="text-danger">Format: PDF</small>
                                            @error('ftprestasi')
                                                <div class="alert alert-warning" role="alert">
                                                    <strong>Peringatan!</strong>
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row my-4">
                        <div class="col">
                            <div class="text-end mt-2 mt-sm-0">
                                <button type="submit" name="add" class="btn btn-primary">Buat Pendaftaran</button>
                            </div>
                        </div>
                        <!-- end col -->
                    </div>
                    <!-- end row-->
                </div>
        </form>
    </div>
    <!-- end row -->
@endsection

@section('footer')
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let searchTimeout = null;
    let isSavingSekolah = false;
    const searchInput = $('#sekolah-search');
    const resultsDiv = $('#sekolah-results');
    const loadingDiv = $('#sekolah-loading');
    const selectedDiv = $('#sekolah-selected');
    
    // Validasi form sebelum submit
    $('form').on('submit', function(e) {
        const sekolahId = $('#sekolah-id').val();
        
        if (!sekolahId || sekolahId === '') {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Sekolah Belum Dipilih',
                text: 'Silakan pilih sekolah terlebih dahulu dari hasil pencarian.',
                confirmButtonText: 'OK'
            });
            $('#sekolah-search').focus();
            return false;
        }
        
        if (isSavingSekolah) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Mohon Tunggu',
                text: 'Sedang menyimpan data sekolah...',
                confirmButtonText: 'OK'
            });
            return false;
        }
        
        return true;
    });
    
    // Handle input untuk pencarian
    searchInput.on('input', function() {
        const keyword = $(this).val().trim();
        
        // Clear timeout sebelumnya
        if (searchTimeout) {
            clearTimeout(searchTimeout);
        }
        
        // Sembunyikan hasil jika kurang dari 3 karakter
        if (keyword.length < 3) {
            resultsDiv.hide().empty();
            return;
        }
        
        // Delay pencarian untuk mengurangi request
        searchTimeout = setTimeout(function() {
            searchSekolah(keyword);
        }, 500);
    });
    
    // Fungsi pencarian sekolah
    function searchSekolah(keyword) {
        loadingDiv.show();
        resultsDiv.hide().empty();
        
        $.ajax({
            url: '{{ route("api.cari-sekolah") }}',
            method: 'GET',
            data: { sekolah: keyword },
            success: function(data) {
                loadingDiv.hide();
                
                if (data && data.length > 0) {
                    let html = '';
                    data.forEach(function(sekolah) {
                        html += `
                            <div class="sekolah-item p-2 border-bottom" 
                                style="cursor: pointer;" 
                                data-npsn="${sekolah.npsn || ''}"
                                data-nama="${sekolah.sekolah || ''}"
                                data-alamat="${sekolah.alamat_jalan || ''}"
                                data-kota="${sekolah.kabupaten_kota || ''}"
                                data-kecamatan="${sekolah.kecamatan || ''}"
                                data-propinsi="${sekolah.propinsi || ''}">
                                <div class="fw-bold">${sekolah.sekolah || 'N/A'}</div>
                                <small class="text-muted d-block">NPSN: ${sekolah.npsn || 'N/A'}</small>
                                <small class="text-muted d-block">${sekolah.alamat_jalan || ''}, ${sekolah.kecamatan || ''}</small>
                                <small class="text-muted">${sekolah.kabupaten_kota || ''}, ${sekolah.propinsi || ''}</small>
                            </div>
                        `;
                    });
                    resultsDiv.html(html).show();
                } else {
                    resultsDiv.html('<div class="p-3 text-muted text-center">Tidak ada sekolah ditemukan</div>').show();
                }
            },
            error: function() {
                loadingDiv.hide();
                resultsDiv.html('<div class="p-3 text-danger text-center">Gagal mengambil data</div>').show();
            }
        });
    }
    
    // Handle klik pada item sekolah
    $(document).on('click', '.sekolah-item', function() {
        const npsn = $(this).data('npsn');
        const nama = $(this).data('nama');
        const alamat = $(this).data('alamat');
        const kota = $(this).data('kota');
        const kecamatan = $(this).data('kecamatan');
        const propinsi = $(this).data('propinsi');
        
        const alamatLengkap = [alamat, kecamatan].filter(Boolean).join(', ');
        const kotaLengkap = [kota, propinsi].filter(Boolean).join(', ');
        
        // Set hidden fields
        $('#sekolah-npsn').val(npsn);
        $('#sekolah-nama').val(nama);
        $('#sekolah-alamat').val(alamatLengkap);
        $('#sekolah-kota').val(kotaLengkap);
        
        // Update display
        searchInput.val(nama).prop('readonly', true);
        $('#selected-npsn').text(npsn);
        $('#selected-alamat').text(alamatLengkap);
        $('#selected-kota').text(kotaLengkap);
        
        // Sembunyikan hasil, tampilkan info
        resultsDiv.hide().empty();
        selectedDiv.show();
        
        // Ambil atau buat sekolah di database lokal
        getOrCreateSekolah(npsn, nama, alamatLengkap, kotaLengkap);
    });
    
    // Fungsi untuk mendapatkan atau membuat sekolah di database lokal
    function getOrCreateSekolah(npsn, nama, alamat, kota) {
        isSavingSekolah = true;
        $('#sekolah-selected').append('<div id="sekolah-saving" class="text-info mt-1"><small><i class="fa fa-spinner fa-spin"></i> Menyimpan data sekolah...</small></div>');
        
        $.ajax({
            url: '{{ route("api.get-or-create-sekolah") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                npsn: npsn,
                nama_sekolah: nama,
                alamat: alamat,
                kota: kota
            },
            success: function(response) {
                isSavingSekolah = false;
                $('#sekolah-saving').remove();
                
                if (response.success && response.id != null && response.id !== '') {
                    $('#sekolah-id').val(response.id);
                    $('#sekolah-selected').append('<div id="sekolah-saved" class="text-success mt-1"><small><i class="fa fa-check"></i> Sekolah tersimpan</small></div>');
                    console.log('Sekolah ID: ' + response.id);
                } else {
                    if (response.success && (response.id == null || response.id === '')) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Data sekolah tidak mendapat ID. Silakan coba lagi atau pilih sekolah lain.',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: response.message || 'Gagal menyimpan data sekolah. Silakan coba lagi.',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            },
            error: function(xhr) {
                isSavingSekolah = false;
                $('#sekolah-saving').remove();
                console.error('Gagal menyimpan sekolah:', xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal menyimpan data sekolah ke database.',
                    confirmButtonText: 'OK'
                });
            }
        });
    }
    
    // Sembunyikan hasil saat klik di luar
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#sekolah-search, #sekolah-results').length) {
            resultsDiv.hide();
        }
    });
    
    // Focus kembali tampilkan hasil jika ada
    searchInput.on('focus', function() {
        if (resultsDiv.children().length > 0 && !$(this).prop('readonly')) {
            resultsDiv.show();
        }
    });
});

// Fungsi untuk menghapus pilihan sekolah
function clearSekolahSelection() {
    $('#sekolah-search').val('').prop('readonly', false);
    $('#sekolah-id').val('');
    $('#sekolah-npsn').val('');
    $('#sekolah-nama').val('');
    $('#sekolah-alamat').val('');
    $('#sekolah-kota').val('');
    $('#sekolah-selected').hide();
    $('#sekolah-saving').remove();
    $('#sekolah-saved').remove();
    $('#sekolah-search').focus();
}
</script>
@endpush
