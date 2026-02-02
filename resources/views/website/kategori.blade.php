@extends('website.layout')


@section('content')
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

                                    {{-- <div class="badge bg-info">Stok : {{ $produk->stok }}</div> --}}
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
                                {{-- @if ($produk->status == 'Ready')
                                    <a class="btn btn-light px-3"
                                        href="{{ url('/detail') }}/{{ $produk->id }}">Lihat
                                        Selengkapnya<i class="bi bi-chevron-double-right ms-1"></i></a>
                                @else
                                    <div class="alert alert-danger">
                                        Produk Sedang Digunakan
                                    </div>
                                @endif --}}
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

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
    <!-- Service End -->
@endsection
