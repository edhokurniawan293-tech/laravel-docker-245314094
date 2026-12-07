@extends('layouts.master')

@section('title', 'Daftar Produk')

@section('konten')
    <a href="/product/create" class="btn btn-sm btn-primary mb-3">
        <i class="fas fa-plus mr-1"></i> Tambah Data
    </a>
    <div class="alert alert-primary" role="alert">
        <b>Nama Toko : </b> {{ $data_toko['nama_toko'] }} <br>
        <b>Alamat : </b> {{ $data_toko['alamat'] }} <br>
        <b>Tipe Toko : </b> {{ $data_toko['type'] }}
    </div>
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="font-weight-bold text-primary">Daftar Produk</span>
            <div class="d-flex">
                @if (Request()->keyword != '')
                    <a href="/product" class="btn btn-info mr-2">Reset</a>
                @endif
                <form class="input-group" style="width: 350px">
                    <input type="text" class="form-control" value="{{ Request()->keyword }}" name="keyword"
                        placeholder="Cari nama atau kode produk">
                    <div class="input-group-append">
                        <button class="btn btn-success" type="submit">Cari Data</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="thead-light">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Kode Produk</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_produk as $item)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td class="text-center">
                                <img src="{{ asset($item->gambar ?: 'images/produk/default-produk.svg') }}"
                                     alt="{{ $item->nama_produk }}"
                                     style="width: 75px; height: 52px; object-fit: cover; border-radius: 6px;">
                            </td>
                            <td><span class="badge badge-secondary">{{ $item->kode_produk }}</span></td>
                            <td class="font-weight-bold">{{ $item->nama_produk }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->stok }} unit</td>
                            <td><span class="badge badge-info">{{ $item->nama_kategori }}</span></td>
                            <td>
                                <a href="/product/{{ $item->id_produk }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="/product/{{ $item->id_produk }}/edit" class="btn btn-sm btn-warning">Edit</a>
                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                    data-target="#hapus{{ $item->id_produk }}">Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Data produk tidak ditemukan!!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Konfirmasi Penghapusan Produk --}}
    @foreach ($data_produk as $item)
        <div class="modal fade" id="hapus{{ $item->id_produk }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="/product/{{ $item->id_produk }}" method="POST" class="modal-content">
                    @method('DELETE')
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus produk <strong>{{ $item->nama_produk }}</strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
