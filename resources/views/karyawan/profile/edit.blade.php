@extends('layouts.karyawan')

@section('title', 'Profil Saya')

@push('styles')
<style>
    .profile-card {
        max-width: 720px;
        padding: 28px;
        background: var(--pm-white);
        border: 1px solid var(--pm-border);
        border-radius: 15px;
    }

    .profile-card + .profile-card {
        margin-top: 22px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 4px;
        font-size: 15px;
        font-weight: 700;
    }

    .section-title i {
        color: var(--pm-maroon);
    }

    .section-hint {
        margin-bottom: 20px;
        font-size: 12px;
        color: var(--pm-muted);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .form-group input {
        width: 100%;
        height: 42px;
        padding: 0 14px;
        border: 1px solid var(--pm-border);
        border-radius: 8px;
        background: var(--pm-white);
        color: var(--pm-text);
        font-size: 13px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-group input:focus {
        border-color: var(--pm-maroon);
        box-shadow: 0 0 0 3px rgba(148, 25, 25, .12);
    }

    .form-group input[readonly] {
        background: var(--pm-cream);
        color: var(--pm-muted);
    }

    .form-group small {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        color: var(--pm-muted);
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--pm-border);
    }

    @media (max-width: 700px) {
        .profile-card {
            padding: 20px 16px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

    <div class="page-heading">
        <div>
            <div class="heading-label">Akun</div>
            <h1>Profil Saya</h1>
            <div class="page-description">
                Perbarui data akun dan password Anda.
            </div>
        </div>
    </div>

    <form action="{{ route('karyawan.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <section class="profile-card">
            <div class="section-title">
                <i class="bi bi-person"></i>
                Data Akun
            </div>
            <div class="section-hint">Nama dan kontak yang tampil di sistem.</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nama <span style="color:#b91c1c;">*</span></label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $user->name) }}"
                           maxlength="255" required>
                </div>

                <div class="form-group">
                    <label for="email">Email <span style="color:#b91c1c;">*</span></label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           maxlength="255" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp"
                           value="{{ old('no_hp', $user->no_hp) }}"
                           maxlength="20" placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <input type="text" id="role" value="Karyawan" readonly>
                </div>
            </div>
        </section>

        <section class="profile-card">
            <div class="section-title">
                <i class="bi bi-shield-lock"></i>
                Ganti Password
            </div>
            <div class="section-hint">Kosongkan bagian ini jika tidak ingin mengganti password.</div>

            <div class="form-grid">
                <div class="form-group full">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password"
                           autocomplete="current-password">
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password"
                           autocomplete="new-password">
                    <small>Minimal 8 karakter.</small>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Ulangi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           autocomplete="new-password">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-lg"></i>
                    Simpan Perubahan
                </button>
            </div>
        </section>
    </form>

@endsection
