@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@include('layouts.navbar')

<div class="container py-4">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted">
            {{ $tanggalHariIni->translatedFormat('l, d F Y') }}
        </p>
    </div>

    @can('viewAny', App\Models\User::class)

    <!-- Statistik -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Penjualan</h6>
                    <h4 class="text-primary">
                        Rp {{ number_format($ringkasan['total_penjualan'] ?? 0,0,',','.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Transaksi</h6>
                    <h4 class="text-success">
                        {{ $ringkasan['total_transaksi'] ?? 0 }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Tunai</h6>
                    <h4 class="text-warning">
                        Rp {{ number_format($ringkasan['total_cash'] ?? 0,0,',','.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <h6 class="text-muted">Non Tunai</h6>
                    <h4 class="text-danger">
                        Rp {{ number_format($ringkasan['total_non_tunai'] ?? 0,0,',','.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    @endcan

    <!-- Inventory -->
    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark fw-bold">
                    Stok Rendah
                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Stok</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($produkStokRendah as $index => $produk)

                        <tr>
                            <td>{{ $produkStokRendah->firstItem()+$index }}</td>
                            <td>{{ $produk->nama }}</td>
                            <td>{{ $produk->stok }}</td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Tidak ada data.
                            </td>
                        </tr>

                        @endforelse

                        </tbody>

                    </table>

                    {{ $produkStokRendah->links() }}

                </div>

            </div>
        </div>

        <div class="col-md-6 mb-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-danger text-white fw-bold">
                    Produk Habis
                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Stok</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($produkStokHabis as $index => $produk)

                        <tr>
                            <td>{{ $produkStokHabis->firstItem()+$index }}</td>
                            <td>{{ $produk->nama }}</td>
                            <td>{{ $produk->stok }}</td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Tidak ada data.
                            </td>
                        </tr>

                        @endforelse

                        </tbody>

                    </table>

                    {{ $produkStokHabis->links() }}

                </div>

            </div>

        </div>

    </div>

    <!-- Best Seller -->

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white fw-bold">
            Best Seller Products
        </div>

        <div class="card-body">

            <table class="table table-striped">

                <thead>

                    <tr>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Terjual</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($produkTerlaris as $produk)

                <tr>
                    <td>{{ $produk->nama }}</td>
                    <td>{{ $produk->stok }}</td>
                    <td>{{ $produk->total_terjual }}</td>
                </tr>

                @empty

                <tr>
                    <td colspan="3" class="text-center">
                        Belum ada data.
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection