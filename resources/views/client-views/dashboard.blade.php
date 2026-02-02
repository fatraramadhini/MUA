@extends('client-views.layout')

@section('content')
    @push('css')
        <style>
            body {
                min-height: 100vh;
                background: linear-gradient(135deg, #f8e1e7, #fdf6f0);
            }

            .welcome-card {
                border: none;
                border-radius: 20px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            }

            .welcome-title {
                font-family: 'Georgia', serif;
                letter-spacing: 1px;
            }
        </style>
    @endpush

    <div class="row">
        <div class="container d-flex align-items-center justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card welcome-card text-center p-4 p-md-5">

                    <div class="mb-4">
                        <span class="fs-1">💐</span>
                    </div>

                    <h1 class="welcome-title fw-bold mb-3">
                        Selamat Datang
                    </h1>

                    <p class="fs-5 text-muted mb-4">
                        di Sistem Pemesanan <br>
                        <strong>Wedding Organizer Nanda Anisa</strong>
                    </p>

                    <hr class="my-4">

                    <p class="text-secondary">
                        Kami siap membantu mewujudkan momen pernikahan impian Anda
                        dengan layanan terbaik dan penuh cinta.
                    </p>

                    {{-- <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
                        <a href="#" class="btn btn-primary px-4 rounded-pill">
                            Mulai Pemesanan
                        </a>
                        <a href="#" class="btn btn-outline-secondary px-4 rounded-pill">
                            Lihat Paket
                        </a>
                    </div> --}}

                </div>
            </div>
        </div>

        {{-- <div class="card w-100">
            <div class="card-body">
                <h1>Dashboard</h1>

            </div>
        </div> --}}
    </div>
@endsection
