@extends('layouts.master')

@section('title', 'Detail Produk')

@section('konten')
    <div class="card shadow">
        <div class="card-header font-weight-bold text-primary">
            Detail Produk: {{ $produk->nama_produk }}
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5 mb-3">
                    <img src="{{ asset($produk->gambar ?: 'images/produk/default-produk.svg') }}"
                         class="img-fluid rounded shadow-sm"
                         alt="{{ $produk->nama_produk }}">
                </div>
                <div class="col-md-7">
                    <span class="badge badge-primary mb-2">{{ $produk->nama_kategori }}</span>
                    <span class="badge badge-secondary mb-2">{{ $produk->kode_produk }}</span>
                    <h3 class="font-weight-bold text-gray-800">{{ $produk->nama_produk }}</h3>
                    <h4 class="text-success font-weight-bold my-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>
                    <p class="text-gray-700">{{ $produk->deskripsi_produk }}</p>
                    <hr>
                    <p><strong>Stok Tersedia:</strong> {{ $produk->stok }} unit</p>
                    <a href="/product" class="btn btn-primary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali Ke Daftar Produk
                    </a>
                    <a href="/product/{{ $produk->id_produk }}/edit" class="btn btn-warning">
                        <i class="fas fa-edit mr-1"></i> Edit Produk
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
