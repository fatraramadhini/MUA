@extends('admin-views.layout')

@section('content')
    @push('css')
        <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/47.3.0/ckeditor5.css" />
    @endpush

    <div class="card">
        <div class="card-body">

            <form action="{{ route('produk.edit') }}" method="POST" enctype="multipart/form-data">
                @csrf


                <input type="hidden" name="id" value="{{ $produk->id }}">

                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nama Produk</label>
                    <input type="text" name="nama" value="{{ $produk->nama }}"
                        class="form-control @error('nama')
                        is-invalid
                    @enderror"
                        id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Nama Produk">
                    @error('nama')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Harga</label>
                    <input type="text" name="harga" value="{{ $produk->harga }}"
                        class="form-control @error('harga')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1" placeholder="Harga">

                    @error('harga')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Satuan</label>
                    <input type="text" name="satuan" value="{{ $produk->satuan }}"
                        class="form-control @error('satuan')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1" placeholder="Satuan">
                    @error('satuan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Stok</label>
                    <input type="text" name="stok" value="{{ $produk->stok }}"
                        class="form-control @error('stok')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1" placeholder="stok">
                    @error('stok')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div> --}}

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Kategori</label>
                    <select name="kategori" class="form-control" id="">
                        <option>Pilih</option>
                        <option value="MUA Wedding" @selected($produk->kategori == 'MUA Wedding')>MUA Wedding</option>
                        <option value="MUA Akad" @selected($produk->kategori == 'MUA Akad')>MUA Akad</option>
                        <option value="MUA Wisuda" @selected($produk->kategori == 'MUA Wisuda')>MUA Wisuda</option>
                        <option value="MUA Tunangan" @selected($produk->kategori == 'MUA Tunangan')>MUA Tunangan</option>
                        <option value="MUA Perpisahan" @selected($produk->kategori == 'MUA Perpisahan')>MUA Perpisahan</option>
                        <option value="Baju Anak-Anak" @selected($produk->kategori == 'Baju Anak-Anak')>Baju Anak-Anak</option>
                        <option value="Pernikahan" @selected($produk->kategori == 'MUA Pernikahan')>Pernikahan</option>
                        <option value="Hantaran" @selected($produk->kategori == 'Hantaran')>Hantaran</option>
                    </select>
                    @error('satuan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="editor" placeholder="Deskripsi"
                        class="form-control @error('deskripsi')
                        is-invalid
                    @enderror">{!! $produk->deskripsi !!}</textarea>
                    @error('deskripsi')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Foto</label>
                    <input type="file"
                        class="form-control @error('foto')
                        is-invalid
                    @enderror"
                        name="foto" cols="30" rows="10" placeholder="Deskripsi" class="form-control" />
                    @error('foto')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">

                    <img width="300" height="300" src="{{ asset('/storage') }}/{{ $produk->foto }}" alt="">

                </div>

                <button type="submit" class="btn btn-primary">Submit</button>

            </form>

        </div>
    </div>


    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
        {{-- <script src="https://cdn.ckeditor.com/ckeditor5/47.3.0/ckeditor5.umd.js"></script> --}}
        <script>
            ClassicEditor.create(document.querySelector('#editor'))
                .catch(error => console.error(error));
        </script>
    @endpush
@endsection
