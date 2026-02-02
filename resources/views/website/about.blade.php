@extends('website.layout')


@section('content')
    <!-- Hero Section -->
    <section class="position-relative">
        <img src="https://www.diamondnco.id/uploads/wedding-organizer-menyelami-tugas-dan-tanggung-jawab-serta-hal-yang-berkaitan-lainnya-553-2023-12-06-162159.jpg"
            class="w-100" style="height: 400px; object-fit: cover;">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

        <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
            <img src="https://via.placeholder.com/120" class="rounded-circle border border-4 border-white mb-3">
            <h1 class="fw-bold">Eternal Wedding Organizer</h1>
            <p class="fst-italic">“Mewujudkan Pernikahan Impian Anda”</p>
            <a href="#booking" class="btn btn-outline-light mt-3">
                <i class="bi bi-calendar-heart"></i> Booking Sekarang
            </a>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3 text-center">💖 Tentang Kami</h3>
                        <p class="text-muted text-center">
                            Eternal Wedding Organizer adalah wedding organizer profesional yang
                            berpengalaman dalam menangani pernikahan adat, modern, dan internasional.
                            Kami hadir untuk memastikan hari bahagia Anda berjalan sempurna dan tak terlupakan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan -->
    <section class="container pb-5">
        <h3 class="fw-bold text-center mb-4">✨ Layanan Kami</h3>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-heart-fill fs-1 text-danger"></i>
                        <h5 class="mt-3 fw-bold">Full Wedding Service</h5>
                        <p class="text-muted small">
                            Perencanaan lengkap dari awal hingga hari H pernikahan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-flower1 fs-1 text-warning"></i>
                        <h5 class="mt-3 fw-bold">Dekorasi & Konsep</h5>
                        <p class="text-muted small">
                            Dekorasi elegan sesuai konsep dan tema pernikahan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-camera-reels fs-1 text-primary"></i>
                        <h5 class="mt-3 fw-bold">Dokumentasi</h5>
                        <p class="text-muted small">
                            Foto dan video profesional untuk mengabadikan momen spesial.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Paket Wedding -->
    <section class="bg-white py-5">
        <div class="container">
            <h3 class="fw-bold text-center mb-4">Paket Wedding</h3>
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <img class="w-100 h-50" src="{{ asset('/storage') }}/{{ $produk[0]->foto }}" alt="">
                            <h5 class="fw-bold">{{ $produk[0]->nama }}</h5>
                            <h3 class="text-primary">@currency($produk[0]->harga)</h3>
                            {!! \Illuminate\Support\Str::words($produk[0]->deskripsi, 10, '...') !!}
                            {{-- <ul class="list-unstyled small text-muted my-3"> --}}

                            {{-- {!! $produk[0]->deskripsi !!} --}}
                            {{-- <li>✔ Wedding Planner</li>
                                <li>✔ MC & Rundown</li>
                                <li>✔ Basic Dekorasi</li> --}}
                            {{-- </ul> --}}
                            <br>

                            <a href="{{ url('/order-product') }}/{{ $produk[0]->id }}" class="btn btn-outline-primary">Pilih
                                Paket</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 border-primary">
                        <div class="card-body text-center">
                            <img class="w-100 h-50" src="{{ asset('/storage') }}/{{ $produk[1]->foto }}" alt="">
                            {{-- <span class="badge bg-primary mb-2"></span> --}}
                            <h5 class="fw-bold">{{ $produk[1]->nama }}</h5>
                            <h3 class="text-primary">@currency($produk[1]->harga)</h3>
                            {!! \Illuminate\Support\Str::words($produk[1]->deskripsi, 10, '...') !!}
                            {{-- <ul class="list-unstyled small text-muted my-3">
                                <li>✔ Full WO</li>
                                <li>✔ Premium Dekorasi</li>
                                <li>✔ Foto & Video</li>
                            </ul> --}}
                            <a href="{{ url('/order-product') }}/{{ $produk[1]->id }}" class="btn btn-primary">Pilih
                                Paket</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <img class="w-100 h-50" src="{{ asset('/storage') }}/{{ $produk[2]->foto }}" alt="">
                            <h5 class="fw-bold">{{ $produk[2]->nama }}</h5>
                            <h3 class="text-primary">@currency($produk[2]->harga)</h3>
                            {!! \Illuminate\Support\Str::words($produk[2]->deskripsi, 10, '...') !!}
                            {{-- {!! $produk[2]->deskripsi !!} --}}
                            {{-- <ul class="list-unstyled small text-muted my-3">
                                <li>✔ All Inclusive</li>
                                <li>✔ Luxury Decor</li>
                                <li>✔ Exclusive Vendor</li>
                            </ul> --}}
                            <br>
                            <a href="{{ url('/order-product') }}/{{ $produk[2]->id }}"
                                class="btn btn-outline-primary">Pilih Paket</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section id="booking" class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <h4 class="fw-bold mb-3">📞 Hubungi Kami</h4>
                        <p class="text-muted">Konsultasi gratis untuk hari bahagia Anda</p>
                        <div class="d-grid gap-2">
                            <a href="https://wa.me/+6282285121634" class="btn btn-success">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                            <a target="_blank" href="https://www.instagram.com/nandaanisamakeup?igsh=b2pkdTJ0MWVoYzdl"
                                class="btn btn-outline-dark">
                                <i class="bi bi-instagram"></i> Instagram
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
