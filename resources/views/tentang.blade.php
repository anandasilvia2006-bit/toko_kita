@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Jumbotron -->
    <div class="p-5 mb-4 bg-light rounded-3 shadow">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Tentang Toko Kita</h1>
            <p class="fs-5">
                Toko Kita adalah platform yang menyediakan berbagai produk 
                berkualitas dengan harga terjangkau.
            </p>
        </div>
    </div>

    <!-- Card Profil -->
    <div class="card shadow">
        <div class="card-body text-center">
            <h4 class="card-title">Profil Pembuat</h4>
            <p class="mt-3">
                Nama: Sivia Ananda Simanungkalit<br>
                Jurusan: Sistem Informasi
            </p>
            <p>
                Aplikasi ini dibuat untuk mempermudah pengguna dalam berbelanja online
                serta sebagai media pembelajaran pengembangan web menggunakan Laravel.
            </p>
        </div>
    </div>

</div>
@endsection