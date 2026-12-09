<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; background-color: #ffffff; color: #1e293b; overflow-x: hidden; }
        /* Sisi Kiri (Branding Full Layar) */
        .left-panel { background: linear-gradient(145deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%); color: #ffffff; padding: 48px 56px; display: flex; flex-direction: column; justify-content: space-between; }
        .top-brand { display: flex; align-items: center; gap: 14px; font-weight: 700; font-size: 18px; }
        .top-brand img { height: 44px; background: #ffffff; padding: 4px; border-radius: 10px; }
        .center-branding { text-align: center; max-width: 420px; margin: 0 auto; }
        .logo-frame { background: #ffffff; width: 140px; height: 140px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; box-shadow: 0 16px 32px rgba(15, 23, 42, 0.18); padding: 16px; }
        .logo-frame img { width: 100%; height: 100%; object-fit: contain; }
        .center-branding h1 { font-size: 26px; font-weight: 700; margin-bottom: 12px; }
        .center-branding p { font-size: 15px; line-height: 1.65; color: #dbeafe; }
        .bottom-note { font-size: 13px; color: #bfdbfe; text-align: center; }
        /* Sisi Kanan (Form Buat Akun) */
        .right-panel { display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 36px 40px; background-color: #ffffff; }
        .form-container { width: 100%; max-width: 440px; }
        .form-header { margin-bottom: 24px; }
        .form-header h2 { font-size: 26px; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
        .form-header p { font-size: 14px; color: #64748b; }
        .alert-danger { background-color: #fee2e2; color: #b91c1c; padding: 11px 14px; border-radius: 10px; font-size: 13.5px; margin-bottom: 16px; border: 1px solid #fecaca; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; font-size: 13.5px; font-weight: 600; color: #334155; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .input-box { position: relative; display: flex; align-items: center; }
        .input-box input { width: 100%; padding: 12px 14px; background-color: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 14.5px; color: #0f172a; transition: all 0.2s ease; }
        .input-box input:focus { outline: none; background-color: #ffffff; border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12); }
        .btn-submit { width: 100%; padding: 13px; background-color: #2563eb; color: #ffffff; border: none; border-radius: 10px; font-size: 15.5px; font-weight: 600; cursor: pointer; margin-top: 6px; box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25); }
        .btn-submit:hover { background-color: #1d4ed8; }
        .switch-link { text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
        .switch-link a { color: #2563eb; font-weight: 600; text-decoration: none; }
        .switch-link a:hover { text-decoration: underline; }
        /* Responsif Mobile */
        @media (max-width: 850px) {
            body { grid-template-columns: 1fr; }
            .left-panel { padding: 32px 24px; gap: 24px; }
            .logo-frame { width: 90px; height: 90px; margin-bottom: 14px; }
            .center-branding h1 { font-size: 20px; }
            .center-branding p, .bottom-note { display: none; }
            .right-panel { padding: 32px 24px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>
    <div class="left-panel">
        <div class="top-brand">
            <img src="{{ asset('images/logo-smkn4.png') }}" alt="Logo SMKN 4" onerror="this.style.display='none'">
            <span>SMKN 4 Tasikmalaya</span>
        </div>
        <div class="center-branding">
            <div class="logo-frame">
                <img src="{{ asset('images/logo-pplg.jpg') }}" alt="Logo PPLG" onerror="this.style.display='none'">
            </div>
            <h1>Kompetensi Keahlian PPLG</h1>
            <p>Daftarkan akun administrator baru untuk mengelola data guru dan informasi jurusan.</p>
        </div>
        <div class="bottom-note">
            &copy; {{ date('Y') }} PPLG SMKN 4 Tasikmalaya
        </div>
    </div>
    <div class="right-panel">
        <div class="form-container">
            <div class="form-header">
                <h2>Buat Akun Baru</h2>
                <p>Lengkapi data di bawah ini untuk mendaftarkan akun.</p>
            </div>
            @if($errors->any())
                <div class="alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('proses_register') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-box">
                        <input type="text" name="name" id="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-box">
                        <input type="email" name="email" id="email" placeholder="contoh: admin@example.com" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-box">
                            <input type="password" name="password" id="password" placeholder="Min. 6 karakter" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-box">
                            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-submit">Buat Akun</button>
            </form>
            <div class="switch-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>
</body>
</html>
