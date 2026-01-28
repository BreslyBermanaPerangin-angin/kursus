<!--Buat Peserta-->
<div class="row page-titles" style="border-radius: 0%">
    <ol class="breadcrumb">
        <li class="breadcrumb-item active" style="color: var(--primary)"><a href="dashboard"
                style="color: var(--primary)">Beranda</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Bimbel Cosinus Medan</a></li>
    </ol>
</div>
<div class="row">
    <div class="col-xl-7">
        <div class="card transparent-card">
            <div class="bootstrap-carousel">
                <div id="carouselExampleIndicators2" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="0"
                            class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="1"
                            aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="2"
                            aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img class="d-block w-100" src="{{ asset('sipenmaru/images/banner-bimbel(1).jpeg') }}"
                                alt="First slide">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="{{ asset('sipenmaru/images/banner-bimbel(2).jpeg') }}"
                                alt="Second slide">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="{{ asset('sipenmaru/images/banner-bimbel(3).jpeg') }}"
                                alt="Third slide">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators2"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators2"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="row">
            <div class="card transparent-card">
                <div class="widget-stat card bg-primary" style="border-radius: 0%">
                    <div class="card-body  p-4">
                        <div class="media">
                            <span class="me-3">
                                <i class="la la-users"></i>
                            </span>
                            <div class="media-body text-white">
                                <p class="mb-1">Total Peserta Bimbel</p>
                                <h3 class="text-white">{{ number_format($totalPesertaBimbel ?? 0, 0, ',', '.') }}</h3>
                                <div class="progress mb-2 bg-secondary">
                                    <div class="progress-bar progress-animated bg-light" style="width: 80%"></div>
                                </div>
                                <small>Tahun {{ $tahunIni ?? now()->year }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: -2.7rem">
            <div class="card transparent-card">
                <div class="widget-stat card bg-warning" style="border-radius: 0%">
                    <div class="card-body p-4">
                        <div class="media">
                            <span class="me-3">
                                <i class="la la-user"></i>
                            </span>
                            <div class="media-body text-white">
                                <p class="mb-1">Pendaftar Baru</p>
                                <h3 class="text-white">{{ number_format($pendaftarTahunIni ?? 0, 0, ',', '.') }}</h3>
                                <div class="progress mb-2 bg-primary">
                                    <div class="progress-bar progress-animated bg-light" style="width: 50%"></div>
                                </div>
                                <small>di tahun {{ $tahunIni ?? now()->year }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Program Kursus</h4>
            <small class="text-muted d-none d-sm-inline">Geser ke samping untuk melihat semua materi</small>
        </div>
        <div class="dashboard-kursus-strip">
            @foreach ($kursus as $x)
                <div class="dashboard-kursus-card">
                    <div class="new-arrival-product">
                        <div class="new-arrivals-img-contnent">
                            <div class="kursus-thumb">
                                <img class="kursus-thumb__img" src="{{ asset(str_replace(' ', '%20', $x->foto_kursus)) }}"
                                    alt="{{ $x->nama_kursus }}" loading="lazy" decoding="async">
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-kursus-card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div>
                                <div class="dashboard-kursus-title">{{ $x->nama_kursus }}</div>
                                <div class="dashboard-kursus-meta dashboard-kursus-meta-row">
                                    <span>Program: <strong>{{ $x->jenjang_kursus }}</strong></span>
                                    <span>Pengajar: <strong>{{ $x->pengajar }}</strong></span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-xs btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target=".detail{{ $x->id }}">
                                Detail
                            </button>
                        </div>
                        <div class="dashboard-kursus-meta dashboard-kursus-meta-row mt-2">
                            <span>Jadwal: <strong>{{ $x->hari }}</strong></span>
                            <span>Jam: <strong>{{ $x->jam }}</strong></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Modal detail untuk setiap materi --}}
@foreach ($kursus as $x)
    <div class="modal fade detail{{ $x->id }}" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Materi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <p><b>Nama</b></p>
                            <p><b>Program</b></p>
                            <p><b>Pengajar</b></p>
                            <p><b>Jadwal</b></p>
                            <p><b>Biaya</b></p>
                            <p><b>Contoh Materi</b></p>
                        </div>
                        <div class="col-md-7">
                            <p>: {{ $x->nama_kursus }}</p>
                            <p>: {{ $x->jenjang_kursus }}</p>
                            <p>: {{ $x->pengajar }}</p>
                            <p>: {{ $x->hari }} • {{ $x->jam }}</p>
                            <p>: {{ $x->harga_kursus }}</p>
                            <p>: <a href="{{ $x->contoh_game }}" target="_blank" rel="noopener">Link materi</a></p>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 d-flex">
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
@endforeach

<div class="row">
    <div class="card transparent-card">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-3 col-lg-6  col-md-6 col-xxl-5 ">
                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane fade show active" id="first">
                                        <img class="img-fluid" src="{{ asset('sipenmaru/images/brosur.png') }}"
                                            alt="">
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <!--Tab slider End-->
                            <div class="col-xl-9 col-lg-6  col-md-6 col-xxl-7 col-sm-12">
                                <div class="product-detail-content">
                                    <!--Product details-->
                                    <div class="new-arrival-content pr">
                                        <h3>Ketentuan Pendaftaran Bimbel Cosinus Medan</h3>
                                        <div class="custom-tab-1">
                                            <h4 class="text-primary mb-4">Persyaratan:</h4>
                                            <ul class="list-inline">
                                                <li class="list-inline-item">1. Siswa/Siswi SMA/SMK/MA/Sederajat kelas
                                                    10, 11, atau 12</li><br>
                                                <li class="list-inline-item">2. Mengisi formulir pendaftaran online</li>
                                                <br>
                                                <li class="list-inline-item">3. Melampirkan Slip Gaji Orangtua (Optional
                                                    untuk beasiswa)</li><br>
                                                <li class="list-inline-item">4. Melampirkan pas foto 3x4 (1 lembar)</li>
                                                <br>
                                                <li class="list-inline-item">5. Melampirkan fotokopi Raport & Sertifikat
                                                    Prestasi (jika ada)</li><br>
                                            </ul>
                                        </div>
                                        <h4 class="text-primary mb-4">Program Bimbingan:</h4>
                                        <ul class="list-inline">
                                            <li class="list-inline-item">- Persiapan UTBK-SNBT</li><br>
                                            <li class="list-inline-item">- Bimbingan Ujian Mandiri PTN</li><br>
                                            <li class="list-inline-item">- Try Out Berkala</li><br>
                                            <li class="list-inline-item">- Konsultasi Pemilihan Jurusan</li><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- review -->
            <div class="modal fade" id="reviewModal">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Review</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="text-center mb-4">
                                    <img class="img-fluid rounded" width="78" src="images/avatar/1.jpg"
                                        alt="DexignZone">
                                </div>
                                <div class="mb-3">
                                    <div class="rating-widget mb-4 text-center">
                                        <!-- Rating Stars Box -->
                                        <div class="rating-stars">
                                            <ul id="stars">
                                                <li class="star" title="Poor" data-value="1">
                                                    <i class="fa fa-star fa-fw"></i>
                                                </li>
                                                <li class="star" title="Fair" data-value="2">
                                                    <i class="fa fa-star fa-fw"></i>
                                                </li>
                                                <li class="star" title="Good" data-value="3">
                                                    <i class="fa fa-star fa-fw"></i>
                                                </li>
                                                <li class="star" title="Excellent" data-value="4">
                                                    <i class="fa fa-star fa-fw"></i>
                                                </li>
                                                <li class="star" title="WOW!!!" data-value="5">
                                                    <i class="fa fa-star fa-fw"></i>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" placeholder="Comment" rows="5"></textarea>
                                </div>
                                <button class="btn btn-success btn-block">RATE</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>