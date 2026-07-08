@extends('layouts.app')

@section('title', 'Beli Produk')

@section('content')

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Form Pembelian Produk</h4>
                </div>

                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="/pesanan" method="POST">

                        @csrf

                        <input
                            type="hidden"
                            name="produk_id"
                            value="{{ $produk->id }}">

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Produk
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $produk->nama_produk }}"
                                readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Harga Produk
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="Rp {{ number_format($produk->harga_final,0,',','.') }}"
                                readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Stok Tersedia
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $produk->stok }}"
                                readonly>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Jumlah Beli
                            </label>

                            <input
                                type="number"
                                id="jumlah_beli"
                                name="jumlah_beli"
                                class="form-control"
                                min="1"
                                max="{{ $produk->stok }}"
                                value="1"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Total Harga
                            </label>

                            <input
                                type="text"
                                id="total_harga"
                                class="form-control fw-bold text-success"
                                readonly
                                value="Rp {{ number_format($produk->harga_final,0,',','.') }}">

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100">

                            Buat Pesanan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const harga = {{ $produk->harga_final }};

const jumlah = document.getElementById('jumlah_beli');

const total = document.getElementById('total_harga');

function hitungTotal(){

    let qty = parseInt(jumlah.value);

    if(isNaN(qty) || qty < 1){

        qty = 1;

        jumlah.value = 1;

    }

    total.value = "Rp " + (harga * qty).toLocaleString('id-ID');

}

jumlah.addEventListener('input', hitungTotal);

</script>

@endsection