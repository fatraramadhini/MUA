@extends('admin-views.layout')

@section('content')
    @push('css')
        <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/47.3.0/ckeditor5.css" />
    @endpush

    <div class="card">
        <div class="card-body">

            <form action="{{ route('produk.tambah') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nama Produk</label>
                    <input type="text" name="nama"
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
                    <input type="text" name="harga"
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
                    <input type="text" name="satuan"
                        class="form-control @error('satuan')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1" placeholder="Satuan">
                    @error('satuan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Stok</label>
                    <input type="number" name="stok"
                        class="form-control @error('stok')
                        is-invalid
                    @enderror"
                        id="exampleInputPassword1" placeholder="Stok">
                    @error('stok')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Kategori</label>
                    <select name="kategori" class="form-control" id="">
                        <option>Pilih</option>
                        <option value="MUA">MUA</option>
                        <option value="Baju">Baju</option>
                        <option value="Pernikahan">Pernikahan</option>
                        <option value="Hantaran">Hantaran</option>
                        <option value="Aqiqah">Aqiqah</option>
                        <option value="Khitan">Khitan</option>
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
                    @enderror"></textarea>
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
