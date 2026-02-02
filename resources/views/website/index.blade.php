@extends('website.layout')

@section('content')
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-6 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active" aria-current="true"
                    aria-label="Slide 1">
                    <img class="hero" src="/assets-website/img/hero-wo-1.jpeg" alt="Image">
                </button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1" aria-label="Slide 2">
                    <img class="hero" src="/assets-website/img/hero-wo-2.jpeg" alt="Image">
                </button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="2" aria-label="Slide 3">
                    <img class="hero" src="/assets-website/img/hero-wo-3.jpeg" alt="Image">
                </button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="/assets-website/img/hero-wo-1.jpeg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-1 text-uppercase text-white mb-4 animated zoomIn">Best Solutions Of Wedding
                            Organizer
                        </h1>
                        <a href="#" class="btn btn-primary py-3 px-4">Explore More</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="/assets-website/img/hero-wo-2.jpeg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-1 text-uppercase text-white mb-4 animated zoomIn">Best Solutions Of Wedding
                            Organizer
                        </h1>
                        <a href="#" class="btn btn-primary py-3 px-4">Explore More</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="/assets-website/img/hero-wo-3.jpeg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-1 text-uppercase text-white mb-4 animated zoomIn">Best Solutions Of Wedding
                            Organizer
                        </h1>
                        <a href="#" class="btn btn-primary py-3 px-4">Explore More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- About Start -->
    <div class="container-fluid pt-6 pb-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="about-img">
                        <img class="img-fluid w-100" src="/assets-website/img/wedding.jpg">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <h1 class="display-6 text-uppercase mb-4">WEDDING ORGANIZER NANDA ANNISA</h1>
                    <p class="mb-4">Kami adalah Wedding Organizer profesional yang siap membantu
                        mewujudkan
                        pernikahan impian Anda menjadi kenyataan. Dengan perencanaan yang matang, tim berpengalaman, dan
                        perhatian terhadap setiap detail, kami menghadirkan acara pernikahan yang elegan, rapi, dan
                        berkesan. Mulai dari konsep, dekorasi, vendor, hingga koordinasi hari-H, kami pastikan semuanya
                        berjalan lancar agar Anda dapat menikmati momen bahagia tanpa rasa khawatir.</p>
                    {{-- <div class="row g-5 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 btn-xl-square bg-light me-3">
                                    <i class="fa fa-users-cog fa-2x text-primary"></i>
                                </div>
                                <h5 class="lh-base text-uppercase mb-0">Certified Expert & Team</h5>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 btn-xl-square bg-light me-3">
                                    <i class="fa fa-tachometer-alt fa-2x text-primary"></i>
                                </div>
                                <h5 class="lh-base text-uppercase mb-0">Fast & Reliable Services</h5>
                            </div>
                        </div>
                    </div> --}}
                    <div class="border border-5 border-primary p-4 text-center mb-4">
                        <h4 class="lh-base text-uppercase mb-0">Menuju Halal, Kami Dampingi dengan Amanah.</h4>
                    </div>
                    <p><i class="fa fa-check-square text-primary me-3"></i>Dirancang dengan Cinta, Dieksekusi dengan
                        Profesional.
                    </p>
                    <p><i class="fa fa-check-square text-primary me-3"></i>Mengikat Janji dalam Momen Penuh Arti.
                    </p>
                    <p><i class="fa fa-check-square text-primary me-3"></i>Merangkai Akad dalam Keindahan dan
                        Ketulusan.
                    </p>

                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Service Start -->
    <div class="container-fluid service pt-6 pb-6">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="display-6 text-uppercase mb-5">Layanan Kami</h1>
            </div>
            <div class="row g-4">
                @foreach ($dataProduk as $produk)
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="service-item">
                            <div class="service-inner pb-5">
                                <img class="img-fluid w-100" style="height: 50vh"
                                    src="{{ asset('storage/' . $produk->foto) }}" alt="">
                                <div class="service-text px-5 pt-4">
                                    <h5 class="text-uppercase">{{ $produk->nama }}</h5>
                                    <p>@currency($produk->harga)/{{ $produk->satuan }}</p>
                                    {{-- <p>{!! \Illuminate\Support\Str::words($produk->deskripsi, 10, '...') !!}
                                    </p> --}}

                                    @if ($produk->kategori == 'Baju' || $produk->kategori == 'Hantaran')
                                        <div class="badge bg-info">Stok : {{ $produk->stok }}</div>
                                    @endif

                                </div>

                                <div class="row m-2">
                                    <div class="col-md-12 d-flex">
                                        <input type="date" id="tanggal-{{ $produk->id }}" class="form-control me-1">
                                        <button class="btn btn-sm btn-success"
                                            onclick="checkBarang('{{ $produk->id }}')">Check</button>
                                    </div>

                                </div>
                                <a class="btn btn-light px-3" href="{{ url('/detail') }}/{{ $produk->id }}">Lihat
                                    Selengkapnya<i class="bi bi-chevron-double-right ms-1"></i></a>

                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
    <!-- Service End -->

    <div class="container">
        <!-- Modal -->
        <div class="modal modal-lg fade" id="modal-check" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Data Pemesanan</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Tanggal Pelaksanaan</th>

                                </tr>
                            </thead>

                            <tbody id="body">

                            </tbody>
                        </table>
                    </div>
                    {{-- <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
