@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="mb-0">
        Riwayat Pesanan Saya
    </h2>

    <a href="/produk" class="btn btn-primary">
        Belanja Lagi
    </a>

</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card shadow">

    <div class="card-body p-0">

        <table class="table table-hover mb-0">

            <thead class="table-dark">

                <tr>

                    <th>ID Order</th>

                    <th>Produk</th>

                    <th>Jumlah</th>

                    <th>Total Harga</th>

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

                </td>

                <td>

                    @if($item->produk)

                        {{ $item->produk->nama_produk }}

                    @else

                        <span class="text-danger">
                            Produk sudah dihapus
                        </span>

                    @endif

                </td>

                <td>

                    {{ $item->jumlah_beli }}

                </td>

                <td class="fw-bold text-success">

                    Rp {{ number_format($item->total_harga,0,',','.') }}

                </td>

                <td>

                    @if($item->status=="Menunggu Pembayaran")

                        <span class="badge bg-warning text-dark">

                            {{ $item->status }}

                        </span>

                    @elseif($item->status=="Diproses")

                        <span class="badge bg-info">

                            {{ $item->status }}

                        </span>

                    @elseif($item->status=="Selesai")

                        <span class="badge bg-success">

                            {{ $item->status }}

                        </span>

                    @else

                        <span class="badge bg-danger">

                            {{ $item->status }}

                        </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="text-center py-4">

                    Belum ada pesanan.

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection