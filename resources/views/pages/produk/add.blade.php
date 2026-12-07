@extends('layouts.master')

@section('title', 'Tambah Data Produk')

@section('konten')
    <div class="card shadow">
        <div class="card-header font-weight-bold text-primary">Tambah Data Produk</div>
        <div class="card-body">
            <form action="/product" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Monitor LG 24 Inch">
                            @error('nama_produk')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Harga Produk (Rp)</label>
                            <input type="number" class="form-control" name="harga_produk" value="{{ old('harga_produk') }}" placeholder="Contoh: 1500000">
                            @error('harga_produk')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 20">
                            @error('stok')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-control" name="kategori">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($data as $item)
                                    <option value="{{ $item->id_kategori }}" {{ old('kategori') == $item->id_kategori ? 'selected' : '' }}>
                                        {{ $item->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="mb-3">
                            <label class="form-label">Gambar Produk (Opsional)</label>
                            <input type="file" class="form-control-file" name="gambar" accept="image/*">
                            @error('gambar')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control" name="deskripsi" style="height: 100px" placeholder="Tuliskan spesifikasi atau deskripsi barang...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-12 mt-2">
                        <button type="submit" class="btn btn-primary">Tambah Data</button>
                        <a href="/product" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
