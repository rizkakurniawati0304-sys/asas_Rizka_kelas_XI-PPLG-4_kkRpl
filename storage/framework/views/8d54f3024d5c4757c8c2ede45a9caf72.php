<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #1e293b;
        }

        .container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* BAGIAN KIRI: Branding & Visual */
        .left-panel {
            position: relative;
            width: 50%;
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #3730a3 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px 48px;
            overflow: hidden;
        }

        /* Pola titik halus */
        .dot-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
            opacity: 0.6;
            pointer-events: none;
        }

        /* Efek cahaya melingkar */
        .glow-top {
            position: absolute;
            top: -100px;
            left: -100px;
            width: 350px;
            height: 350px;
            background: #3b82f6;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.5;
            pointer-events: none;
        }

        .glow-bottom {
            position: absolute;
            bottom: -100px;
            right: -100px;
            width: 350px;
            height: 350px;
            background: #22d3ee;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.35;
            pointer-events: none;
        }

        /* Header Sekolah */
        .school-header {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .school-logo-box {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .school-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .school-title h2 {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
        }

        .school-title p {
            font-size: 12px;
            color: #bfdbfe;
            margin-top: 2px;
        }

        /* Konten Tengah PPLG */
        .center-branding {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            max-width: 420px;
            margin: auto;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .pplg-glass-card {
            animation: float 4s ease-in-out infinite;
            width: 125px;
            height: 125px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 26px;
            padding: 12px;
            margin-bottom: 28px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        .pplg-inner-box {
            width: 100%;
            height: 100%;
            background: #ffffff;
            border-radius: 18px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .pplg-inner-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: rgba(59, 130, 246, 0.35);
            border: 1px solid rgba(147, 197, 253, 0.35);
            border-radius: 999px;
            color: #a5f3fc;
            margin-bottom: 14px;
        }

        .center-branding h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 14px;
        }

        .center-branding h1 span {
            color: #67e8f9;
        }

        .center-branding p {
            font-size: 15px;
            color: rgba(219, 234, 254, 0.9);
            line-height: 1.6;
        }

        /* Footer Kiri */
        .left-footer {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: rgba(191, 219, 254, 0.85);
        }

        .footer-links {
            display: flex;
            gap: 16px;
        }

        .footer-links a {
            color: rgba(191, 219, 254, 0.85);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: #ffffff;
        }

        /* BAGIAN KANAN: Form Login */
        .right-panel {
            width: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 48px;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
        }

        /* Alert Error & Sukses */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-error ul {
            margin-left: 18px;
            margin-top: 4px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #059669;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* Input Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-box input {
            width: 100%;
            padding: 13px 16px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: all 0.2s ease;
        }

        .input-box input:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .toggle-btn {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 6px;
        }

        .toggle-btn:hover {
            color: #2563eb;
        }

        /* Tombol Submit */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25);
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 6px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 24px rgba(37, 99, 235, 0.35);
        }

        /* Link Register */
        .register-area {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        .register-area a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .register-area a:hover {
            text-decoration: underline;
        }

        /* Responsif Layar HP */
        @media (max-width: 850px) {
            .container {
                flex-direction: column;
            }
            .left-panel, .right-panel {
                width: 100%;
                padding: 32px 24px;
            }
            .center-branding {
                margin: 32px auto;
            }
            .left-footer {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- BAGIAN KIRI: Branding & Visual -->
        <div class="left-panel">
            <div class="dot-pattern"></div>
            <div class="glow-top"></div>
            <div class="glow-bottom"></div>

            <!-- Header Sekolah -->
            <div class="school-header">
                <div class="school-logo-box">
                    <img src="<?php echo e(asset('images/logo-smkn4.png')); ?>" alt="Logo SMKN 4 Tasikmalaya">
                </div>
                <div class="school-title">
                    <h2>SMKN 4 Tasikmalaya</h2>
                    <p>Sekolah Pusat Keunggulan</p>
                </div>
            </div>

            <!-- Konten Tengah PPLG -->
            <div class="center-branding">
                <div class="pplg-glass-card">
                    <div class="pplg-inner-box">
                        <img src="<?php echo e(asset('images/logo-pplg.jpg')); ?>" alt="Logo PPLG">
                    </div>
                </div>

                <span class="badge">Portal Akademik & Guru</span>
                <h1>Kompetensi Keahlian <span>PPLG</span></h1>
                <p>Sistem Informasi Akademik & Direktori Tenaga Pengajar Pengembangan Perangkat Lunak dan Gim.</p>
            </div>

            <!-- Footer Kiri -->
            <div class="left-footer">
                <p> <?php echo e(date('Y')); ?> PPLG SMKN 4 Tasikmalaya. All rights reserved.</p>
                <div class="footer-links">
                    <a href="#">Bantuan</a>
                    <a href="#">Kebijakan Privasi</a>
                </div>
            </div>
        </div>

        <!-- BAGIAN KANAN: Form Login -->
        <div class="right-panel">
            <div class="form-wrapper">
                <div class="form-header">
                    <h2>Selamat Datang! 👋</h2>
                    <p>Silakan masuk menggunakan akun administrator Anda untuk mengakses dashboard.</p>
                </div>

                <!-- Pesan Error Validasi -->
                <?php if($errors->any()): ?>
                    <div class="alert-error">
                        <strong>Gagal Masuk:</strong>
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Pesan Sukses -->
                <?php if(session('success')): ?>
                    <div class="alert-success">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form action="<?php echo e(url('/login')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-box">
                            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="contoh: admin@example.com">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-box">
                            <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi" style="padding-right: 65px;">
                            <button type="button" class="toggle-btn" id="toggleText" onclick="togglePassword()">Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        Masuk ke Dashboard 
                    </button>
                </form>

                <!-- Link Daftar -->
                <div class="register-area">
                    Belum punya akun? 
                    <a href="<?php echo e(Route::has('register') ? route('register') : url('/register')); ?>">Buat Akun Baru</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleText = document.getElementById('toggleText');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleText.textContent = 'Sembunyi';
            } else {
                passwordInput.type = 'password';
                toggleText.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-Rizka-laravel13\resources\views/login.blade.php ENDPATH**/ ?>