@extends('layouts.app') 
@section('title', 'Dashboard') 
@section('content') 
@include('layouts.navbar') 

<div class="container mt-4"> 
    {{-- Judul Utama --}} 
    <div class="text-center mb-4"> 
        <h2>Ringkasan Hari Ini</h2> 
        <small class="text-muted"> ({{ $TanggalHariIni->translatedFormat('l, d F Y') }}) </small> 
    </div> 

    {{-- Today's Sales --}} 
    <div class="text-center mb-2"> 
        <h3>Today's Sales</h3> 
    </div> 
    <div class="row mb-4"> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Total Nilai Penjualan Hari ini</small></div> 
                <div class="card-body"> <h5>Rp {{ number_format($ringkasan['total_penjualan']) }}</h5> </div> 
            </div> 
        </div> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Jumlah Transaksi Hari ini</small></div> 
                <div class="card-body"> <h5>{{ $ringkasan['total_transaksi'] }}</h5> </div> 
            </div> 
        </div> 
    </div> 

    {{-- Cash & Payment Status --}} 
    <div class="text-center mb-2"> 
        <h3>Cash & Payment Status</h3> 
    </div> 
    <div class="row mb-4"> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Total Pembayaran tunai</small></div> 
                <div class="card-body"> <h5>Rp {{ number_format($ringkasan['total_cash']) }}</h5> </div> 
            </div> 
        </div> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Total Pembayaran non tunai</small></div> 
                <div class="card-body"> <h5>Rp {{ number_format($ringkasan['total_non_tunai']) }}</h5> </div> 
            </div> 
        </div> 
    </div> 

    {{-- Critical Inventory Status --}} 
    <div class="text-center mb-3"> 
        <h3>Critical Inventory Status</h3> 
    </div> 
    <div class="row mb-5"> 
        {{-- Tabel Kiri: Produk Stok Rendah --}} 
        <div class="col-md-6 mb-4"> 
            <h5 class="text-center mb-3">Daftar produk stok rendah</h5> 
            <table class="table table-sm table-hover text-center align-middle"> 
                <thead> 
                    <tr> 
                        <th>#</th> 
                        <th>Nama</th> 
                        <th>Stok</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    @forelse ($produkStokRendah as $index => $produk) 
                    <tr> 
                        <td>{{ $produkStokRendah->firstItem() + $index }}</td> 
                        <td>{{ $produk->nama }}</td> 
                        <td>{{ $produk->stok }}</td> 
                    </tr> 
                    @empty 
                    <tr> <td colspan="3" class="text-center text-muted"> Semua stok aman </td> </tr> 
                    @endforelse 
                </tbody> 
            </table> 
            <div class="d-flex justify-content-between align-items-center small text-muted mt-2"> 
                <div>Showing {{ $produkStokRendah->firstItem() }} to {{ $produkStokRendah->lastItem() }} of {{ $produkStokRendah->total() }} results</div> 
                <div>{{ $produkStokRendah->links('pagination::bootstrap-4') }}</div> 
            </div> 
        </div> 

        {{-- Tabel Kanan: Produk Habis Stok --}} 
        <div class="col-md-6 mb-4"> 
            <h5 class="text-center mb-3">Produk habis stok</h5> 
            <table class="table table-sm table-hover text-center align-middle"> 
                <thead> 
                    <tr> 
                        <th>#</th> 
                        <th>Nama</th> 
                        <th>Stok</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    @forelse ($produkTerlaris as $index => $produk) 
                    <tr> 
                        <td>{{ $produkTerlaris->firstItem() + $index }}</td> 
                        <td>{{ $produk->nama }}</td> 
                        <td>{{ $produk->stok }}</td> 
                    </tr> 
                    @empty 
                    <tr> <td colspan="3" class="text-center text-muted"> Tidak ada produk habis stok </td> </tr> 
                    @endforelse 
                </tbody> 
            </table> 
            <div class="d-flex justify-content-between align-items-center small text-muted mt-2"> 
                <div>Showing {{ $produkTerlaris->firstItem() }} to {{ $produkTerlaris->lastItem() }} of {{ $produkTerlaris->total() }} results</div> 
                <div>{{ $produkTerlaris->links('pagination::bootstrap-4') }}</div> 
            </div> 
        </div> 
    </div> 

    {{-- TABEL BAGIAN BAWAH: BEST SELLER PRODUCTS --}}
    <div class="text-center mb-3 mt-5"> 
        <h3>Best Seller Products</h3> 
    </div> 
    <div class="row mb-5">
        <div class="col-md-12">
            <table class="table table-hover text-center align-middle"> 
                <thead> 
                    <tr> 
                        <th>Nama</th> 
                        <th>Stok</th> 
                        <th>Unit Terjual</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    @forelse ($produkTerlarisAsli as $produk) 
                    <tr> 
                        <td>{{ $produk->nama }}</td> 
                        <td>{{ $produk->stok }}</td> 
                        <td>{{ $produk->total_terjual }}</td> 
                    </tr> 
                    @empty 
                    <tr> <td colspan="3" class="text-center text-muted"> Belum ada data penjualan </td> </tr> 
                    @endforelse 
                </tbody> 
            </table> 
        </div>
    </div>

    {{-- Logout Form --}} 
    <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-none"> @csrf </form> 
</div> 
@endsection
