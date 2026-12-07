<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $toko = [
            'nama_toko' => 'Makmur Jaya Abadi',
            'alamat' => 'Bondowoso, Jawa Timur',
            'type' => 'Ruko & Gudang Inventaris',
        ];

        $search = $request->keyword;

        $produk = Produk::when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%")
                         ->orWhere('kode_produk', 'like', "%{$search}%");
        })
            ->join('tb_kategori', 'tb_produk.kategori_id', '=', 'tb_kategori.id_kategori')
            ->select('tb_produk.*', 'tb_kategori.nama_kategori')
            ->orderBy('tb_produk.id_produk', 'asc')
            ->get();

        return view('pages.produk.show', [
            'data_toko' => $toko,
            'data_produk' => $produk,
        ]);
    }

    public function create()
    {
        $data_kategori = Kategori::get();
        return view('pages.produk.add', [
            'data' => $data_kategori,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|min:3|max:150',
            'harga_produk' => 'required|numeric|min:0',
            'deskripsi' => 'required',
            'stok' => 'required|integer|min:0',
            'kategori' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_produk.min' => 'Nama produk minimal 3 karakter',
            'nama_produk.max' => 'Nama produk maksimal 150 karakter',
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi.required' => 'Deskripsi produk wajib diisi',
        ]);

        $gambarPath = 'images/produk/default-produk.svg';
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/produk'), $filename);
            $gambarPath = 'images/produk/' . $filename;
        }

        Produk::create([
            'kode_produk' => 'BRG-' . strtoupper(Str::random(5)),
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi,
            'kategori_id' => $request->kategori,
            'stok' => $request->stok,
            'gambar' => $gambarPath,
        ]);

        return redirect('/product')->with('message', 'Berhasil Menambahkan Data Produk');
    }

    public function show($id)
    {
        $data = Produk::join('tb_kategori', 'tb_produk.kategori_id', '=', 'tb_kategori.id_kategori')
            ->select('tb_produk.*', 'tb_kategori.nama_kategori')
            ->where('tb_produk.id_produk', $id)
            ->firstOrFail();

        return view('pages.produk.detail', [
            'produk' => $data,
        ]);
    }

    public function edit($id)
    {
        $data = Produk::findOrFail($id);
        $data_kategori = Kategori::get();

        return view('pages.produk.edit', [
            'data' => $data,
            'kategori' => $data_kategori,
        ]);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|min:3|max:150',
            'harga_produk' => 'required|numeric|min:0',
            'deskripsi' => 'required',
            'stok' => 'required|integer|min:0',
            'kategori' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga_produk.required' => 'Harga produk wajib diisi',
            'deskripsi.required' => 'Deskripsi produk wajib diisi',
        ]);

        $produk = Produk::findOrFail($id);
        $gambarPath = $produk->gambar ?: 'images/produk/default-produk.svg';

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/produk'), $filename);
            $gambarPath = 'images/produk/' . $filename;
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga_produk,
            'deskripsi_produk' => $request->deskripsi,
            'stok' => $request->stok,
            'kategori_id' => $request->kategori,
            'gambar' => $gambarPath,
        ]);

        return redirect('/product')->with('message', 'Data Produk Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return redirect('/product')->with('message', 'Data Produk Berhasil Dihapus!!');
    }
}
