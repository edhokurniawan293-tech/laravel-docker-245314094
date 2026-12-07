@extends('layouts.master')

@section('title', 'Dashboard Inventaris Toko')

@section('konten')
    <div class="alert alert-primary d-flex justify-content-between align-items-center shadow-sm" role="alert">
        <div>
            <i class="fas fa-store mr-2"></i>
            <strong>Selamat Datang di Aplikasi Inventaris Toko Kami!</strong> Kelola stok barang, kategori, dan katalog produk dengan mudah.
        </div>
        <a href="/product/create" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Barang
        </a>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Jenis Barang</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProduk }} Produk</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Kategori</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKategori }} Kategori</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok Tersedia</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalStok, 0, ',', '.') }} Unit</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cubes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Estimasi Nilai Aset</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Etalase Katalog Barang -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-images mr-1"></i> Etalase Katalog Barang & Stok
            </h6>
            <a href="/product" class="btn btn-sm btn-outline-primary">Lihat Semua Tabel Produk &rarr;</a>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse ($produk as $item)
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="{{ asset($item->gambar ?: 'images/produk/default-produk.svg') }}"
                                 class="card-img-top"
                                 alt="{{ $item->nama_produk }}"
                                 style="height: 170px; object-fit: cover; border-top-left-radius: .35rem; border-top-right-radius: .35rem;">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge badge-primary">{{ $item->nama_kategori }}</span>
                                    <small class="text-muted font-weight-bold">{{ $item->kode_produk }}</small>
                                </div>
                                <h6 class="card-title font-weight-bold text-gray-800 mb-1">{{ $item->nama_produk }}</h6>
                                <p class="card-text text-muted small mb-3" style="flex-grow: 1;">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi_produk, 75) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="font-weight-bold text-success">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    <span class="badge badge-light border">Stok: {{ $item->stok }}</span>
                                </div>
                                <div class="btn-group btn-group-sm w-100" role="group">
                                    <a href="/product/{{ $item->id_produk }}" class="btn btn-info">
                                        <i class="fas fa-eye mr-1"></i> Detail
                                    </a>
                                    <a href="/product/{{ $item->id_produk }}/edit" class="btn btn-warning">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-box-open fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted mb-3">Belum ada data barang di database. Jalankan seeder atau tambahkan barang baru.</p>
                        <a href="/product/create" class="btn btn-primary">Tambah Barang Pertama</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
