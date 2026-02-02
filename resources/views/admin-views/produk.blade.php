@extends('admin-views.layout')

@section('content')
    <div class="row">
        <div class="card w-100">
            <div class="card-body">
                <h3>Produk</h3>
                <a href="/admin/form-tambah-produk" class="btn btn-sm btn-success mb-2">Tambah</a>
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session('error-message'))
                    <div class="alert alert-danger">
                        {{ session('message') }}
                    </div>
                @endif
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Satuan</th>
                            {{-- <th>Stok</th> --}}
                            <th>Deskripsi</th>
                            {{-- <th>Status Produk</th> --}}
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php

                            $nomor = 1;
                        @endphp
                        @foreach ($dataProduk as $row)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->harga }}</td>
                                <td>{{ $row->satuan }}</td>
                                {{-- <td>{{ $row->stok }}</td> --}}
                                <td>{!! $row->deskripsi !!}</td>
                                <td>
                                    <a href="{{ url('/admin/produk/edit') }}/{{ $row->id }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <div id="modal-container"></div>
@endsection
