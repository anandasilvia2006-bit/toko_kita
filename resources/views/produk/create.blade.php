@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="row mt-4">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Tambah Produk Baru</h4>
            </div>

            <div class="card-body">

                <form action="/produk" method="POST" enctype="multipart/form-data">

                    @csrf

                    <!-- Nama Produk -->
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>

                        <input type="text"
                               name="nama_produk"
                               value="{{ old('nama_produk') }}"
                               class="form-control @error('nama_produk') is-invalid @enderror">

                        @error('nama_produk')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>

                        <input type="number"
                               name="harga"
                               value="{{ old('harga') }}"
                               class="form-control @error('harga') is-invalid @enderror">

                        @error('harga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>

                        <textarea name="deskripsi"
                                  rows="3"
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div class="mb-3">
                        <label class="form-label">Stok Awal</label>

                        <input type="number"
                               name="stok"
                               value="{{ old('stok', 0) }}"
                               class="form-control @error('stok') is-invalid @enderror">

                        @error('stok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Kategori Produk -->
                    <div class="mb-3">
                        <label class="form-label">Kategori Produk</label>

                        <select name="kategori"
                                class="form-select @error('kategori') is-invalid @enderror">

                            <option value="">-- Pilih Kategori --</option>

                            <option value="Elektronik">Elektronik</option>

                            <option value="Fashion">Fashion</option>

                            <option value="Makanan">Makanan</option>

                        </select>

                        @error('kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                   <!-- Upload Gambar -->
<div class="mb-3">
    <label class="form-label">
        Upload Foto Produk
    </label>

    <input type="file"
           id="gambar"
           name="gambar"
           class="form-control @error('gambar') is-invalid @enderror"
           accept="image/*">

    @error('gambar')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    <div class="mt-3">
        <img id="preview"
             src=""
             style="display:none; max-width:250px;"
             class="img-thumbnail">
    </div>

</div>

                    <button type="submit" class="btn btn-success">
                        Simpan Data
                    </button>

                    <a href="/produk" class="btn btn-secondary">
                        Batal / Kembali
                    </a>

                </form>

            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('gambar').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload=function(event){

            document.getElementById('preview').src=event.target.result;

            document.getElementById('preview').style.display='block';

        }

        reader.readAsDataURL(file);

    }

});
</script>
@endsection