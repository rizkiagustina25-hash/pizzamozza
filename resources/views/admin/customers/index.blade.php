@extends('layouts.admin')

@section('title', 'Master Data Pelanggan')
@section('page-title', 'Data Pelanggan')

@push('styles')
<style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
            color: #3b2b23;
        }

        .breadcrumb {
            font-size: 13px;
            color: #8a7d75;
            margin-bottom: 22px;
        }

        .breadcrumb span {
            color: #a92820;
        }

        /* =====================================
           BUTTON
        ===================================== */

        .btn-primary {
            border: none;
            background: #a92820;
            color: #fff;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: .2s ease;
        }

        .btn-primary:hover {
            background: #8d201a;
        }

        /* =====================================
           FILTER PELANGGAN
        ===================================== */

        .filter-box {
            background: #fff;
            border: 1px solid #eee5e0;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .filter-form {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-wrapper {
            flex: 1;
        }

        .search-wrapper input,
        .filter-form select {
            width: 100%;
            height: 42px;
            border: 1px solid #ddd3ce;
            border-radius: 7px;
            padding: 0 13px;
            outline: none;
            font-size: 13px;
            background: #fff;
        }

        .search-wrapper input:focus,
        .filter-form select:focus {
            border-color: #a92820;
        }

        .status-filter {
            width: 170px;
        }

        .btn-search {
            height: 42px;
            padding: 0 20px;
            border: none;
            border-radius: 7px;
            background: #a92820;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-search:hover {
            background: #8d201a;
        }

        /* =====================================
           TABEL PELANGGAN
        ===================================== */

        .table-card {
            background: #fff;
            border: 1px solid #e1d8d3;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(61, 48, 41, .05);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        thead {
            background: #faf7f4;
        }

        th {
            text-align: left;
            padding: 13px 10px;
            font-size: 12px;
            color: #75675f;
            font-weight: 700;
            border: 1px solid #e3d9d3;
            white-space: nowrap;
        }

        td {
            padding: 12px 10px;
            font-size: 12.5px;
            border: 1px solid #e8e1dc;
            vertical-align: middle;
            background: #fff;
        }

        tbody tr:nth-child(even) td {
            background: #fffdfc;
        }

        tbody tr:hover td {
            background: #fff2ee;
        }

        .customer-name {
            font-weight: 600;
            color: #3b2b23;
            word-break: break-word;
        }

        .email {
            color: #71655e;
            word-break: break-all;
        }

        .address {
            max-width: 150px;
            color: #71655e;
            line-height: 1.4;
            word-break: break-word;
        }

        /* =====================================
           STATUS PELANGGAN
        ===================================== */

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-active {
            background: #e5f6ea;
            color: #23733a;
        }

        .status-inactive {
            background: #f5e5e3;
            color: #a92820;
        }

        /* =====================================
           TOMBOL AKSI
        ===================================== */

        .actions {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .action-btn {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13.5px;
            transition: .2s ease;
        }

        .btn-detail {
            background: #eee9e5;
            color: #5b4b42;
        }

        .btn-edit {
            background: #fff1df;
            color: #a76516;
        }

        .btn-delete {
            background: #fae5e3;
            color: #a92820;
        }

        .action-btn:hover {
            opacity: .75;
            transform: translateY(-1px);
        }

        /* =====================================
           DATA KOSONG
        ===================================== */

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #8d817a;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 10px;
        }

        /* =====================================
           PAGINATION
        ===================================== */

        .pagination-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            gap: 15px;
        }

        .pagination-info {
            color: #82766f;
            font-size: 12px;
        }

        .pagination {
            display: flex;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            min-width: 32px;
            height: 32px;
            padding: 0 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ddd5d0;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            color: #5d514a;
            background: #fff;
        }

        .pagination .active {
            background: #a92820;
            color: #fff;
            border-color: #a92820;
        }

        .pagination .disabled {
            opacity: .45;
        }

        /* =====================================
           ALERT
        ===================================== */

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e5f6ea;
            color: #23733a;
        }

        .alert-error {
            background: #fae5e3;
            color: #a92820;
        }

        /* =====================================
           MODAL
        ===================================== */

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            inset: 0;
            background: rgba(40, 25, 18, .55);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .2);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 1px solid #eee6e1;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #3b2b23;
        }

        .close {
            border: none;
            background: none;
            font-size: 24px;
            color: #8a7d75;
            cursor: pointer;
        }

        .modal-body {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #4c3e36;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            border: 1px solid #ddd3ce;
            border-radius: 7px;
            padding: 11px 12px;
            outline: none;
            font-size: 13px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 85px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #a92820;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .modal-footer {
            padding: 15px 24px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-secondary {
            border: 1px solid #ddd3ce;
            background: #fff;
            color: #5d514a;
            padding: 10px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        /* =====================================
           DETAIL PELANGGAN
        ===================================== */

        .profile-detail {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-detail .profile-avatar {
            width: 75px;
            height: 75px;
            background: #f2e4dc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 30px;
            color: #a92820;
        }

        .profile-name {
            margin-top: 12px;
            font-size: 19px;
            font-weight: 700;
        }

        .profile-email {
            margin-top: 5px;
            color: #8a7d75;
            font-size: 13px;
        }

        .detail-list {
            border-top: 1px solid #eee6e1;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 13px 0;
            border-bottom: 1px solid #f1ece8;
            font-size: 13px;
            gap: 20px;
        }

        .detail-label {
            color: #8a7d75;
        }

        .detail-value {
            font-weight: 600;
            text-align: right;
        }

        @media (max-width: 900px) {
            .filter-form {
                flex-wrap: wrap;
            }

            .search-wrapper {
                min-width: 100%;
            }

            .status-filter {
                flex: 1;
            }

            table {
                min-width: 720px;
            }
        }

        @media (max-width: 600px) {
            .page-header {
                align-items: flex-start;
                gap: 12px;
                flex-direction: column;
            }

            .pagination-area {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
</style>
@endpush

@section('content')

            {{-- PAGE HEADER --}}
            <div class="page-header">

                <div>
                    <h1 class="page-title">
                        Master Data Pelanggan
                    </h1>
                </div>

                <button type="button"
                    class="btn-primary"
                    onclick="openModal('addModal')">

                    <i class="bi bi-plus-lg"></i>
                    Tambah Pelanggan

                </button>

            </div>


            {{-- BREADCRUMB --}}
            <div class="breadcrumb">

                Dashboard
                 › 
                Master Data
                 › 
                <span>Pelanggan</span>

            </div>


            {{-- ALERT SUCCESS --}}
            @if(session('success'))
                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif


            {{-- ALERT ERROR --}}
            @if($errors->any())
                <div class="alert alert-error">

                    <strong>Data belum berhasil disimpan.</strong>

                    <ul style="margin-top: 8px; margin-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            {{-- =====================================
                 FILTER PELANGGAN
            ====================================== --}}

            <div class="filter-box">

                <form method="GET"
                    action="{{ route('admin.customers.index') }}"
                    class="filter-form">

                    <div class="search-wrapper">
                        <input type="text"
                            name="search"
                            placeholder="Cari nama, email, atau no. HP..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="status-filter">
                        <select name="status">
                            <option value="">Semua</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                </form>

            </div>


            {{-- =====================================
                 TABEL DATA PELANGGAN
            ====================================== --}}

            <div class="table-card">

                @if($customers->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>
                                <tr>
                                    <th width="45">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Alamat</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th width="110">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($customers as $customer)

                                    <tr>

                                        <td>
                                            {{ $customers->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <div class="customer-name">
                                                {{ $customer->name }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="email">
                                                {{ $customer->email }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $customer->no_hp ?? '-' }}
                                        </td>

                                        <td>
                                            <div class="address">
                                                {{ $customer->address ?? '-' }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $customer->created_at ? $customer->created_at->format('d-m-Y') : '-' }}
                                        </td>

                                        <td>
                                            @if($customer->status === 'active')
                                                <span class="status status-active">Aktif</span>
                                            @else
                                                <span class="status status-inactive">Tidak Aktif</span>
                                            @endif
                                        </td>

                                        <td>

                                            <div class="actions">

                                                {{-- DETAIL --}}
                                                <button type="button"
                                                    class="action-btn btn-detail"
                                                    title="Detail"
                                                    onclick="openModal('detailModal{{ $customer->id }}')">
                                                    <i class="bi bi-eye"></i>
                                                </button>

                                                {{-- EDIT --}}
                                                <button type="button"
                                                    class="action-btn btn-edit"
                                                    title="Edit"
                                                    onclick="openModal('editModal{{ $customer->id }}')">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </button>

                                                {{-- DELETE --}}
                                                <form method="POST"
                                                    action="{{ route('admin.customers.destroy', $customer->id) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="action-btn btn-delete"
                                                        title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- PAGINATION --}}
                    <div class="pagination-area">

                        <div class="pagination-info">
                            Menampilkan
                            {{ $customers->firstItem() }}
                            -
                            {{ $customers->lastItem() }}
                            dari
                            {{ $customers->total() }}
                            pelanggan
                        </div>

                        <div class="pagination">

                            @if($customers->onFirstPage())
                                <span class="disabled">‹</span>
                            @else
                                <a href="{{ $customers->previousPageUrl() }}">‹</a>
                            @endif

                            @for($page = 1; $page <= $customers->lastPage(); $page++)
                                @if($page == $customers->currentPage())
                                    <span class="active">{{ $page }}</span>
                                @else
                                    <a href="{{ $customers->url($page) }}">{{ $page }}</a>
                                @endif
                            @endfor

                            @if($customers->hasMorePages())
                                <a href="{{ $customers->nextPageUrl() }}">›</a>
                            @else
                                <span class="disabled">›</span>
                            @endif

                        </div>

                    </div>

                @else

                    <div class="empty">

                        <div class="empty-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h3>Belum ada data pelanggan</h3>

                        <p style="margin-top: 7px;">
                            Silakan tambahkan pelanggan baru.
                        </p>

                    </div>

                @endif

            </div>


{{-- =====================================
     MODAL TAMBAH PELANGGAN
====================================== --}}

<div class="modal"
    id="addModal"
    onclick="closeOutside(event, 'addModal')">

    <div class="modal-box">

        <div class="modal-header">

            <div class="modal-title">
                Tambah Pelanggan
            </div>

            <button type="button"
                class="close"
                onclick="closeModal('addModal')">
                ×
            </button>

        </div>


        <form method="POST"
            action="{{ route('admin.customers.store') }}">

            @csrf

            <div class="modal-body">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" required>{{ old('address') }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>

            </div>


            <div class="modal-footer">

                <button type="button"
                    class="btn-secondary"
                    onclick="closeModal('addModal')">
                    Batal
                </button>

                <button type="submit" class="btn-primary">
                    Simpan Pelanggan
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =====================================
     MODAL DETAIL DAN EDIT PELANGGAN
====================================== --}}

@foreach($customers as $customer)

    {{-- MODAL DETAIL --}}
    <div class="modal"
        id="detailModal{{ $customer->id }}"
        onclick="closeOutside(event, 'detailModal{{ $customer->id }}')">

        <div class="modal-box">

            <div class="modal-header">

                <div class="modal-title">
                    Detail Pelanggan
                </div>

                <button type="button"
                    class="close"
                    onclick="closeModal('detailModal{{ $customer->id }}')">
                    ×
                </button>

            </div>


            <div class="modal-body">

                <div class="profile-detail">

                    <div class="profile-avatar">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="profile-name">
                        {{ $customer->name }}
                    </div>

                    <div class="profile-email">
                        {{ $customer->email }}
                    </div>

                </div>


                <div class="detail-list">

                    <div class="detail-row">
                        <span class="detail-label">No. HP</span>
                        <span class="detail-value">{{ $customer->no_hp ?? '-' }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Alamat</span>
                        <span class="detail-value">{{ $customer->address ?? '-' }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Tanggal Daftar</span>
                        <span class="detail-value">
                            {{ $customer->created_at ? $customer->created_at->format('d-m-Y') : '-' }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Status</span>
                        <span class="detail-value">
                            @if($customer->status === 'active')
                                <span class="status status-active">Aktif</span>
                            @else
                                <span class="status status-inactive">Tidak Aktif</span>
                            @endif
                        </span>
                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button type="button"
                    class="btn-secondary"
                    onclick="closeModal('detailModal{{ $customer->id }}')">
                    Tutup
                </button>

            </div>

        </div>

    </div>


    {{-- MODAL EDIT --}}
    <div class="modal"
        id="editModal{{ $customer->id }}"
        onclick="closeOutside(event, 'editModal{{ $customer->id }}')">

        <div class="modal-box">

            <div class="modal-header">

                <div class="modal-title">
                    Edit Pelanggan
                </div>

                <button type="button"
                    class="close"
                    onclick="closeModal('editModal{{ $customer->id }}')">
                    ×
                </button>

            </div>


            <form method="POST"
                action="{{ route('admin.customers.update', $customer->id) }}">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $customer->name }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ $customer->email }}" required>
                        </div>

                        <div class="form-group">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" value="{{ $customer->no_hp }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="address" required>{{ $customer->address }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>
                            Password Baru
                            <small style="font-weight: normal; color: #999;">
                                (kosongkan jika tidak ingin mengubah)
                            </small>
                        </label>
                        <input type="password" name="password">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="active" {{ $customer->status === 'active' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="inactive" {{ $customer->status === 'inactive' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                        class="btn-secondary"
                        onclick="closeModal('editModal{{ $customer->id }}')">
                        Batal
                    </button>

                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

@endforeach

@endsection

@push('scripts')
<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    function closeOutside(event, id) {
        if (event.target.id === id) {
            closeModal(id);
        }
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal.show').forEach(function(modal) {
                modal.classList.remove('show');
            });
            document.body.style.overflow = '';
        }
    });
</script>
@endpush