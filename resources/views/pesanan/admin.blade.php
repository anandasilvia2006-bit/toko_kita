@extends('layouts.app')

@section('title', 'Manajemen Pesanan')

@section('content')

<h2 class="mb-4">
    Manajemen Pesanan Pelanggan
</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow">

    <div class="card-body p-0">

        <table class="table table-bordered table-hover mb-0">

            <thead class="table-dark">

                <tr>

                    <th>ID / Tanggal</th>

                    <th>Pelanggan</th>

                    <th>Produk</th>

                    <th>Jumlah</th>

                    <th>Total</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            @forelse($pesanan as $item)

            <tr>

                <td>

                    <strong>

                        #ORD-{{ str_pad($item->id,4,'0',STR_PAD_LEFT) }}

                    </strong>

                    <br>

                    <small>

                        {{ $item->created_at->format('d M Y H:i') }}

                    </small>

                </td>

                <td>

                    {{ $item->user->name }}

                </td>

                <td>

                    {{ $item->produk->nama_produk }}

                </td>

                <td>

                    {{ $item->jumlah_beli }}

                </td>

                <td class="text-success fw-bold">

                    Rp {{ number_format($item->total_harga,0,',','.') }}

                </td>

                <td>

                    <form
                        action="/admin/pesanan/{{ $item->id }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="d-flex">

                            <select
                                name="status"
                                class="form-select form-select-sm me-2">

                                <option
                                    value="Menunggu Pembayaran"
                                    {{ $item->status=="Menunggu Pembayaran" ? "selected" : "" }}>

                                    Menunggu Pembayaran

                                </option>

                                <option
                                    value="Diproses"
                                    {{ $item->status=="Diproses" ? "selected" : "" }}>

                                    Diproses

                                </option>

                                <option
                                    value="Selesai"
                                    {{ $item->status=="Selesai" ? "selected" : "" }}>

                                    Selesai

                                </option>

                                <option
                                    value="Dibatalkan"
                                    {{ $item->status=="Dibatalkan" ? "selected" : "" }}>

                                    Dibatalkan

                                </option>

                            </select>

                            <button
                                class="btn btn-primary btn-sm">

                                Update

                            </button>

                        </div>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6" class="text-center">

                    Belum ada pesanan.

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection