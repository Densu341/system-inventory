@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Detail Item</h3>
                    <div>
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="{{ $item->image_url }}"
                                alt="{{ $item->nama }}"
                                class="img-fluid rounded shadow-sm"
                                style="max-height: 300px; object-fit: cover;">
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Kode Item</th>
                                    <td>: {{ $item->kode }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Item</th>
                                    <td>: {{ $item->nama }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>: {{ $item->deskripsi ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Stok</th>
                                    <td>:
                                        <span class="badge {{ $item->stok > 10 ? 'bg-success' : ($item->stok > 0 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $item->stok }} unit
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Harga</th>
                                    <td>: <strong class="text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Supplier</th>
                                    <td>:
                                        <a href="{{ route('suppliers.show', $item->supplier->id) }}" class="text-decoration-none">
                                            {{ $item->supplier->nama }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Dibuat</th>
                                    <td>: {{ $item->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Terakhir Update</th>
                                    <td>: {{ $item->updated_at->format('d F Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
