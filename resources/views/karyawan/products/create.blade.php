@extends('layouts.karyawan')

@section('title', 'Tambah Produk')

@section('content')

    <div class="page-heading">
        <div>
            <div class="heading-label">Management</div>
            <h1>Tambah Produk</h1>
            <div class="page-description">
                Isi data produk baru PizzaMozza beserta variannya.
            </div>
        </div>
    </div>

    <div class="form-card">
        @include('karyawan.products._form', [
            'action'      => route('karyawan.products.store'),
            'method'      => 'POST',
            'submitLabel' => 'Simpan Produk',
        ])
    </div>

@endsection
