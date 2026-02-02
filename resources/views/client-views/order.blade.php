@extends('client-views.layout')

@section('content')
    <div class="row">
        <div class="card w-100">
            <div class="card-body">
                <h1>Data Order</h1>
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kode Pesanan</th>
                            <th>Nama Produk</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Status Order</th>
                            <th>Status Pembayaran</th>
                            <th>Aksi</th>

                        </tr>
                    </thead>

                    <tbody>
                        <?php $nomor = 1; ?>
                        @foreach ($dataOrder as $order)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $order->user->username }}</td>
                                <td>{{ $order->kode_pesanan }}</td>
                                <td>{{ $order->produk->nama }}</td>
                                <td>{{ $order->tanggal_pelaksanaan }}</td>

                                <td><span @class([
                                    'badge text-white',
                                    'bg-secondary' => $order->status == 'Pending',
                                    'bg-primary' => $order->status == 'Paid',
                                    'bg-success' => $order->status == 'Done',
                                ])>{{ $order->status }}</span></td>

                                <td>

                                    @if ($order->payment == null)
                                        <span class="badge bg-danger text-white">Not Uploaded</span>
                                    @else
                                        @switch($order->payment->status)
                                            @case('Accept')
                                                <span class="badge bg-success text-white">{{ $order->payment->status }}</span>
                                            @break

                                            @case('Pending')
                                                <span class="badge bg-warning text-white">{{ $order->payment->status }}</span>
                                            @break

                                            @case('Reject')
                                                <span class="badge bg-danger text-white">{{ $order->payment->status }}</span>
                                            @break

                                            @default
                                        @endswitch
                                    @endif




                                </td>


                                <td>
                                    <a href="{{ url('/client/form-upload-bukti-bayar') }}/{{ $order->kode_pesanan }}"
                                        title="upload bukti pembayaran" class="btn text-white btn-sm btn-primary">Upload</a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
