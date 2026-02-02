@extends('client-views.layout')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card w-100">
                <div class="card-header">
                    <h3>Upload Bukti Pembayaran</h3>
                </div>
                <div class="card-body">
                    <form action="{{ url('/client/upload-bukti-bayar') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        @if ($order->payment == null)
                            <div class="alert alert-info">
                                Silahkan melakukan pelunasan lalu upload bukti pelunasan ke aplikasi
                                agar segera kami tindak
                                lanjuti!
                            </div>
                        @else
                            @if ($order->payment->status == 'Accept')
                                <div class="alert alert-success">
                                    Selamat, pembayaran anda sudah diverifikasi!.Terima kasih sudah menggunakan jasa layanan
                                    kami!
                                </div>
                            @endif

                            @if ($order->payment->status == 'Reject')
                                <div class="alert alert-danger">
                                    Mohon maaf pembayaran anda gagal diverifikasi. silahkan kirim ulang bukti pembayaran
                                    valid!
                                </div>
                            @endif

                            @if ($order->payment->status == 'Pending')
                                <div class="alert alert-info">
                                    Terima kasih sudah mengupload bukti pembayaran. silahkan menunggu verifikasi dari admin!
                                </div>
                            @endif
                        @endif

                        <label for="" class="form-label">Kode Pesanan</label>
                        <input type="text" value="{{ $order->kode_pesanan }}" class="form-control mb-3"
                            name="kode_pesanan" readonly>

                        @if ($order->payment == null)
                            <label for="" class="form-label">File Bukti Pembayaran</label>
                            <input type="file"
                                class="form-control mb-3 @error('file_bukti')
                            is-invalid
                        @enderror"
                                name="file_bukti">
                            @error('file_bukti')
                                <div class="invalid-feedback mb-3">
                                    {{ $message }}
                                </div>
                            @enderror
                            <button class="btn btn-success">Kirim</button>
                        @else
                            <div @class([
                                'alert',
                                'alert-success' => $order->status == 'Done',
                                'alert-danger' => $order->status == 'Pending',
                                'alert-primary' => $order->status == 'Paid',
                            ])>{{ $order->status }}</div>
                            <img class="mb-3 w-100 h-50" src="{{ asset('/storage') }}/{{ $order->payment->file }}"
                                alt=""> <br>
                        @endif


                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-bank2 fs-4"></i>
                    </div>
                    <h5 class="ms-3 mb-0">Detail Rekening</h5>
                </div>

                <div class="border rounded p-3">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Bank</span>
                        <span>BRI</span>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <span class="fw-bold">No. Rekening</span>
                        <span class="text-primary fw-bold">1122334455</span>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <span class="fw-bold">Atas Nama</span>
                        <span>Indra Pratama</span>
                    </div>
                </div>

                <button class="btn btn-primary w-100 mt-3">
                    Copy Rekening
                </button>
            </div>

        </div>
    </div>
@endsection
