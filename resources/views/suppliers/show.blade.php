@extends('layouts.app')

@section('title', 'Detail Supplier')
@section('page-title', 'Detail Supplier')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="/">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Supplier</a></li>
<li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Detail Supplier</h3>
                    <div>
                        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Nama Supplier</th>
                            <td>: {{ $supplier->nama }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>: {{ $supplier->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>: {{ $supplier->telepon }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: {{ $supplier->email }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Item</th>
                            <td>: <span class="badge bg-primary">{{ $supplier->items->count() }} item</span></td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>: {{ $supplier->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Update</th>
                            <td>: {{ $supplier->updated_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($supplier->items->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h4>Daftar Item dari Supplier Ini</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Kode</th>
                                    <th>Nama Item</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($supplier->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $item->image_url }}"
                                            alt="{{ $item->nama }}"
                                            class="img-thumbnail"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                    </td>
                                    <td>{{ $item->kode }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        <span class="badge {{ $item->stok > 10 ? 'bg-success' : ($item->stok > 0 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $item->stok }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('items.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
