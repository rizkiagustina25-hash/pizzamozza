@extends('layouts.admin')

@section('content')

<style>
    /* ==============================
       BEST SELLER PAGE
    ============================== */

    .best-seller-page {
        padding-bottom: 30px;
    }

    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h3 {
        font-size: 25px;
        font-weight: 700;
        color: #292929;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #858585;
        font-size: 14px;
        margin-bottom: 0;
    }

    /* CARD */

    .bs-card {
        background: #fff;
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.055);
        margin-bottom: 25px;
        overflow: hidden;
    }

    .bs-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .bs-card-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .bs-card-title h5 {
        font-size: 16px;
        font-weight: 700;
        color: #292929;
        margin: 0;
    }

    .bs-icon {
        width: 36px;
        height: 36px;
        background: #fff0f0;
        color: #a51e22;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .bs-card-body {
        padding: 22px;
    }

    /* FILTER PERIODE */

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 200px;
        gap: 20px;
        align-items: end;
    }

    .filter-field {
        width: 100%;
    }

    .filter-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #555;
        margin-bottom: 9px;
    }

    .filter-control {
        width: 100%;
        height: 43px;
        border: 1px solid #dedede;
        border-radius: 8px;
        font-size: 14px;
        box-shadow: none !important;
    }

    .filter-control:focus {
        border-color: #a51e22;
    }

    .btn-filter {
        width: 100%;
        height: 43px;
        border: none;
        border-radius: 8px;
        background: #a51e22;
        color: white;
        font-weight: 600;
        font-size: 14px;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-filter:hover {
        background: #871719;
        color: white;
    }

    /* TABLE */

    .bs-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
        font-size: 13px;
    }

    .bs-table thead th {
        background: #f8f8f9;
        color: #555;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 15px 13px;
        border-top: 1px solid #eeeeee;
        border-bottom: 1px solid #e7e7e7;
        white-space: nowrap;
    }

    .bs-table tbody td {
        padding: 14px 13px;
        color: #444;
        border-bottom: 1px solid #eeeeee;
        vertical-align: middle;
    }

    .bs-table tbody tr:last-child td {
        border-bottom: none;
    }

    .bs-table tbody tr:hover {
        background: #fff8f8;
    }

    .bs-table .text-center {
        text-align: center !important;
    }

    .product-name {
        font-weight: 600;
        color: #333 !important;
        min-width: 160px;
    }

    .number-value {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* BADGE KRITERIA */

    .badge-benefit {
        background: #e5f6ed;
        color: #198754;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-cost {
        background: #fff1dc;
        color: #b7791f;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    /* BADGE STATUS */

    .badge-best {
        display: inline-block;
        background: #fff1d0;
        color: #a56b00;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-regular {
        display: inline-block;
        background: #eeeeee;
        color: #666;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    /* PERINGKAT */

    .rank-number {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f0f0f0;
        color: #555;
        font-weight: 700;
        font-size: 12px;
    }

    .rank-first {
        background: #fff0c2;
        color: #b78100;
    }

    .rank-second {
        background: #eeeeee;
        color: #777;
    }

    .rank-third {
        background: #f8e5d8;
        color: #a65b32;
    }

    .preference-value {
        color: #a51e22 !important;
        font-weight: 700;
    }

    /* PERIODE */

    .period-label {
        display: inline-block;
        background: #fff0f0;
        color: #a51e22;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 8px;
    }

    /* DATA KOSONG */

    .empty-data {
        padding: 30px !important;
        text-align: center;
        color: #999 !important;
    }

    .empty-data i {
        font-size: 25px;
        display: block;
        margin-bottom: 8px;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {

        .bs-card-body {
            padding: 15px;
        }

        .bs-card-header {
            padding: 15px;
        }

        .page-heading h3 {
            font-size: 22px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .bs-table {
            min-width: 700px;
        }
    }
</style>


<div class="container-fluid best-seller-page">

    {{-- JUDUL HALAMAN --}}
    <div class="page-heading">

        <h3>Best Seller</h3>

        <p>
            Penentuan produk terlaris menggunakan metode
            Simple Additive Weighting (SAW).
        </p>

    </div>


    {{-- =====================================
         FILTER PERIODE
    ====================================== --}}
    <div class="bs-card">

        <div class="bs-card-header">

            <div class="bs-card-title">

                <div class="bs-icon">
                    <i class="bi bi-calendar3"></i>
                </div>

                <h5>Filter Periode</h5>

            </div>

        </div>


        <div class="bs-card-body">

            <form action="{{ route('admin.best-seller.index') }}"
                method="GET">

                <div class="filter-grid">

                    {{-- BULAN --}}
                    <div class="filter-field">

                        <label class="filter-label">
                            Bulan
                        </label>

                        <select name="bulan"
                            class="form-select filter-control">

                            @foreach (range(1, 12) as $nomorBulan)

                                <option value="{{ $nomorBulan }}"
                                    {{ $bulan == $nomorBulan ? 'selected' : '' }}>

                                    {{ \Carbon\Carbon::create()->month($nomorBulan)->translatedFormat('F') }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- TAHUN --}}
                    <div class="filter-field">

                        <label class="filter-label">
                            Tahun
                        </label>

                        <select name="tahun"
                            class="form-select filter-control">

                            @foreach (range(now()->year - 3, now()->year + 1) as $nomorTahun)

                                <option value="{{ $nomorTahun }}"
                                    {{ $tahun == $nomorTahun ? 'selected' : '' }}>

                                    {{ $nomorTahun }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- TOMBOL TAMPILKAN --}}
                    <div class="filter-field">

                        <button type="submit"
                            class="btn btn-filter">

                            <i class="bi bi-search me-2"></i>
                            Tampilkan Hasil

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- =====================================
         BOBOT KRITERIA SAW
    ====================================== --}}
    <div class="bs-card">

        <div class="bs-card-header">

            <div class="bs-card-title">

                <div class="bs-icon">
                    <i class="bi bi-sliders"></i>
                </div>

                <h5>Bobot Kriteria SAW</h5>

            </div>

        </div>


        <div class="bs-card-body">

            <div class="table-responsive">

                <table class="bs-table">

                    <thead>

                        <tr>
                            <th class="text-center" width="90">Kode</th>
                            <th>Nama Kriteria</th>
                            <th class="text-center">Jenis Kriteria</th>
                            <th class="text-center">Bobot</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($kriteria as $item)

                            <tr>

                                <td class="text-center">
                                    <strong>{{ $item->code }}</strong>
                                </td>

                                <td class="product-name">
                                    {{ $item->name }}
                                </td>

                                <td class="text-center">

                                    @if ($item->type == 'benefit')

                                        <span class="badge-benefit">
                                            Benefit
                                        </span>

                                    @else

                                        <span class="badge-cost">
                                            Cost
                                        </span>

                                    @endif

                                </td>

                                <td class="text-center number-value">

                                    <strong>
                                        {{ number_format($item->weight, 4) }}
                                    </strong>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="empty-data">

                                    <i class="bi bi-inbox"></i>

                                    Data kriteria belum tersedia.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- =====================================
         HASIL PERHITUNGAN SAW
    ====================================== --}}
    <div class="bs-card">

        <div class="bs-card-header">

            <div class="bs-card-title">

                <div class="bs-icon">
                    <i class="bi bi-trophy"></i>
                </div>

                <div>

                    <h5>Hasil Perhitungan SAW</h5>

                    <span class="period-label">

                        <i class="bi bi-calendar-check me-1"></i>

                        Periode:
                        {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                        {{ $tahun }}

                    </span>

                </div>

            </div>

        </div>


        <div class="bs-card-body">

            <div class="table-responsive">

                <table class="bs-table">

                    <thead>

                        <tr>

                            <th class="text-center">Peringkat</th>

                            <th>Nama Produk</th>

                            <th class="text-center">C1</th>

                            <th class="text-center">C2</th>

                            <th class="text-center">C3</th>

                            <th class="text-center">C4</th>

                            <th class="text-center">Nilai Preferensi</th>

                            <th class="text-center">Status</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($hasilSaw as $indeks => $hasil)

                            <tr>

                                {{-- PERINGKAT --}}
                                <td class="text-center">

                                    <span class="rank-number
                                        {{ $indeks == 0 ? 'rank-first' : '' }}
                                        {{ $indeks == 1 ? 'rank-second' : '' }}
                                        {{ $indeks == 2 ? 'rank-third' : '' }}">

                                        {{ $indeks + 1 }}

                                    </span>

                                </td>


                                {{-- NAMA PRODUK --}}
                                <td class="product-name">
                                    {{ $hasil['name'] }}
                                </td>


                                {{-- C1 --}}
                                <td class="text-center number-value">
                                    {{ $hasil['criteria']['C1'] }}
                                </td>


                                {{-- C2 --}}
                                <td class="text-center number-value">
                                    {{ number_format($hasil['criteria']['C2'], 2) }}
                                </td>


                                {{-- C3 --}}
                                <td class="text-center number-value">
                                    {{ $hasil['criteria']['C3'] }}
                                </td>


                                {{-- C4 --}}
                                <td class="text-center number-value">
                                    {{ number_format($hasil['criteria']['C4'], 0, ',', '.') }}
                                </td>


                                {{-- NILAI PREFERENSI --}}
                                <td class="text-center number-value preference-value">

                                    {{ number_format($hasil['preference'], 4) }}

                                </td>


                                {{-- STATUS --}}
                                <td class="text-center">

                                    @if ($indeks < 3)

                                        <span class="badge-best">

                                            <i class="bi bi-star-fill me-1"></i>
                                            Best Seller

                                        </span>

                                    @else

                                        <span class="badge-regular">
                                            Reguler
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="empty-data">

                                    <i class="bi bi-inbox"></i>

                                    Belum ada data penjualan pada periode ini.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- =====================================
         HASIL NORMALISASI SAW
    ====================================== --}}
    <div class="bs-card">

        <div class="bs-card-header">

            <div class="bs-card-title">

                <div class="bs-icon">
                    <i class="bi bi-calculator"></i>
                </div>

                <h5>Hasil Normalisasi SAW</h5>

            </div>

        </div>


        <div class="bs-card-body">

            <div class="table-responsive">

                <table class="bs-table">

                    <thead>

                        <tr>

                            <th class="text-center">Peringkat</th>

                            <th>Nama Produk</th>

                            <th class="text-center">C1</th>

                            <th class="text-center">C2</th>

                            <th class="text-center">C3</th>

                            <th class="text-center">C4</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($hasilSaw as $indeks => $hasil)

                            <tr>

                                {{-- PERINGKAT --}}
                                <td class="text-center">

                                    <span class="rank-number
                                        {{ $indeks == 0 ? 'rank-first' : '' }}
                                        {{ $indeks == 1 ? 'rank-second' : '' }}
                                        {{ $indeks == 2 ? 'rank-third' : '' }}">

                                        {{ $indeks + 1 }}

                                    </span>

                                </td>


                                {{-- NAMA PRODUK --}}
                                <td class="product-name">
                                    {{ $hasil['name'] }}
                                </td>


                                {{-- NILAI NORMALISASI --}}
                                @foreach (['C1', 'C2', 'C3', 'C4'] as $kode)

                                    <td class="text-center number-value">

                                        {{ number_format($hasil['normalization'][$kode], 4) }}

                                    </td>

                                @endforeach

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="empty-data">

                                    <i class="bi bi-inbox"></i>

                                    Belum ada data normalisasi.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection