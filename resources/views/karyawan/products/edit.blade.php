@extends('layouts.karyawan')

@section('title', 'Ubah Produk')

@section('content')

    <div class="page-heading">
        <div>
            <div class="heading-label">Management</div>
            <h1>Ubah Produk</h1>
            <div class="page-description">
                Perbarui data produk <strong>{{ $product->name }}</strong>.
            </div>
        </div>
    </div>

    <div class="form-card">
        @include('karyawan.products._form', [
            'action'      => route('karyawan.products.update', $product),
            'method'      => 'PUT',
            'product'     => $product,
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>

@endsection
