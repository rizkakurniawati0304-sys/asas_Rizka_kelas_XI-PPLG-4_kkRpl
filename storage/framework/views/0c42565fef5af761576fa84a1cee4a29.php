<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - SMKN 4 Tasikmalaya</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-light: #2563eb;
            --accent: #0ea5e9;
            --dark: #0f172a;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        body {
            background-color: var(--bg-light);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        a { text-decoration: none; }

        /* Navbar Full-Width & Glassmorphism */
        nav {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }
        .nav-container { width: 100%; padding: 14px 48px; display: flex; justify-content: space-between; align-items: center; }
        .brand { display: flex; align-items: center; gap: 14px; cursor: pointer; }
        .brand img { height: 42px; width: auto; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .brand-text { display: flex; flex-direction: column; }
        .brand-title { font-weight: 800; font-size: 18px; color: var(--primary); line-height: 1.1; }
        .brand-sub { font-size: 11px; color: var(--text-muted); font-weight: 600; letter-spacing: 0.5px; }
        
        .nav-right { display: flex; align-items: center; gap: 36px; }
        .nav-links { display: flex; gap: 28px; }
        .nav-links a {
            color: #475569; font-weight: 600; font-size: 14px;
            transition: color 0.2s; position: relative; cursor: pointer; padding: 4px 0;
        }
        .nav-links a:hover, .nav-links a.active-menu { color: var(--primary-light); }
        .nav-links a::after {
            content: ''; position: absolute; width: 0; height: 2.5px; bottom: -2px; left: 0;
            background: var(--primary-light); transition: width 0.25s ease; border-radius: 2px;
        }
        .nav-links a:hover::after, .nav-links a.active-menu::after { width: 100%; }

        .btn-nav {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff; padding: 10px 22px; border-radius: 50px;
            font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-nav:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35); }

        /* Sistem Halaman Terpisah (SPA Views) */
        .page-view {
            display: none;
            flex: 1;
            animation: fadeInPage 0.35s ease;
        }
        .page-view.active-page {
            display: block;
        }
        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Hero Banner Modern Gradient */
        header {
            background: radial-gradient(circle at top right, #1d4ed8 0%, #1e3a8a 45%, #0f172a 100%);
            color: #ffffff;
            padding: 72px 32px 96px;
            position: relative;
        }
        .hero-container { max-width: 1150px; margin: auto; display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 48px; align-items: center; }
        .badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.2);
            color: #93c5fd; font-size: 12px; font-weight: 700; padding: 6px 16px;
            border-radius: 50px; letter-spacing: 0.8px; text-transform: uppercase;
        }
        header h1 { font-size: 42px; font-weight: 800; margin: 20px 0 16px; line-height: 1.15; letter-spacing: -0.5px; }
        header h1 span { color: #38bdf8; }
        header p { color: #cbd5e1; font-size: 16px; margin-bottom: 32px; max-width: 520px; }
        
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .btn-hero-primary {
            background: #ffffff; color: var(--primary); padding: 14px 28px;
            border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); transition: all 0.25s;
        }
        .btn-hero-primary:hover { transform: translateY(-3px); background: #f0f9ff; }
        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.1); color: #ffffff; padding: 14px 24px;
            border-radius: 12px; font-weight: 600; font-size: 14px; cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.25); transition: all 0.25s;
        }
        .btn-hero-secondary:hover { background: rgba(255, 255, 255, 0.2); }

        .hero-img {
            width: 100%; height: 320px; object-fit: cover; border-radius: 20px;
            border: 4px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Floating Highlights Strip */
        .highlights {
            max-width: 1050px; margin: -48px auto 60px; padding: 0 20px; position: relative; z-index: 20;
        }
        .highlights-grid {
            background: #ffffff; border-radius: 18px; padding: 26px 32px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08); border: 1px solid #e2e8f0;
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; text-align: center;
        }
        .highlight-item h4 { font-size: 16px; color: var(--primary); font-weight: 700; margin-bottom: 4px; }
        .highlight-item p { font-size: 13px; color: var(--text-muted); }

        /* Section Common */
        .section { max-width: 1150px; margin: auto; padding: 56px 24px 72px; }
        .section-header { text-align: center; max-width: 650px; margin: 0 auto 44px; }
        .section-tag {
            color: var(--primary-light); font-size: 12px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.2px; display: block; margin-bottom: 8px;
        }
        .section-title { font-size: 30px; font-weight: 800; color: var(--dark); margin-bottom: 10px; }
        .section-sub { color: var(--text-muted); font-size: 15px; }

        /* Mapel Cards */
        .grid-mapel { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .card-mapel {
            background: #ffffff; padding: 28px; border-radius: 18px;
            border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .card-mapel:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 30px rgba(37, 99, 235, 0.1);
            border-color: #93c5fd;
        }
        .card-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, #dbeafe, #eff6ff);
            color: var(--primary-light); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 18px; margin-bottom: 20px;
        }
        .card-mapel h3 { font-size: 19px; font-weight: 700; color: var(--dark); margin-bottom: 10px; }
        .card-mapel p { font-size: 14px; color: var(--text-muted); line-height: 1.65; }

        /* Guru Section */
        .grid-guru { display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; }
        .guru-card {
            background: #ffffff; width: 245px; padding: 28px 20px;
            border-radius: 20px; text-align: center; border: 1px solid #e2e8f0;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .guru-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
            border-color: #bfdbfe;
        }
        .guru-avatar {
            width: 88px; height: 88px; border-radius: 50%; object-fit: cover;
            border: 3px solid #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            margin-bottom: 16px;
        }
        .guru-card h4 { font-size: 16px; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
        .guru-nip { display: block; font-size: 11px; color: #94a3b8; margin-bottom: 12px; }
        .guru-badge {
            display: inline-block; background: #dbeafe; color: #1d4ed8;
            font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 50px;
        }

        /* Profil Saya Section */
        .profile-container { max-width: 1120px; margin: auto; }
        .profile-banner {
            background: linear-gradient(125deg, #0f172a 0%, #1e3a8a 48%, #2563eb 100%);
            border-radius: 28px 28px 0 0;
            padding: 40px 44px 72px;
            color: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 24px;
            position: relative;
            overflow: hidden;
        }
        .profile-banner::before {
            content: ''; position: absolute; width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
            top: -100px; right: -60px; border-radius: 50%; pointer-events: none;
        }
        .profile-main-info { display: flex; align-items: center; gap: 26px; position: relative; z-index: 2; }
        .photo-ring {
            padding: 4px; border-radius: 50%;
            background: linear-gradient(135deg, #38bdf8, #818cf8, #ffffff);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.35); flex-shrink: 0;
        }
        .profile-photo {
            width: 96px; height: 96px; border-radius: 50%; object-fit: cover;
            display: block; border: 3px solid #1e3a8a; background: #ffffff;
        }
        .profile-tag-top {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 11px; font-weight: 700; padding: 4px 14px; border-radius: 50px;
            margin-bottom: 8px; letter-spacing: 0.6px; text-transform: uppercase;
        }
        .profile-name { font-size: 28px; font-weight: 800; line-height: 1.2; margin-bottom: 8px; }
        .profile-sub-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .class-pill {
            background: #ffffff; color: #1e3a8a; font-size: 12px; font-weight: 800;
            padding: 4px 14px; border-radius: 50px;
        }
        .role-text { font-size: 13px; color: #bae6fd; font-weight: 600; }

        .profile-contacts { display: flex; gap: 12px; flex-wrap: wrap; position: relative; z-index: 2; }
        .contact-chip {
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff; padding: 10px 18px; border-radius: 14px;
            font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.25s ease;
        }
        .contact-chip:hover { background: #ffffff; color: #1e3a8a; transform: translateY(-2px); }

        .profile-grid {
            display: grid; grid-template-columns: 1.35fr 1fr; gap: 24px;
            margin-top: -40px; padding: 0 28px; position: relative; z-index: 5;
        }
        .profile-box {
            background: #ffffff; border-radius: 22px; padding: 28px 32px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07); border: 1px solid #e2e8f0;
        }
        .box-heading {
            font-size: 18px; font-weight: 800; color: var(--dark);
            display: flex; align-items: center; gap: 10px; margin-bottom: 18px;
        }
        .box-heading::before {
            content: ''; width: 5px; height: 22px; border-radius: 4px;
            background: linear-gradient(180deg, #2563eb, #38bdf8); display: inline-block;
        }
        .quote-box {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            border: 1px solid #dbeafe; border-left: 4px solid #2563eb;
            border-radius: 14px; padding: 18px 20px;
            font-style: italic; font-size: 14px; color: #334155;
            line-height: 1.65; margin-bottom: 22px;
        }
        .mini-label {
            font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;
            letter-spacing: 0.9px; margin-bottom: 10px; display: block;
        }
        .skills-wrap { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .skill-chip {
            background: #f8fafc; color: #1e293b; font-size: 12px; font-weight: 700;
            padding: 6px 14px; border-radius: 10px; border: 1px solid #cbd5e1;
        }
        .project-mini-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .project-mini-card {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 16px;
        }
        .project-mini-card h5 { font-size: 14px; font-weight: 700; color: var(--primary); margin-bottom: 4px; }
        .project-mini-card p { font-size: 12px; color: var(--text-muted); line-height: 1.5; }

        .id-item {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 12px 16px; margin-bottom: 12px; display: flex; align-items: center; gap: 14px;
        }
        .id-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #dbeafe, #eff6ff); color: #1d4ed8;
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 15px; flex-shrink: 0;
        }
        .id-label { font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.6px; }
        .id-val { font-size: 14px; font-weight: 700; color: var(--dark); }

        .spec-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px;
        }
        .spec-row:last-child { border-bottom: none; }
        .spec-key { color: var(--text-muted); font-weight: 500; }
        .spec-val { font-weight: 700; color: var(--dark); }
        .spec-active {
            color: #059669; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;
            background: #ecfdf5; padding: 3px 10px; border-radius: 50px; font-size: 12px;
        }
        .pulse-dot {
            width: 7px; height: 7px; background: #10b981; border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
        }

        /* Footer */
        footer {
            background: var(--dark); color: #94a3b8; padding: 28px 24px 20px; text-align: center; margin-top: auto;
        }
        .footer-title { color: #ffffff; font-weight: 700; font-size: 15px; margin-bottom: 4px; }
        .footer-sub { font-size: 12px; color: #64748b; margin-bottom: 14px; }
        .footer-copy { border-top: 1px solid #1e293b; padding-top: 14px; font-size: 12px; }

        @media (max-width: 860px) {
            .nav-container { padding: 14px 20px; }
            .hero-container { grid-template-columns: 1fr; text-align: center; }
            header p { margin: 0 auto 28px; }
            .hero-actions { justify-content: center; }
            .highlights-grid { grid-template-columns: 1fr; }
            .profile-grid { grid-template-columns: 1fr; padding: 0 12px; }
            .project-mini-grid { grid-template-columns: 1fr; }
            .nav-links { gap: 14px; font-size: 12px; }
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="brand" onclick="bukaHalaman('profil-jurusan')">
                <img src="<?php echo e(asset('images/logo-smkn4.png')); ?>" alt="Logo SMKN 4">
                <img src="<?php echo e(asset('images/logo-pplg.jpg')); ?>" alt="Logo PPLG">
                <div class="brand-text">
                    <span class="brand-title">PPLG</span>
                    <span class="brand-sub">SMKN 4 TASIKMALAYA</span>
                </div>
            </div>
            <div class="nav-right">
                <div class="nav-links">
                    <a id="menu-profil-jurusan" class="active-menu" onclick="bukaHalaman('profil-jurusan')">Profil Jurusan</a>
                    <a id="menu-mapel" onclick="bukaHalaman('mapel')">Kurikulum & Mapel</a>
                    <a id="menu-guru" onclick="bukaHalaman('guru')">Guru Produktif</a>
                    <a id="menu-profil-saya" onclick="bukaHalaman('profil-saya')">Profil Saya</a>
                </div>
                <div>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn-nav">Ke Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn-nav">Login Admin</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div id="page-profil-jurusan" class="page-view active-page">
        <header>
            <div class="hero-container">
                <div>
                    <span class="badge">✨ Profil Konsentrasi Keahlian</span>
                    <h1>Pengembangan Perangkat Lunak & <span>Gim (PPLG)</span></h1>
                    <p>Mencetak talenta digital kreatif dan siap kerja di bidang rekayasa web, aplikasi mobile, basis data, desain UI/UX, serta pengembangan gim modern.</p>
                    <div class="hero-actions">
                        <a class="btn-hero-primary" onclick="bukaHalaman('mapel')">Jelajahi Kurikulum</a>
                        <a class="btn-hero-secondary" onclick="bukaHalaman('guru')">Kenali Pengajar</a>
                    </div>
                </div>
                <div>
                    <img src="<?php echo e(asset('images/lab.jpg')); ?>" alt="Lab PPLG SMKN 4 Tasikmalaya" class="hero-img">
                </div>
            </div>
        </header>

        <div class="highlights">
            <div class="highlights-grid">
                <div class="highlight-item">
                    <h4>💻 Praktik Berbasis Industri</h4>
                    <p>Pembelajaran langsung menggunakan teknologi & framework terkini.</p>
                </div>
                <div class="highlight-item">
                    <h4>🎮 Web, Mobile & Game Dev</h4>
                    <p>Menguasai pembuatan aplikasi lintas platform dan gim interaktif.</p>
                </div>
                <div class="highlight-item">
                    <h4>🚀 Siap Kerja & Wirausaha</h4>
                    <p>Lulusan dibekali portofolio proyek nyata dan sertifikasi keahlian.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="page-mapel" class="page-view">
        <section class="section">
            <div class="section-header">
                <span class="section-tag">Kurikulum Kejuruan</span>
                <h2 class="section-title">Mata Pelajaran Produktif</h2>
                <p class="section-sub">Kompetensi inti yang dipelajari siswa PPLG untuk membangun solusi perangkat lunak berkualitas.</p>
            </div>
            <div class="grid-mapel">
                <?php $__empty_1 = true; $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $mapel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="card-mapel">
                        <div class="card-icon">0<?php echo e($index + 1); ?></div>
                        <h3><?php echo e($mapel->nama_mapel ?? $mapel->nama ?? 'Nama Mapel'); ?></h3>
                        <p><?php echo e($mapel->deskripsi ?? 'Pembelajaran praktik dan teori standar industri teknologi informasi.'); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="text-align:center; color:#94a3b8; grid-column: 1/-1;">Belum ada data mata pelajaran.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div id="page-guru" class="page-view">
        <section class="section">
            <div class="section-header">
                <span class="section-tag">Tim Pengajar</span>
                <h2 class="section-title">Tenaga Pendidik & Guru Produktif</h2>
                <p class="section-sub">Dibimbing langsung oleh pendidik berpengalaman di bidang rekayasa perangkat lunak.</p>
            </div>
            <div class="grid-guru">
                <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $mapelGuru = $mapels->firstWhere('id', $guru->mata_pelajaran_id);
                    ?>
                    <div class="guru-card">
                        <img src="<?php echo e(asset('images/avatar.jpg')); ?>" alt="Foto <?php echo e($guru->nama_guru ?? 'Guru'); ?>" class="guru-avatar">
                        <h4><?php echo e($guru->nama_guru ?? $guru->nama ?? 'Nama Guru'); ?></h4>
                        <?php if($guru->nip && $guru->nip !== '-'): ?>
                            <span class="guru-nip">NIP. <?php echo e($guru->nip); ?></span>
                        <?php else: ?>
                            <span class="guru-nip">&nbsp;</span>
                        <?php endif; ?>
                        <span class="guru-badge"><?php echo e($mapelGuru ? ($mapelGuru->nama_mapel ?? $mapelGuru->nama) : 'Guru Produktif PPLG'); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="text-align:center; color:#94a3b8; width: 100%;">Belum ada data guru.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div id="page-profil-saya" class="page-view">
        <section class="section">
            <div class="profile-container">
                <div class="profile-banner">
                    <div class="profile-main-info">
                        <div class="photo-ring">
                            <img src="<?php echo e(asset('images/avatar.jpg')); ?>" alt="Foto Rizka Kurniawati" class="profile-photo">
                        </div>
                        <div>
                            <span class="profile-tag-top">✨ Profil Pembuat Website</span>
                            <h2 class="profile-name">Rizka Kurniawati</h2>
                            <div class="profile-sub-row">
                                <span class="class-pill">XI PPLG 4</span>
                                <span class="role-text">Web Developer & UI/UX Design Enthusiast</span>
                            </div>
                        </div>
                    </div>
                    <div class="profile-contacts">
                        <a href="mailto:rizka.kurniawati@gmail.com" class="contact-chip">✉ rizka.kurniawati@gmail.com</a>
                        <a href="https://instagram.com" target="_blank" class="contact-chip">📷 @rizkakurniawati</a>
                    </div>
                </div>

                <div class="profile-grid">
                    <div class="profile-box">
                        <h3 class="box-heading">Tentang Pengembang</h3>
                        <div class="quote-box">
                            "Saya adalah siswi kelas XI PPLG 4 di SMKN 4 Tasikmalaya yang memiliki minat besar dalam bidang perancangan antarmuka pengguna (UI/UX) dan pengembangan website. Website ini dirancang sebagai wadah informasi digital untuk menyajikan profil kompetensi keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) beserta direktori tenaga pengajar secara terstruktur, modern, dan mudah diakses."
                        </div>

                        <span class="mini-label">Fokus Minat Keahlian</span>
                        <div class="skills-wrap">
                            <span class="skill-chip">🎨 UI/UX Design</span>
                            <span class="skill-chip">💻 Web Development</span>
                            <span class="skill-chip">🚀 Laravel Framework</span>
                            <span class="skill-chip">🌐 HTML5 & CSS3</span>
                            <span class="skill-chip">🗄️ Database Management</span>
                        </div>

                        <span class="mini-label">Tentang Proyek Website Ini</span>
                        <div class="project-mini-grid">
                            <div class="project-mini-card">
                                <h5>📊 Sistem Informasi Jurusan</h5>
                                <p>Menampilkan profil, statistik, dan fasilitas unggulan kompetensi keahlian PPLG.</p>
                            </div>
                            <div class="project-mini-card">
                                <h5>👩‍🏫 Direktori Pengajar Interaktif</h5>
                                <p>Memudahkan pencarian data identitas serta mata pelajaran guru produktif.</p>
                            </div>
                        </div>
                    </div>

                    <div class="profile-box">
                        <h3 class="box-heading">Identitas Akademik</h3>
                        
                        <div class="id-item">
                            <div class="id-icon">🪪</div>
                            <div>
                                <div class="id-label">Nomor Induk Siswa (NIS)</div>
                                <div class="id-val">242510314</div>
                            </div>
                        </div>

                        <div class="id-item">
                            <div class="id-icon">🏫</div>
                            <div>
                                <div class="id-label">Asal Sekolah</div>
                                <div class="id-val">SMKN 4 Tasikmalaya</div>
                            </div>
                        </div>

                        <div class="id-item" style="margin-bottom: 22px;">
                            <div class="id-icon">&lt;/&gt;</div>
                            <div>
                                <div class="id-label">Kompetensi Keahlian</div>
                                <div class="id-val">Pengembangan Perangkat Lunak dan Gim (PPLG)</div>
                            </div>
                        </div>

                        <span class="mini-label">Spesifikasi Aplikasi</span>
                        <div class="spec-row">
                            <span class="spec-key">Framework</span>
                            <span class="spec-val">Laravel Blade PHP</span>
                        </div>
                        <div class="spec-row">
                            <span class="spec-key">Tahun Pembuatan</span>
                            <span class="spec-val">2026</span>
                        </div>
                        <div class="spec-row">
                            <span class="spec-key">Status Sistem</span>
                            <span class="spec-active"><span class="pulse-dot"></span> Aktif Terintegrasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer>
        <div class="footer-title">Konsentrasi Keahlian PPLG — SMKN 4 Tasikmalaya</div>
        <div class="footer-sub">Jl. Depok, Sukamenak, Kec. Purbaratu, Kota Tasikmalaya, Jawa Barat</div>
        <div class="footer-copy">
            &copy; 2026 Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) SMKN 4 Tasikmalaya. Dikembangkan oleh Rizka Kurniawati (XI PPLG 4).
        </div>
    </footer>

    <script>
        function bukaHalaman(namaHalaman) {
            document.querySelectorAll('.page-view').forEach(function(el) {
                el.classList.remove('active-page');
            });
            document.querySelectorAll('.nav-links a').forEach(function(el) {
                el.classList.remove('active-menu');
            });

            document.getElementById('page-' + namaHalaman).classList.add('active-page');
            document.getElementById('menu-' + namaHalaman).classList.add('active-menu');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-Rizka-laravel13\resources\views/pengunjung/index.blade.php ENDPATH**/ ?>