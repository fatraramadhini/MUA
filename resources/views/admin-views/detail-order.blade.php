@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card w-100">
                <div class="card-header">
                    <h3>Detail Order</h3>
                </div>
                <div class="card-body">

                    <form action="{{ url('/admin/accept-bukti-bayar') }}" method="POST">
                        <h4 class="mb-3">Data Pemesan</h4>
                        <div class="row">

                            <div class="col-sm-6">
                                <label for="" class="form-label">Nama Pemesan</label>
                                <input type="text" class="form-control mb-3" value="{{ $order->user->username }}"
                                    readonly>
                            </div>

                            <div class="col-sm-6">
                                <label for="" class="form-label">Email Pemesan</label>
                                <input type="text" class="form-control mb-3" value="{{ $order->user->user_data->email }}"
                                    readonly>
                            </div>

                            <div class="col-sm-6">
                                <label for="" class="form-label">Nama Pemesan</label>
                                <input type="text" class="form-control mb-3" value="{{ $order->user->user_data->no_hp }}"
                                    readonly>
                            </div>

                            <div class="col-sm-6">
                                <label for="" class="form-label">Alamat Pemesan</label>
                                <input type="text" class="form-control mb-3"
                                    value="{{ $order->user->user_data->alamat }}" readonly>
                            </div>

                            {{-- <div class="col-sm-6">
                                <label for="" class="form-label">Alamat Pemesan</label>
                                <input type="text" class="form-control mb-3"
                                    value="{{ $order->user->user_data->alamat }}" readonly>
                            </div> --}}

                        </div>

                        <h4 class="mb-3">Data Order</h4>
                        <div class="row">

                            <div class="col-sm-6">
                                <label for="" class="form-label">Nama Pesanan</label>
                                <input type="text" class="form-control mb-3" value="{{ $order->produk->nama }}" readonly>
                            </div>

                            <div class="col-sm-6">
                                <label for="" class="form-label">Kode Pesanan</label>
                                <input type="text" class="form-control mb-3" value="{{ $order->kode_pesanan }}" readonly>
                            </div>

                            <div class="col-sm-6">
                                <label for="" class="form-label">Harga Pesanan</label>
                                <input type="text" class="form-control mb-3" value="{{ $order->produk->harga }}"
                                    readonly>
                            </div>

                            <div class="col-sm-6">
                                <label for="" class="form-label">Tanggal Pelaksanaan</label>
                                <input type="text" class="form-control mb-3" value="{{ $order->tanggal_pelaksanaan }}"
                                    readonly>
                            </div>

                            <div class="col-sm-6">
                                <label for="" class="form-label">Lokasi Pelaksanaan</label>
                                <textarea class="form-control mb-3" rows="3" readonly>{{ $order->lokasi_pelaksanaan }}</textarea>
                            </div>
                        </div>

                        @if ($order->status == 'Pending')
                            <label for="" class="form-label">Status</label>
                            <div class="alert alert-danger">{{ $order->status }}</div>
                        @endif

                        @if ($order->status == 'Done')
                            <label for="" class="form-label">Status</label>
                            <div class="alert alert-success">{{ $order->status }}</div>
                        @endif

                        @if ($order->payment != null)
                            <label for="" class="form-label">Bukti Pembayaran</label>
                            <img class="w-100 h-50" src="{{ asset('/storage') }}/{{ $order->payment->file }}"
                                alt="">
                        @endif

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
