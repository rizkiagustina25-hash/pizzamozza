<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - PizzaMozza</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --red: #941919;
            --red-hover: #b52d2d;
            --red-soft: #fdf2f2;
            --cream: #fffaf3;
            --brown: #34241f;
            --muted: #8b776d;
            --border: #ecdcd0;
        }

        body {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            background: var(--cream);
            color: var(--brown);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ================= HEADER ================= */

        .header {
            height: 80px;
            background: #fffdf9;
            border-bottom: 1px solid #f0e1d5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--red);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .brand-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--red);
            letter-spacing: -0.3px;
        }

        .brand-text span {
            color: #d97c6e;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-top: 1px;
        }

        .header-links {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-links form {
            margin: 0;
        }

        .back-button,
        .logout-button {
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .back-button {
            background: #ffffff;
            color: var(--red);
            border: 1.5px solid var(--red);
        }

        .back-button:hover {
            background: var(--red-soft);
            transform: translateY(-1px);
        }

        .logout-button {
            background: var(--red);
            color: #ffffff;
            border: 1.5px solid var(--red);
        }

        .logout-button:hover {
            background: var(--red-hover);
            border-color: var(--red-hover);
            transform: translateY(-1px);
        }

        /* ================= MAIN CONTAINER ================= */

        .container {
            width: 100%;
            max-width: 820px;
            margin: 32px auto 50px;
            padding: 0 22px;
            flex: 1;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb a:hover {
            color: var(--red);
        }

        .breadcrumb span.current {
            color: var(--red);
            font-weight: 600;
        }

        /* ================= PROFILE CARD ================= */

        .profile-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(72, 44, 26, 0.055);
        }

        .card-banner {
            height: 112px;
            background: linear-gradient(125deg, #941919 0%, #c43636 60%, #e06a55 100%);
            padding: 18px 34px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .banner-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 14px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.17);
            backdrop-filter: blur(4px);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
        }

        .card-body {
            padding: 18px 34px 36px;
        }

        /* ================= AVATAR SECTION ================= */

        .avatar-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .avatar-left {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .avatar-wrapper {
            position: relative;
            width: 104px;
            height: 104px;
            margin-top: -64px;
            border-radius: 50%;
            border: 4px solid #ffffff;
            background: #ffe4de;
            box-shadow: 0 8px 20px rgba(52, 36, 31, 0.14);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .profile-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: 700;
            color: var(--red);
            background: linear-gradient(135deg, #ffe6e0, #ffd2c7);
        }

        .avatar-title-wrap {
            padding-top: 2px;
        }

        .title {
            font-size: 26px;
            font-weight: 700;
            color: var(--brown);
            line-height: 1.2;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14.5px;
            margin-top: 4px;
            line-height: 1.4;
        }

        .upload-control {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
        }

        .upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            background: #fff6f4;
            border: 1.5px dashed #d48b8b;
            color: var(--red);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .upload-btn:hover {
            background: #fdeae8;
            border-color: var(--red);
        }

        .file-input-hidden {
            display: none;
        }

        .photo-info {
            color: var(--muted);
            font-size: 12.5px;
        }

        .file-name-preview {
            color: #18865c;
            font-size: 12.5px;
            font-weight: 600;
            display: none;
        }

        /* ================= POPUP NOTIFIKASI ================= */

        .notif-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 15, 15, 0.55);
            backdrop-filter: blur(2px);
            animation: overlayFadeIn 0.2s ease;
        }

        .notif-modal.hide {
            display: none;
        }

        .notif-dialog {
            position: relative;
            width: 100%;
            max-width: 410px;
            padding: 30px 26px 26px;
            text-align: center;
            background: #fffaf3;
            border: 1px solid #f0e1d5;
            border-radius: 22px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.24);
            animation: popupSlideUp 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .notif-close-x {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background: #f5ebe2;
            color: #5c433b;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .notif-close-x:hover {
            background: #ead9cc;
        }

        .notif-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .notif-icon.success {
            background: #e5f8ee;
            color: #16834c;
            box-shadow: 0 8px 20px rgba(22, 131, 76, 0.16);
        }

        .notif-icon.error {
            background: #fdeaea;
            color: #c52828;
            box-shadow: 0 8px 20px rgba(197, 40, 40, 0.16);
        }

        .notif-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--brown);
            margin-bottom: 8px;
        }

        .notif-text {
            font-size: 15px;
            color: #77655c;
            line-height: 1.55;
            margin-bottom: 22px;
        }

        .notif-error-list {
            text-align: left;
            background: #fff1f1;
            border: 1px solid #f5c6c6;
            border-radius: 12px;
            padding: 12px 16px 12px 30px;
            margin-bottom: 22px;
            color: #a81c1c;
            font-size: 14px;
            line-height: 1.55;
        }

        .notif-btn {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 11px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .notif-btn.success {
            background: #16834c;
            box-shadow: 0 6px 16px rgba(22, 131, 76, 0.22);
        }

        .notif-btn.success:hover {
            background: #126b3e;
        }

        .notif-btn.error {
            background: var(--red);
            box-shadow: 0 6px 16px rgba(148, 25, 25, 0.22);
        }

        .notif-btn.error:hover {
            background: var(--red-hover);
        }

        @keyframes overlayFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes popupSlideUp {
            from {
                opacity: 0;
                transform: translateY(14px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ================= FORM GRID & INPUTS ================= */

        .section-divider {
            height: 1px;
            background: #f3e7de;
            margin: 0 0 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14.5px;
            font-weight: 600;
            color: #46322b;
            margin-bottom: 8px;
        }

        .required-dot {
            color: #d63636;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: #9e8a80;
            font-size: 16px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-wrapper.textarea-wrap .input-icon {
            top: 14px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            border: 1.5px solid #e6d6ca;
            border-radius: 12px;
            padding: 12px 14px 12px 42px;
            font-family: inherit;
            font-size: 15px;
            color: var(--brown);
            background: #fffdfb;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 36px;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%238b776d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: #b4a39a;
        }

        .form-input:hover,
        .form-select:hover,
        .form-textarea:hover {
            border-color: #d4beb0;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--red);
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(148, 25, 25, 0.08);
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--red);
        }

        .form-textarea {
            min-height: 92px;
            resize: vertical;
            line-height: 1.55;
        }

        .field-hint {
            margin-top: 6px;
            font-size: 12.5px;
            color: var(--muted);
        }

        /* ================= MULTI-ADDRESS CARDS ================= */

        .address-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .add-address-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1.5px solid var(--red);
            background: #fff6f4;
            color: var(--red);
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .add-address-btn:hover {
            background: var(--red);
            color: #ffffff;
        }

        .address-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .address-item-card {
            padding: 16px 18px;
            border: 1.5px solid #e6d6ca;
            border-radius: 14px;
            background: #fffcf8;
            transition: border-color 0.2s ease;
        }

        .address-item-card.is-primary {
            border-color: var(--red);
            background: #fff8f6;
        }

        .address-item-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .primary-radio-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--red);
            cursor: pointer;
        }

        .primary-radio-label input[type="radio"] {
            accent-color: var(--red);
            width: 16px;
            height: 16px;
        }

        .remove-address-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid #f2c2c2;
            background: #fff0f0;
            color: #b91c1c;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .remove-address-btn:hover {
            background: #dc2626;
            color: #ffffff;
        }

        .address-subgrid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 10px;
        }

        /* ================= BUTTON AREA ================= */

        .button-area {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #f3e7de;
        }

        .cancel-button {
            height: 44px;
            padding: 0 22px;
            border-radius: 11px;
            border: 1.5px solid #e2d1c5;
            background: #ffffff;
            color: #5c4840;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.2s ease;
        }

        .cancel-button:hover {
            border-color: #c7b1a2;
            background: #faf3ed;
            color: var(--brown);
        }

        .save-button {
            height: 44px;
            padding: 0 26px;
            border-radius: 11px;
            border: none;
            background: var(--red);
            color: #ffffff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(148, 25, 25, 0.22);
            transition: all 0.2s ease;
        }

        .save-button:hover {
            background: var(--red-hover);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(148, 25, 25, 0.28);
        }

        /* ================= FOOTER ================= */

        .footer {
            padding: 20px;
            text-align: center;
            color: var(--muted);
            font-size: 13.5px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 760px) {
            .header {
                padding: 0 18px;
                height: 72px;
            }

            .brand-subtitle {
                display: none;
            }

            .brand-text {
                font-size: 21px;
            }

            .back-button,
            .logout-button {
                height: 36px;
                padding: 0 13px;
                font-size: 13.5px;
            }

            .container {
                margin: 22px auto 36px;
                padding: 0 15px;
            }

            .card-banner {
                height: 102px;
                padding: 16px 22px;
            }

            .card-body {
                padding: 16px 22px 26px;
            }

            .avatar-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .avatar-wrapper {
                width: 92px;
                height: 92px;
                margin-top: -54px;
            }

            .title {
                font-size: 23px;
            }

            .upload-control {
                align-items: flex-start;
            }

            .form-grid,
            .address-subgrid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .button-area {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .save-button,
            .cancel-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @php
        $fotoUrl = null;
        if (!empty($user->foto_profile)) {
            $cleanFoto = ltrim($user->foto_profile, '/');
            if (file_exists(public_path('profile/' . $cleanFoto))) {
                $fotoUrl = asset('profile/' . $cleanFoto);
            } elseif (file_exists(public_path('storage/' . $cleanFoto))) {
                $fotoUrl = asset('storage/' . $cleanFoto);
            } elseif (file_exists(public_path($cleanFoto))) {
                $fotoUrl = asset($cleanFoto);
            } else {
                $fotoUrl = asset('profile/' . $cleanFoto);
            }
        }

        $savedAddresses = old('addresses');
        if (is_null($savedAddresses)) {
            if ($user->relationLoaded('addresses') ? $user->addresses->count() : $user->addresses()->count()) {
                $savedAddresses = $user->addresses->map(fn($a) => [
                    'label' => $a->label,
                    'recipient_name' => $a->recipient_name,
                    'phone' => $a->phone,
                    'address' => $a->address,
                    'is_primary' => $a->is_primary,
                ])->toArray();
            } else {
                $savedAddresses = [[
                    'label' => 'Rumah',
                    'recipient_name' => $user->name,
                    'phone' => $user->no_hp,
                    'address' => $user->address ?? '',
                    'is_primary' => true,
                ]];
            }
        }

        $primarySelected = old('primary_address');
        if (is_null($primarySelected)) {
            $foundPrimary = collect($savedAddresses)->search(fn($a) => !empty($a['is_primary']));
            $primarySelected = $foundPrimary !== false ? $foundPrimary : 0;
        }
    @endphp

    {{-- HEADER --}}
    <header class="header">
        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-pizza-slice"></i>
            </div>
            <div>
                <div class="brand-text">Pizza<span>Mozza</span></div>
                <div class="brand-subtitle">Fresh, Tasty, Happiness!</div>
            </div>
        </a>

        <div class="header-links">
            <a href="{{ route('dashboard') }}?menu=profile" class="back-button">
                <i class="bi bi-arrow-left"></i>
                <span>Back</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </header>

    {{-- MAIN --}}
    <main class="container">

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <i class="bi bi-chevron-right" style="font-size: 11px;"></i>
            <a href="{{ route('dashboard') }}?menu=profile">Akun Saya</a>
            <i class="bi bi-chevron-right" style="font-size: 11px;"></i>
            <span class="current">Edit Profile</span>
        </nav>

        <div class="profile-card">

            <div class="card-banner">
                <span class="banner-badge">
                    <i class="bi bi-person-badge"></i>
                    Pengaturan Akun Pelanggan
                </span>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- AVATAR & UPLOAD --}}
                    <div class="avatar-row">
                        <div class="avatar-left">
                            <div class="avatar-wrapper" id="avatarContainer">
                                @if ($fotoUrl)
                                    <img
                                        src="{{ $fotoUrl }}"
                                        alt="Foto Profile"
                                        class="profile-photo"
                                        id="photoPreview"
                                        onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='{{ asset('storage/' . ltrim($user->foto_profile ?? '', '/')) }}';}else{this.style.display='none';document.getElementById('avatarFallback').style.display='flex';}"
                                    >
                                    <div class="photo-placeholder" id="avatarFallback" style="display: none;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @else
                                    <img
                                        src=""
                                        alt="Preview Foto"
                                        class="profile-photo"
                                        id="photoPreview"
                                        style="display: none;"
                                    >
                                    <div class="photo-placeholder" id="avatarFallback">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="avatar-title-wrap">
                                <h1 class="title">Edit Profile</h1>
                                <p class="subtitle">Perbarui informasi akun dan daftar alamat pengirimanmu.</p>
                            </div>
                        </div>

                        <div class="upload-control">
                            <label for="foto_profile" class="upload-btn">
                                <i class="bi bi-camera"></i>
                                <span>Ganti Foto Profil</span>
                            </label>

                            <input
                                type="file"
                                id="foto_profile"
                                name="foto_profile"
                                class="file-input-hidden"
                                accept=".jpg,.jpeg,.png,.webp"
                                onchange="previewProfilePhoto(event)"
                            >

                            <span class="file-name-preview" id="fileNamePreview"></span>
                            <span class="photo-info">JPG, JPEG, PNG, WEBP • Maks. 2 MB</span>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    {{-- GRID INPUT --}}
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="name" class="form-label">
                                Nama Lengkap <span class="required-dot">*</span>
                            </label>

                            <div class="input-wrapper">
                                <i class="bi bi-person input-icon"></i>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-input"
                                    value="{{ old('name', $user->name) }}"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="no_hp" class="form-label">
                                Nomor HP / WhatsApp
                            </label>

                            <div class="input-wrapper">
                                <i class="bi bi-telephone input-icon"></i>
                                <input
                                    type="text"
                                    id="no_hp"
                                    name="no_hp"
                                    class="form-input"
                                    value="{{ old('no_hp', $user->no_hp) }}"
                                    placeholder="Contoh: 081234567890"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                >
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label for="email" class="form-label">
                                Alamat Email <span class="required-dot">*</span>
                            </label>

                            <div class="input-wrapper">
                                <i class="bi bi-envelope input-icon"></i>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-input"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="nama@email.com"
                                    pattern="^[^\s@]+@[^\s@]+\.[^\s@]{2,}$"
                                    title="Masukkan alamat email yang lengkap, contoh: pelanggan0@gmail.com"
                                    required
                                >
                            </div>
                            <span class="field-hint">
                                Gunakan format email lengkap dengan domain (contoh: nama@gmail.com).
                            </span>
                        </div>

                        {{-- DAFTAR MULTI ALAMAT --}}
                        <div class="form-group full-width">
                            <div class="address-section-header">
                                <label class="form-label" style="margin-bottom: 0;">
                                    <i class="bi bi-geo-alt-fill" style="color: var(--red);"></i>
                                    Daftar Alamat Pengiriman
                                </label>

                                <button type="button" class="add-address-btn" onclick="addAddressCard()">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>Tambah Alamat</span>
                                </button>
                            </div>

                            <div class="address-list" id="addressList">
                                @foreach ($savedAddresses as $index => $addr)
                                    @php
                                        $currentLabel = ucfirst(strtolower(trim($addr['label'] ?? 'Rumah')));
                                    @endphp
                                    <div class="address-item-card {{ (int)$primarySelected === $index ? 'is-primary' : '' }}">
                                        <div class="address-item-top">
                                            <label class="primary-radio-label">
                                                <input
                                                    type="radio"
                                                    name="primary_address"
                                                    value="{{ $index }}"
                                                    {{ (int)$primarySelected === $index ? 'checked' : '' }}
                                                    onchange="highlightPrimaryCard(this)"
                                                >
                                                <span>Jadikan Alamat Utama</span>
                                            </label>

                                            <button type="button" class="remove-address-btn" onclick="removeAddressCard(this)">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>

                                        <div class="address-subgrid">
                                            <div class="input-wrapper">
                                                <i class="bi bi-tag input-icon"></i>
                                                <select name="addresses[{{ $index }}][label]" class="form-select">
                                                    <option value="Rumah" {{ $currentLabel === 'Rumah' ? 'selected' : '' }}>Rumah</option>
                                                    <option value="Kantor" {{ $currentLabel === 'Kantor' ? 'selected' : '' }}>Kantor</option>
                                                </select>
                                            </div>

                                            <div class="input-wrapper">
                                                <i class="bi bi-person input-icon"></i>
                                                <input
                                                    type="text"
                                                    name="addresses[{{ $index }}][recipient_name]"
                                                    class="form-input"
                                                    value="{{ $addr['recipient_name'] ?? $user->name }}"
                                                    placeholder="Nama Penerima"
                                                >
                                            </div>

                                            <div class="input-wrapper">
                                                <i class="bi bi-telephone input-icon"></i>
                                                <input
                                                    type="text"
                                                    name="addresses[{{ $index }}][phone]"
                                                    class="form-input"
                                                    value="{{ $addr['phone'] ?? $user->no_hp }}"
                                                    placeholder="No. HP Penerima"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                >
                                            </div>
                                        </div>

                                        <div class="input-wrapper textarea-wrap">
                                            <i class="bi bi-geo-alt input-icon"></i>
                                            <textarea
                                                name="addresses[{{ $index }}][address]"
                                                class="form-textarea"
                                                placeholder="Masukkan alamat lengkap (jalan, nomor rumah, kelurahan, kecamatan)..."
                                            >{{ $addr['address'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <span class="field-hint">
                                Kamu bisa menyimpan lebih dari satu alamat pengiriman. Alamat utama akan dipilih otomatis saat checkout.
                            </span>
                        </div>

                    </div>

                    <div class="button-area">
                        <a href="{{ route('dashboard') }}?menu=profile" class="cancel-button">
                            Batal
                        </a>

                        <button type="submit" class="save-button">
                            <i class="bi bi-check2-circle"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </main>

    {{-- POPUP NOTIFIKASI SUKSES --}}
    @if (session('success'))
        <div class="notif-modal" id="notifModal" data-auto-close="true">
            <div class="notif-dialog" role="dialog" aria-modal="true" aria-labelledby="notifSuccessTitle">
                <button type="button" class="notif-close-x" onclick="closeNotifModal()" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div class="notif-icon success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <h3 class="notif-title" id="notifSuccessTitle">Berhasil Disimpan!</h3>
                <p class="notif-text">{{ session('success') }}</p>

                <button type="button" class="notif-btn success" onclick="closeNotifModal()">
                    Oke, Mengerti
                </button>
            </div>
        </div>
    @endif

    {{-- POPUP NOTIFIKASI ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="notif-modal" id="notifModal">
            <div class="notif-dialog" role="dialog" aria-modal="true" aria-labelledby="notifErrorTitle">
                <button type="button" class="notif-close-x" onclick="closeNotifModal()" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div class="notif-icon error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>

                <h3 class="notif-title" id="notifErrorTitle">Periksa Kembali Data</h3>

                <ul class="notif-error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="notif-btn error" onclick="closeNotifModal()">
                    Perbaiki Sekarang
                </button>
            </div>
        </div>
    @endif

    <footer class="footer">
        © {{ date('Y') }} PizzaMozza. All Rights Reserved.
    </footer>

    <script>
        function closeNotifModal() {
            const modal = document.getElementById('notifModal');
            if (modal) {
                modal.classList.add('hide');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('notifModal');
            if (modal) {
                modal.addEventListener('click', function(event) {
                    if (event.target === modal) {
                        closeNotifModal();
                    }
                });

                if (modal.dataset.autoClose === 'true') {
                    setTimeout(closeNotifModal, 3500);
                }
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeNotifModal();
            }
        });

        function previewProfilePhoto(event) {
            const file = event.target.files[0];
            if (!file) return;

            const previewImg = document.getElementById('photoPreview');
            const fallback = document.getElementById('avatarFallback');
            const fileNameText = document.getElementById('fileNamePreview');

            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
                if (fallback) {
                    fallback.style.display = 'none';
                }
            };
            reader.readAsDataURL(file);

            if (fileNameText) {
                fileNameText.textContent = 'File dipilih: ' + file.name;
                fileNameText.style.display = 'block';
            }
        }

        function reindexAddresses() {
            const cards = document.querySelectorAll('#addressList .address-item-card');
            cards.forEach((card, index) => {
                const radio = card.querySelector('input[type="radio"][name="primary_address"]');
                if (radio) radio.value = index;

                card.querySelectorAll('input, select, textarea').forEach(field => {
                    if (field.name && field.name.startsWith('addresses[')) {
                        field.name = field.name.replace(/addresses\[\d+\]/, `addresses[${index}]`);
                    }
                });
            });
        }

        function highlightPrimaryCard(radio) {
            document.querySelectorAll('#addressList .address-item-card').forEach(card => {
                card.classList.remove('is-primary');
            });
            const parentCard = radio.closest('.address-item-card');
            if (parentCard) parentCard.classList.add('is-primary');
        }

        function addAddressCard() {
            const list = document.getElementById('addressList');
            const index = list.querySelectorAll('.address-item-card').length;
            const defaultName = document.getElementById('name')?.value || '';
            const defaultPhone = document.getElementById('no_hp')?.value || '';

            const card = document.createElement('div');
            card.className = 'address-item-card' + (index === 0 ? ' is-primary' : '');
            card.innerHTML = `
                <div class="address-item-top">
                    <label class="primary-radio-label">
                        <input type="radio" name="primary_address" value="${index}" ${index === 0 ? 'checked' : ''} onchange="highlightPrimaryCard(this)">
                        <span>Jadikan Alamat Utama</span>
                    </label>
                    <button type="button" class="remove-address-btn" onclick="removeAddressCard(this)">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
                <div class="address-subgrid">
                    <div class="input-wrapper">
                        <i class="bi bi-tag input-icon"></i>
                        <select name="addresses[${index}][label]" class="form-select">
                            <option value="Rumah" ${index === 0 ? 'selected' : ''}>Rumah</option>
                            <option value="Kantor" ${index > 0 ? 'selected' : ''}>Kantor</option>
                        </select>
                    </div>
                    <div class="input-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="addresses[${index}][recipient_name]" class="form-input" value="${defaultName}" placeholder="Nama Penerima">
                    </div>
                    <div class="input-wrapper">
                        <i class="bi bi-telephone input-icon"></i>
                        <input type="text" name="addresses[${index}][phone]" class="form-input" value="${defaultPhone}" placeholder="No. HP Penerima" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                </div>
                <div class="input-wrapper textarea-wrap">
                    <i class="bi bi-geo-alt input-icon"></i>
                    <textarea name="addresses[${index}][address]" class="form-textarea" placeholder="Masukkan alamat lengkap (jalan, nomor rumah, kelurahan, kecamatan)..."></textarea>
                </div>
            `;
            list.appendChild(card);
            reindexAddresses();
        }

        function removeAddressCard(button) {
            const list = document.getElementById('addressList');
            const cards = list.querySelectorAll('.address-item-card');
            if (cards.length <= 1) {
                alert('Minimal harus ada 1 form alamat.');
                return;
            }
            const card = button.closest('.address-item-card');
            const wasPrimary = card.querySelector('input[type="radio"]')?.checked;
            card.remove();
            reindexAddresses();

            if (wasPrimary) {
                const firstRadio = list.querySelector('input[type="radio"][name="primary_address"]');
                if (firstRadio) {
                    firstRadio.checked = true;
                    highlightPrimaryCard(firstRadio);
                }
            }
        }
    </script>

</body>

</html>