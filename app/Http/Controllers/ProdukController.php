<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf; 
class ProdukController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Semua Produk
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $data_produk = Produk::all();

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Produk
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('produk.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Produk Baru
    |--------------------------------------------------------------------------
    */
   public function store(Request $request)
{
    $validatedData = $request->validate([
        'nama_produk' => 'required|min:3',
        'harga'       => 'required|numeric',
        'deskripsi'   => 'nullable|string',
        'stok'        => 'required|integer|min:0',
        'kategori'    => 'required',
        'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // Upload gambar
    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')
                        ->store('produk_images', 'public');

        $validatedData['gambar'] = $path;
    }

    // ===========================
    // LOGIKA BISNIS
    // ===========================

    $diskon = 0;

    switch ($request->kategori) {

        case 'Elektronik':
            $diskon = 10;
            break;

        case 'Fashion':
            $diskon = 20;
            break;

        case 'Makanan':
            $diskon = 5;
            break;
    }

    $hargaFinal = $request->harga -
                  ($request->harga * $diskon / 100);

    if ($request->stok == 0) {
        $status = "Habis";
    } elseif ($request->stok <= 5) {
        $status = "Stok Menipis";
    } else {
        $status = "Tersedia";
    }

    $validatedData['diskon'] = $diskon;
    $validatedData['harga_final'] = $hargaFinal;
    $validatedData['status'] = $status;

    Produk::create($validatedData);

    return redirect('/produk')
        ->with('success', 'Produk berhasil ditambahkan!');
}
        

    /*
    |--------------------------------------------------------------------------
    | Form Edit Produk
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Produk
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
{
    $validatedData = $request->validate([
        'nama_produk' => 'required|string|min:3|max:255',
        'harga' => 'required|numeric|min:1000',
        'stok' => 'required|integer|min:0',
        'kategori' => 'required',
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    $produk = Produk::findOrFail($id);

    // Upload gambar baru
    if ($request->hasFile('gambar')) {

        $path = $request->file('gambar')
                        ->store('produk_images', 'public');

        $validatedData['gambar'] = $path;
    }

    /*
    ========================================
            LOGIKA BISNIS
    ========================================
    */

    $diskon = 0;

    switch ($request->kategori) {

        case 'Elektronik':
            $diskon = 10;
            break;

        case 'Fashion':
            $diskon = 20;
            break;

        case 'Makanan':
            $diskon = 5;
            break;
    }

    $hargaFinal = $request->harga -
                  ($request->harga * $diskon / 100);

    if ($request->stok == 0) {

        $status = "Habis";

    } elseif ($request->stok <= 5) {

        $status = "Stok Menipis";

    } else {

        $status = "Tersedia";

    }

    $validatedData['diskon'] = $diskon;
    $validatedData['harga_final'] = $hargaFinal;
    $validatedData['status'] = $status;

    $produk->update($validatedData);

    return redirect('/produk')
        ->with('success', 'Data produk berhasil diubah!');
}
    /*
    |--------------------------------------------------------------------------
    | Hapus Produk
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        $produk->delete();

        return redirect('/produk')
            ->with('success', 'Data produk berhasil dihapus!');
    }
    public function cetakPdf()
{
    // Mengambil semua data produk
    $produk = Produk::all();

    // Memuat view PDF dan mengirim data produk
    $pdf = Pdf::loadView('produk.pdf', compact('produk'));

    // Langsung download PDF
    return $pdf->download('Laporan-Inventaris-TokoKita.pdf');

    // Jika ingin preview di browser:
    // return $pdf->stream('Laporan-Inventaris-TokoKita.pdf');
}
}