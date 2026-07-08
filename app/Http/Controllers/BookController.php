<?php namespace App\Http\Controllers; use Illuminate\Http\Request; class BukuController extends Controller 
{  public function index()  
    {  
        return "Selamat datang di Katalog Buku Utama.";  
    }        public function detail($id)  
    {  
        return "Anda sedang melihat detail buku dengan ID: " . $id;  
    }  
    public function kategori($genre) 
    { 
        return "Menampilkan daftar buku dengan kategori: " . $genre; 
    } 
} 
