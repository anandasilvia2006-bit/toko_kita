<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /* =======================================================
       BAGIAN 1 : CUSTOMER
    ======================================================= */

    // Riwayat pesanan customer
    public function index()
    {
        $pesanan = Pesanan::with('produk')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('pesanan.index', compact('pesanan'));
    }

    // Form beli produk
    public function create(Request $request)
    {
        $produk = Produk::findOrFail($request->produk);

        return view('pesanan.create', compact('produk'));
    }

    // Simpan pesanan
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah_beli' => 'required|integer|min:1'
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        // cek stok
        if($request->jumlah_beli > $produk->stok){

            return back()->with('error','Stok produk tidak mencukupi.');

        }

        $total = $produk->harga_final * $request->jumlah_beli;

        Pesanan::create([

            'user_id' => Auth::id(),

            'produk_id' => $produk->id,

            'jumlah_beli' => $request->jumlah_beli,

            'total_harga' => $total,

            'status' => 'Menunggu Pembayaran'

        ]);

        // Kurangi stok produk
        $produk->stok -= $request->jumlah_beli;

        if($produk->stok == 0){

            $produk->status = "Habis";

        }elseif($produk->stok <=5){

            $produk->status = "Stok Menipis";

        }else{

            $produk->status = "Tersedia";

        }

        $produk->save();

        return redirect('/pesanan')
                ->with('success','Pesanan berhasil dibuat.');
    }

    /* =======================================================
       BAGIAN 2 : ADMIN
    ======================================================= */

    public function adminIndex()
    {
        $pesanan = Pesanan::with(['user','produk'])
                    ->latest()
                    ->get();

        return view('pesanan.admin', compact('pesanan'));
    }

    public function updateStatus(Request $request,$id)
    {
        $request->validate([

            'status'=>'required|in:Menunggu Pembayaran,Diproses,Selesai,Dibatalkan'

        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->status = $request->status;

        $pesanan->save();

        return back()->with('success','Status pesanan berhasil diubah.');
    }
}