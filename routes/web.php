<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $produk = Produk::join('tb_kategori', 'tb_produk.kategori_id', '=', 'tb_kategori.id_kategori')
        ->select('tb_produk.*', 'tb_kategori.nama_kategori')
        ->orderBy('tb_produk.id_produk', 'asc')
        ->get();

    $totalProduk = $produk->count();
    $totalKategori = Kategori::count();
    $totalStok = $produk->sum('stok');
    $totalNilai = $produk->sum(function ($item) {
        return $item->harga * $item->stok;
    });

    return view('pages.beranda', [
        'produk' => $produk,
        'totalProduk' => $totalProduk,
        'totalKategori' => $totalKategori,
        'totalStok' => $totalStok,
        'totalNilai' => $totalNilai,
    ]);
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Edho Kurniawan',
        'nim' => '245314094',
        'alamat' => 'Yogyakarta',
    ]);
});

Route::view('/contact', 'pages.contact');

// Routing CRUD Produk
Route::get('/product', [ProdukController::class, 'index']);
Route::get('/product/create', [ProdukController::class, 'create']);
Route::post('/product', [ProdukController::class, 'store']);
Route::get('/product/{id}', [ProdukController::class, 'show']);
Route::get('/product/{id}/edit', [ProdukController::class, 'edit']);
Route::put('/product/{id}', [ProdukController::class, 'update']);
Route::delete('/product/{id}', [ProdukController::class, 'destroy']);

// Routing Resource Kategori
Route::resource('kategori', KategoriController::class);
