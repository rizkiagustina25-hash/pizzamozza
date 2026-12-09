<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Seller (SPK SAW) - PizzaMozza</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================
           MAIN & TOPBAR
        ========================= */
        .main-wrapper {
            margin-left: 265px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: 64px;
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #292929;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: right;
        }

        .topbar-right strong {
            display: block;
            font-size: 12px;
        }

        .topbar-right span {
            font-size: 10px;
            color: #888;
        }

        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #fff0f0;
            color: #941919;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .content-area {
            padding: 28px 32px;
        }

        /* =========================
           SAW CONTENT STYLES
        ========================= */
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-heading h2 {
            font-size: 27px;
            color: #292929;
        }

        .page-heading p {
            margin-top: 8px;
            color: #888;
            font-size: 12px;
        }

        .btn-apply {
            background: #941919;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(148, 25, 25, .22);
            transition: .2s;
        }

        .btn-apply:hover {
            background: #781313;
        }

        .alert-ok {
            background: #e8f7ed;
            color: #27814c;
            border: 1px solid #bce8cb;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-err {
            background: #fff0f0;
            color: #941919;
            border: 1px solid #f5c6c6;
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .panel {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .panel-header {
            padding: 18px 23px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .panel-header h3 {
            font-size: 15px;
            color: #333;
        }

        .panel-header h3 i {
            color: #941919;
            margin-right: 6px;
        }

        .panel-header span {
            font-size: 11px;
            color: #888;
        }

        .panel-body {
            padding: 20px 23px;
        }

        .criteria-form {
            display: grid;
            grid-template-columns: 110px 1fr 140px 130px 90px auto;
            gap: 10px;
            margin-bottom: 18px;
        }

        .form-ctrl {
            height: 40px;
            padding: 0 12px;
            border: 1px solid #dedede;
            border-radius: 8px;
            font-size: 12px;
            color: #333;
            background: #fff;
            width: 100%;
            outline: none;
        }

        .form-ctrl:focus {
            border-color: #941919;
        }

        .btn-add {
            height: 40px;
            padding: 0 16px;
            background: #941919;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-add:hover {
            background: #781313;
        }

        .btn-del {
            background: #fff0f0;
            color: #941919;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead {
            background: #faf7f5;
        }

        th {
            padding: 14px 16px;
            text-align: left;
            color: #776a64;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
        }

        td {
            padding: 14px 16px;
            border-top: 1px solid #eee;
            font-size: 13px;
            color: #444;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fffaf8;
        }

        .num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .badge-benefit {
            background: #e8f7ed;
            color: #27814c;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .badge-cost {
            background: #fff0f0;
            color: #941919;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .badge-rank1 {
            background: #941919;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .badge-best {
            background: #941919;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        @media (max-width: 900px) {
            .criteria-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
        .logout-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 15, 15, .55);
        }

        .logout-modal.show {
            display: flex;
        }

        .logout-dialog {
            width: 100%;
            max-width: 380px;
            padding: 30px 25px;
            text-align: center;
            background: #fffaf3;
            border: 1px solid #f0e1d5;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .2);
            animation: popupFadeIn .2s ease;
        }

        .logout-modal-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f8e5e2;
            color: #941919;
            font-size: 28px;
        }

        .logout-dialog h3 {
            margin-bottom: 10px;
            color: #34241f;
            font-size: 21px;
        }

        .logout-dialog p {
            margin-bottom: 24px;
            color: #81716a;
            font-size: 13px;
            line-height: 1.6;
        }

        .logout-modal-actions {
            display: flex;
            gap: 10px;
        }

        .logout-modal-actions button {
            flex: 1;
            min-height: 42px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .cancel-logout {
            border: 1px solid #e5d4c9;
            background: #fff;
            color: #59453d;
        }

        .cancel-logout:hover {
            background: #f5ebe3;
        }

        .confirm-logout {
            border: none;
            background: #941919;
            color: #fff;
        }

        .confirm-logout:hover {
            background: #7d1414;
        }

        @keyframes popupFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</head>
<body>

    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <i class="bi bi-list"></i>
                <span>Best Seller (SPK SAW)</span>
            </div>
            <div class="topbar-right">
                <div>
                    <strong>{{ auth()->user()->name ?? 'Admin PizzaMozza' }}</strong>
                    <span>Administrator</span>
                </div>
                <div class="topbar-avatar"><i class="bi bi-person"></i></div>
            </div>
        </header>

        <main class="content-area">
            @php
                $sawData = $sawData ?? [];
                $sawCriteria = $sawData['criteria'] ?? $criteria ?? collect();
                $sawProducts = $sawData['products'] ?? $products ?? collect();
                $matrixX = $sawData['matrix_x'] ?? [];
                $matrixR = $sawData['matrix_r'] ?? [];
                $weightedMatrix = $sawData['weighted_matrix'] ?? [];
                $normalizedWeights = $sawData['normalized_weights'] ?? [];
                $ranks = $sawData['ranks'] ?? [];
                $maxMin = $sawData['max_min'] ?? [];
            @endphp

            <div class="page-heading">
                <div>
                    <h2>Analisis Best Seller (Metode SAW)</h2>
                    <p>Perhitungan otomatis C1 (Terjual 30 Hari), C2 (Rating), C3 (Repeat Order), dan C4 (Harga) sesuai rumus manual Excel.</p>
                </div>

                <form action="{{ route('admin.saw.apply') }}" method="POST" onsubmit="return confirm('Terapkan peringkat 1 SAW sebagai produk Best Seller di halaman pelanggan?')">
                    @csrf
                    <button type="submit" class="btn-apply">
                        <i class="bi bi-check2-circle"></i> Terapkan Best Seller
                    </button>
                </form>
            </div>

            @if(session('success'))
                <div class="alert-ok"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert-err"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-err">
                    <ul style="padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 1. KRITERIA & BOBOT --}}
            <section class="panel">
                <div class="panel-header">
                    <h3><i class="bi bi-sliders"></i> 1. Kriteria &amp; Normalisasi Bobot (W<sub>j</sub>)</h3>
                    <span>Total Bobot Awal: <strong>{{ number_format((float) ($sawData['total_raw_weight'] ?? $sawCriteria->sum('weight')), 2) }}</strong> | Total W<sub>j</sub>: <strong>1.0000</strong></span>
                </div>

                <div class="panel-body">
                    <form action="{{ route('admin.saw.criteria.store') }}" method="POST" class="criteria-form">
                        @csrf
                        <input type="text" name="code" class="form-ctrl" placeholder="Kode (C1..C4)" required>
                        <input type="text" name="name" class="form-ctrl" placeholder="Nama Kriteria" required>
                        <select name="type" class="form-ctrl" required>
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                        <input type="number" step="0.01" min="0" name="weight" class="form-ctrl" placeholder="Bobot (mis. 40)" required>
                        <input type="number" name="order" class="form-ctrl" placeholder="Urutan" min="0" value="0">
                        <button type="submit" class="btn-add"><i class="bi bi-plus-lg"></i> Tambah</button>
                    </form>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>KODE</th>
                                    <th>NAMA KRITERIA</th>
                                    <th style="text-align:center;">ATRIBUT</th>
                                    <th class="num">BOBOT AWAL (w<sub>j</sub>)</th>
                                    <th class="num">BOBOT NORMALISASI (W<sub>j</sub>)</th>
                                    <th style="text-align:center;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sawCriteria as $c)
                                    @php
                                        $totalW = (float) ($sawData['total_raw_weight'] ?? $sawCriteria->sum('weight'));
                                        $wj = $normalizedWeights[$c->id] ?? ($totalW > 0 ? ((float)$c->weight / $totalW) : 0);
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $c->code }}</strong></td>
                                        <td>{{ $c->name }}</td>
                                        <td style="text-align:center;">
                                            <span class="{{ $c->type === 'cost' ? 'badge-cost' : 'badge-benefit' }}">
                                                {{ strtoupper($c->type) }}
                                            </span>
                                        </td>
                                        <td class="num">{{ number_format((float) $c->weight, 2) }}</td>
                                        <td class="num"><strong>{{ number_format((float) $wj, 4) }}</strong></td>
                                        <td style="text-align:center;">
                                            <form action="{{ route('admin.saw.criteria.destroy', $c->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kriteria {{ $c->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-del" title="Hapus"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align:center; color:#888; padding:24px;">
                                            Belum ada kriteria SAW. Tambahkan C1 (Terjual), C2 (Rating), C3 (Repeat Order), dan C4 (Harga).
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- 2. MATRIKS KEPUTUSAN (X) --}}
            <section class="panel">
                <div class="panel-header">
                    <h3><i class="bi bi-table"></i> 2. Matriks Keputusan (X<sub>ij</sub>) — Data Real-Time</h3>
                    <span>Ditarik otomatis dari transaksi, rating, dan harga produk</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>ALTERNATIF PRODUK</th>
                                @foreach($sawCriteria as $c)
                                    <th class="num">{{ $c->code }} ({{ strtoupper($c->name) }})</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sawProducts as $prod)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $prod->name }}</strong></td>
                                    @foreach($sawCriteria as $c)
                                        @php $val = $matrixX[$prod->id][$c->id] ?? 0; @endphp
                                        <td class="num">
                                            @if(strtoupper($c->code) === 'C4')
                                                Rp{{ number_format((float) $val, 0, ',', '.') }}
                                            @else
                                                {{ number_format((float) $val, strtoupper($c->code) === 'C2' ? 2 : 0, ',', '.') }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $sawCriteria->count() + 2 }}" style="text-align:center; color:#888; padding:24px;">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($sawCriteria->isNotEmpty() && $sawProducts->isNotEmpty())
                            <tfoot>
                                <tr style="background:#faf7f5; font-weight:700;">
                                    <td colspan="2">Pembagi Excel (Max Benefit / Min Cost)</td>
                                    @foreach($sawCriteria as $c)
                                        @php
                                            $mm = $maxMin[$c->id] ?? ['max' => 1, 'min' => 1];
                                            $divisor = $c->type === 'cost' ? $mm['min'] : $mm['max'];
                                        @endphp
                                        <td class="num">
                                            {{ $c->type === 'cost' ? 'Min:' : 'Max:' }}
                                            @if(strtoupper($c->code) === 'C4')
                                                Rp{{ number_format((float) $divisor, 0, ',', '.') }}
                                            @else
                                                {{ number_format((float) $divisor, strtoupper($c->code) === 'C2' ? 2 : 0, ',', '.') }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </section>

            {{-- 3. MATRIKS NORMALISASI (R) --}}
            <section class="panel">
                <div class="panel-header">
                    <h3><i class="bi bi-calculator"></i> 3. Matriks Normalisasi (R<sub>ij</sub>)</h3>
                    <span>Benefit = X<sub>ij</sub> / Max | Cost = Min / X<sub>ij</sub></span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>ALTERNATIF PRODUK</th>
                                @foreach($sawCriteria as $c)
                                    <th class="num">{{ $c->code }} ({{ strtoupper($c->type) }})</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sawProducts as $prod)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $prod->name }}</strong></td>
                                    @foreach($sawCriteria as $c)
                                        @php $norm = $matrixR[$prod->id][$c->id] ?? 0; @endphp
                                        <td class="num">{{ number_format((float) $norm, 4) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 4. PERANKINGAN & NILAI PREFERENSI (V) --}}
            <section class="panel">
                <div class="panel-header">
                    <h3><i class="bi bi-trophy"></i> 4. Hasil Akhir Preferensi (V<sub>i</sub> = &Sigma; W<sub>j</sub> &times; R<sub>ij</sub>) &amp; Ranking</h3>
                    <span>Produk peringkat 1 akan mendapatkan ikon Best Seller berwarna merah di halaman pelanggan</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>RANKING</th>
                                <th>PRODUK</th>
                                @foreach($sawCriteria as $c)
                                    <th class="num">W<sub>{{ $c->code }}</sub> &times; R<sub>{{ $c->code }}</sub></th>
                                @endforeach
                                <th class="num">SKOR AKHIR (V<sub>i</sub>)</th>
                                <th style="text-align:center;">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ranks as $row)
                                @php
                                    $pid = $row['product_id'];
                                    $prodModel = $sawProducts->firstWhere('id', $pid);
                                    $isBest = (bool) ($row['is_best_seller'] ?? $prodModel?->is_best_seller ?? false);
                                @endphp
                                <tr>
                                    <td>
                                        @if($row['rank'] === 1)
                                            <span class="badge-rank1">#1</span>
                                        @else
                                            <strong>#{{ $row['rank'] }}</strong>
                                        @endif
                                    </td>
                                    <td><strong>{{ $row['product_name'] }}</strong></td>
                                    @foreach($sawCriteria as $c)
                                        @php
                                            $totalW = (float) ($sawData['total_raw_weight'] ?? $sawCriteria->sum('weight'));
                                            $wj = $normalizedWeights[$c->id] ?? ($totalW > 0 ? ((float)$c->weight / $totalW) : 0);
                                            $wr = $weightedMatrix[$pid][$c->id] ?? ($wj * ($matrixR[$pid][$c->id] ?? 0));
                                        @endphp
                                        <td class="num">{{ number_format((float) $wr, 4) }}</td>
                                    @endforeach
                                    <td class="num"><strong style="color:#941919; font-size:14px;">{{ number_format((float) $row['score'], 4) }}</strong></td>
                                    <td style="text-align:center;">
                                        @if($isBest)
                                            <span class="badge-best"><i class="fa-solid fa-crown"></i> Best Seller</span>
                                        @elseif($row['rank'] === 1 && $row['score'] > 0)
                                            <span style="color:#27814c; font-size:12px; font-weight:700;">Kandidat Teratas</span>
                                        @else
                                            <span style="color:#999;">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $sawCriteria->count() + 4 }}" style="text-align:center; color:#888; padding:24px;">
                                        Belum ada data perankingan SAW.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    {{-- POPUP KONFIRMASI LOGOUT --}}
    <div class="logout-modal" id="logoutModal" aria-hidden="true">
        <div class="logout-dialog" role="dialog" aria-modal="true" aria-labelledby="logoutTitle">
            <div class="logout-modal-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>
            <h3 id="logoutTitle">Keluar dari Akun?</h3>
            <p>Apakah kamu yakin ingin keluar dari dashboard PizzaMozza?</p>
            <div class="logout-modal-actions">
                <button type="button" class="cancel-logout" onclick="closeLogoutModal()">Tidak, Kembali</button>
                <button type="button" class="confirm-logout" onclick="confirmLogout()">Ya, Keluar</button>
            </div>
        </div>
    </div>

    <script>
        const logoutModal = document.getElementById('logoutModal');

        function openLogoutModal() {
            logoutModal.classList.add('show');
            logoutModal.setAttribute('aria-hidden', 'false');
        }

        function closeLogoutModal() {
            logoutModal.classList.remove('show');
            logoutModal.setAttribute('aria-hidden', 'true');
        }

        function confirmLogout() {
            document.getElementById('logoutForm').submit();
        }

        logoutModal.addEventListener('click', function (event) {
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeLogoutModal();
            }
        });
    </script>
</body>
</html>