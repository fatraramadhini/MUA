@extends('website.layout')

@section('content')
    <!-- About Start -->
    <div class="container-fluid pt-6 pb-6">
        <div class="container">



            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Detail Produk</h4>
                        </div>
                        <div class="card-body">

                            <label for="" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control mb-3" value="{{ $product->nama }}" readonly>
                            <label for="" class="form-label">Harga Produk</label>
                            <input type="text" class="form-control mb-3" value="@currency($product->harga)" readonly>
                            <label for="" class="form-label">Satuan Produk</label>
                            <input type="text" class="form-control mb-3" value="{{ $product->satuan }}" readonly>
                            <label for="" class="form-label">Stok</label>
                            <input type="text" class="form-control mb-3" value="{{ $product->stok }}" readonly>

                            <label for="" class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control" cols="30" rows="10" readonly>{!! $product->deskripsi !!}</textarea>

                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Pemesanan</h4>
                        </div>
                        <div class="card-body">


                            @if (session('error-message'))
                                <div class="alert alert-danger">
                                    {{ session('error-message') }}
                                </div>
                            @endif
                            <form action="{{ route('store.order') }}" method="POST">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $product->id }}">


                                <label for="" class="form-label">Tanggal Pelaksanaan</label>
                                <input type="datetime-local" name="tanggal_pelaksanaan"
                                    class="form-control mb-3 @error('tanggal_pelaksanaan')
                                        is-invalid
                                    @enderror">

                                @error('tanggal_pelaksanaan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <label for="" class="form-label">Nomor Telepon</label>
                                <input type="number" name="nomor_telpon"
                                    class="form-control mb-3 @error('nomor_telpon')
                                        is-invalid
                                    @enderror">

                                <label for="" class="form-label">Lokasi Pelaksanaan</label>
                                <textarea class="form-control mb-3" name="lokasi_pelaksanaan" cols="30" rows="5"></textarea>

                                <label for="" class="form-label">Pesan</label>
                                <textarea class="form-control mb-3" name="message" cols="30" rows="5"></textarea>

                                <label for="" class="form-label">Latitude</label>
                                <input type="text" id="latitude" readonly name="latitude"
                                    class="form-control mb-3 @error('tanggal_pelaksanaan')
                                        is-invalid
                                    @enderror">

                                <label for="" class="form-label">Longitude</label>
                                <input type="text" id="longitude" readonly name="longitude"
                                    class="form-control mb-3 @error('tanggal_pelaksanaan')
                                        is-invalid
                                    @enderror">

                                <button type="submit" class="btn btn-primary mt-3">Pesan</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div id="map" style="height: 400px"></div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            var map = L.map('map').setView([0.33969718553375117, 101.02280588713967], 13);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            var marker = null

            map.on('click', (event) => {
                // console.log("Latitude:", event.latlng.lat);
                // console.log("Longitude:", event.latlng.lng);

                if (marker) {
                    map.removeLayer(marker);
                }

                marker = L.marker([event.latlng.lat, event.latlng.lng]).addTo(map);



                $("#longitude").val(event.latlng.lng)
                $("#latitude").val(event.latlng.lat)

            });
        </script>
    @endpush
    <!-- About End -->
@endsection
