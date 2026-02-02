@extends('admin-views.layout')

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
                <div class="table-responsie">
                    {{ $dataTable->table(['class' => 'table table-bordered table-striped'], true) }}
                </div>
                {{-- <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kode Pesanan</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Status</th>
                            <th>Aksi</th>

                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $nomor = 1; 
                        @endphp
                        @foreach ($dataOrder as $order)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $order->user_id }}</td>
                                <td>{{ $order->kode_pesanan }}</td>
                                <td>{{ $order->produk->nama }}</td>
                                <td>@currency($order->produk->harga)</td>
                                <td>{{ $order->tanggal_pelaksanaan }}</td>
                                <td><span
                                        class="badge @if ($order->status == 'Pending') bg-primary @endif @if ($order->status == 'Done') bg-success @endif text-white">{{ $order->status }}</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary">Accept</button>
                                    <button class="btn btn-sm btn-danger">Reject</button>
                                    <a href="{{ url('/admin/detail-order') }}/{{ $order->id }}"
                                        class="btn btn-sm btn-success">Detail</a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table> --}}
            </div>
        </div>
    </div>
    @push('scripts')
        {{ $dataTable->scripts() }}
    @endpush
@endsection
