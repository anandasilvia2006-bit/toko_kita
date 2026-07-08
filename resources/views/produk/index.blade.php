@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 mt-2">

    <h1 class="h3 mb-0">Daftar Produk</h1>

   @if(Auth::check() && Auth::user()->role == 'admin')
    <div>

        <a href="/produk/create" class="btn btn-primary">
            Tambah Produk Baru
        </a>

        <a href="/produk/cetak-pdf" class="btn btn-danger">
            <i class="fa-solid fa-file-pdf"></i>
            Ekspor PDF
        </a>

    </div>
    @endif

</div>

<div class="row">

@foreach($data_produk as $item)

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

@if($item->gambar)

<img src="{{ asset('storage/'.$item->gambar) }}"
     class="card-img-top"
     style="height:220px;object-fit:cover;">

@else

<img src="https://via.placeholder.com/300x220?text=No+Image"
     class="card-img-top">

@endif

<div class="card-body">

<h5>{{ $item->nama_produk }}</h5>

<h6 class="text-primary">

Rp {{ number_format($item->harga,0,',','.') }}

</h6>

<p>

{{ $item->deskripsi }}

</p>

<p>

<b>Stok :</b>

{{ $item->stok }}

</p>

<p>

<b>Kategori :</b>

{{ $item->kategori }}

</p>

<p>

<b>Diskon :</b>

<span class="badge bg-success">

{{ $item->diskon }}%

</span>

</p>

<p>

<b>Harga Setelah Diskon :</b>

<span class="text-danger fw-bold">

Rp {{ number_format($item->harga_final,0,',','.') }}

</span>

</p>

<p>

<b>Status :</b>

@if($item->status=="Tersedia")

<span class="badge bg-success">

{{ $item->status }}

</span>

@elseif($item->status=="Stok Menipis")

<span class="badge bg-warning text-dark">

{{ $item->status }}

</span>

@else

<span class="badge bg-danger">

{{ $item->status }}

</span>

@endif

</p>

<hr>

@if(Auth::check() && Auth::user()->role=="admin")

<a href="/produk/{{ $item->id }}/edit"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="/produk/{{ $item->id }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus produk?')">

Hapus

</button>

</form>

@else

<a href="/pesanan/create?produk={{ $item->id }}"
class="btn btn-success">

Beli Produk

</a>

@endif

</div>

</div>

</div>

@endforeach

</div>

@endsection