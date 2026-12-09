@extends('layout')

@section('title', 'Ubah Password')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Ubah Password</h1>
        <p class="page-subtitle">Perbarui kata sandi akun administrator secara berkala demi keamanan sistem.</p>
    </div>

    <div class="password-layout">
        <!-- Kolom Kiri: Form Ubah Password -->
        <div class="form-card">
            <div class="user-info-bar">
                <div class="user-info-icon">🔒</div>
                <div class="user-info-text">
                    <span>Akun Sedang Aktif</span>
                    <strong>{{ Auth::user()->email ?? 'admin@example.com' }}</strong>
                </div>
            </div>

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <div class="form-group">
                    <label for="current_password">Password Lama</label>
                    <div class="input-wrapper">
                        <input type="password" name="current_password" id="current_password" placeholder="Masukkan password saat ini" required>
                        <button type="button" class="toggle-pass" onclick="toggleInput('current_password')">👁️</button>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="new_password">Password Baru</label>
                        <div class="input-wrapper">
                            <input type="password" name="new_password" id="new_password" placeholder="Minimal 6 karakter" required>
                            <button type="button" class="toggle-pass" onclick="toggleInput('new_password')">👁️</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                        <div class="input-wrapper">
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" placeholder="Ulangi password baru" required>
                            <button type="button" class="toggle-pass" onclick="toggleInput('new_password_confirmation')">👁️</button>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Simpan Password Baru</button>
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan: Tips Keamanan -->
        <div class="tips-card">
            <h3>🛡️ Panduan Keamanan Akun</h3>
            <ul class="tips-list">
                <li>Gunakan kombinasi minimal <strong>6 karakter</strong> atau lebih.</li>
                <li>Gabungkan huruf besar, huruf kecil, dan angka agar sulit ditebak.</li>
                <li>Pastikan <strong>Konfirmasi Password Baru</strong> diketik sama persis dengan password baru.</li>
                <li>Jangan bagikan kata sandi akun administrator kepada pihak lain.</li>
            </ul>
        </div>
    </div>

    <script>
        function toggleInput(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
@endsection
