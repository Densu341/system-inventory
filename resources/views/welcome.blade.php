@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Item
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Item::count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-box-seam fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Supplier
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Supplier::count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-truck fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Stok
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Item::sum('stok') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-archive fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Item Stok Rendah
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Item::where('stok', '<=', 10)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Items -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Item Terbaru</h5>
                    <a href="{{ route('items.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nama Item</th>
                                    <th>Supplier</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Item::with('supplier')->latest()->take(5)->get() as $item)
                                <tr>
                                    <td>
                                        <img src="{{ $item->image_url }}"
                                            alt="{{ $item->nama }}"
                                            class="img-thumbnail"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                    </td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->supplier->nama }}</td>
                                    <td>
                                        <span class="badge {{ $item->stok > 10 ? 'bg-success' : ($item->stok > 0 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $item->stok }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Stok Rendah
                    </h5>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @php
                    $lowStockItems = \App\Models\Item::where('stok', '<=', 10)->with('supplier')->get();
                        @endphp

                        @if($lowStockItems->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($lowStockItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $item->nama }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item->supplier->nama }}</small>
                                </div>
                                <span class="badge bg-danger rounded-pill">{{ $item->stok }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-check-circle fs-1"></i>
                            <p class="mt-2">Semua item memiliki stok cukup</p>
                        </div>
                        @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('items.create') }}" class="btn btn-lg btn-outline-primary w-100">
                                <i class="bi bi-plus-circle fs-1 d-block mb-2"></i>
                                Tambah Item
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('suppliers.create') }}" class="btn btn-lg btn-outline-success w-100">
                                <i class="bi bi-building-add fs-1 d-block mb-2"></i>
                                Tambah Supplier
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('items.index') }}" class="btn btn-lg btn-outline-info w-100">
                                <i class="bi bi-list-ul fs-1 d-block mb-2"></i>
                                Lihat Semua Item
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('suppliers.index') }}" class="btn btn-lg btn-outline-warning w-100">
                                <i class="bi bi-people fs-1 d-block mb-2"></i>
                                Lihat Semua Supplier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }

    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }

    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }

    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }

    .text-xs {
        font-size: 0.7rem;
    }
</style>
@endsection
