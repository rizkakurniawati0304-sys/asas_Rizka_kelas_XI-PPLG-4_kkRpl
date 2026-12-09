@extends('layout')

@section('content')
<style>
    .about-full-desktop { position: relative; left: 50%; right: 50%; margin-left: -50vw; margin-right: -50vw; width: 100vw; min-height: calc(100vh - 64px); background: #f8fafc; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; overflow-x: hidden; padding-bottom: 64px; }
    .hero-profile-banner { position: relative; width: 100%; background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #3730a3 100%); padding: 54px 6% 88px; color: #ffffff; overflow: hidden; }
    .hero-dots { position: absolute; inset: 0; background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1.5px, transparent 1.5px); background-size: 24px 24px; opacity: 0.55; pointer-events: none; }
    .hero-orb-1 { position: absolute; top: -100px; right: 5%; width: 340px; height: 340px; background: #38bdf8; border-radius: 50%; filter: blur(85px); opacity: 0.35; pointer-events: none; }
    .hero-orb-2 { position: absolute; bottom: -120px; left: 10%; width: 300px; height: 300px; background: #818cf8; border-radius: 50%; filter: blur(85px); opacity: 0.35; pointer-events: none; }
    .hero-inner-flex { position: relative; z-index: 2; display: flex; align-items: center; justify-content: space-between; gap: 32px; flex-wrap: wrap; }
    .hero-profile-left { display: flex; align-items: center; gap: 28px; }
    .avatar-glass-ring { width: 138px; height: 138px; border-radius: 50%; background: rgba(255, 255, 255, 0.18); backdrop-filter: blur(10px); border: 2px solid rgba(255, 255, 255, 0.45); padding: 6px; box-shadow: 0 16px 34px rgba(0, 0, 0, 0.22); flex-shrink: 0; }
    .avatar-glass-ring img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; background: #ffffff; }
    .hero-title-area .tag-role { display: inline-block; background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.3); color: #e0f2fe; font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 999px; margin-bottom: 10px; letter-spacing: 0.4px; }
    .hero-title-area h1 { font-size: 34px; font-weight: 800; margin: 0 0 8px; line-height: 1.2; color: #ffffff; }
    .hero-title-area p { font-size: 15px; color: rgba(224, 242, 254, 0.92); margin: 0; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .badge-kelas-hero { background: #ffffff; color: #1d4ed8; font-size: 12.5px; font-weight: 800; padding: 4px 12px; border-radius: 999px; }
    .hero-social-actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-glass-social { display: inline-flex; align-items: center; gap: 9px; padding: 11px 20px; background: rgba(255, 255, 255, 0.14); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 14px; color: #ffffff; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: all 0.2s ease; }
    .btn-glass-social:hover { background: #ffffff; color: #1d4ed8; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); }

    /* BENTO GRID 2 KOLOM SEJAJAR */
    .bento-container { position: relative; z-index: 3; padding: 0 6%; margin-top: -46px; display: grid; grid-template-columns: 1.3fr 1fr; gap: 26px; align-items: stretch; }
    .bento-card { background: #ffffff; border-radius: 22px; border: 1px solid #e2e8f0; padding: 32px 36px; box-shadow: 0 14px 30px -10px rgba(15, 23, 42, 0.06); display: flex; flex-direction: column; justify-content: space-between; }
    .bento-heading { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 18px; display: flex; align-items: center; gap: 10px; }
    .heading-bar { width: 5px; height: 22px; border-radius: 99px; background: linear-gradient(180deg, #2563eb 0%, #4f46e5 100%); }
    .bio-box-modern { background: linear-gradient(135deg, #f0f7ff 0%, #eef2ff 100%); border-radius: 16px; padding: 22px 24px; border-left: 4px solid #2563eb; margin-bottom: 24px; }
    .bio-box-modern p { margin: 0; font-size: 14.5px; font-style: italic; line-height: 1.75; color: #334155; }
    .sub-label { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #64748b; margin: 0 0 12px; }
    .skill-pills-grid { display: flex; gap: 9px; flex-wrap: wrap; margin-bottom: 24px; }
    .skill-pill { background: #f8fafc; color: #1e293b; border: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; padding: 8px 15px; border-radius: 11px; }
    .project-mini-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    .project-mini-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; }
    .project-mini-card strong { display: block; font-size: 13.5px; color: #0f172a; margin-bottom: 4px; }
    .project-mini-card span { font-size: 12.5px; color: #64748b; line-height: 1.5; display: block; }

    /* KOLOM KANAN */
    .identity-stack { display: flex; flex-direction: column; gap: 12px; margin-bottom: 22px; }
    .id-row-card { display: flex; align-items: center; gap: 15px; padding: 14px 18px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; }
    .id-icon { width: 42px; height: 42px; border-radius: 11px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .id-meta small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #94a3b8; margin-bottom: 2px; }
    .id-meta strong { display: block; font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.35; }
    .tech-stack-box { background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 1px solid #e2e8f0; border-radius: 15px; padding: 16px 20px; }
    .tech-row { display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding: 7px 0; border-bottom: 1px dashed #cbd5e1; }
    .tech-row:last-child { border-bottom: none; padding-bottom: 0; }
    .tech-row span { color: #64748b; }
    .tech-row strong { color: #1e293b; font-weight: 700; }
</style>

<div class="about-full-desktop">
    <div class="hero-profile-banner">
        <div class="hero-dots"></div>
        <div class="hero-orb-1"></div>
        <div class="hero-orb-2"></div>

        <div class="hero-inner-flex">
            <div class="hero-profile-left">
                <div class="avatar-glass-ring">
                    <img src="{{ asset('images/avatar.jpg') }}" alt="Foto Profil Rizka Kurniawati">
                </div>
                <div class="hero-title-area">
                    <span class="tag-role">Profil Pembuat Website</span>
                    <h1>Rizka Kurniawati</h1>
                    <p>
                        <span class="badge-kelas-hero">XI PPLG 4</span>
                        <span>Web Developer  UI/UX Design Enthusiast</span>
                    </p>
                </div>
            </div>

            <div class="hero-social-actions">
                <a href="mailto:rizka.kurniawati@gmail.com" class="btn-glass-social">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>rizka.kurniawati@gmail.com</span>
                </a>
                <a href="https://instagram.com" target="_blank" class="btn-glass-social">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    <span>@rizkakurniawati</span>
                </a>
            </div>
        </div>
    </div>

    <div class="bento-container">
        <!-- KOLOM KIRI -->
        <div class="bento-card">
            <div>
                <h2 class="bento-heading"><span class="heading-bar"></span><span>Tentang Pengembang</span></h2>
                <div class="bio-box-modern">
                    <p>"Saya adalah siswi kelas XI PPLG 4 di SMKN 4 Tasikmalaya yang memiliki minat besar dalam bidang perancangan antarmuka pengguna (UI/UX) dan pengembangan website. Website ini dirancang sebagai wadah informasi digital untuk menyajikan profil kompetensi keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) beserta direktori tenaga pengajar secara terstruktur, modern, dan mudah diakses."</p>
                </div>

                <h3 class="sub-label">Fokus  Minat Keahlian</h3>
                <div class="skill-pills-grid">
                    <span class="skill-pill">UI/UX Design</span>
                    <span class="skill-pill">Web Development</span>
                    <span class="skill-pill">Laravel Framework</span>
                    <span class="skill-pill">HTML5  CSS3</span>
                    <span class="skill-pill">Database Management</span>
                </div>
            </div>

            <div>
                <h3 class="sub-label">Tentang Proyek Website Ini</h3>
                <div class="project-mini-grid">
                    <div class="project-mini-card">
                        <strong>Sistem Informasi Jurusan</strong>
                        <span>Menampilkan profil, statistik, dan fasilitas unggulan kompetensi keahlian PPLG.</span>
                    </div>
                    <div class="project-mini-card">
                        <strong>Direktori Pengajar Interaktif</strong>
                        <span>Memudahkan pencarian data identitas serta mata pelajaran guru produktif.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN (IDENTITAS + SPESIFIKASI APLIKASI MENYATU DI DALAM) -->
        <div class="bento-card">
            <div>
                <h2 class="bento-heading"><span class="heading-bar"></span><span>Identitas Akademik</span></h2>
                
                    <div class="id-row-card">
                        <div class="id-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </div>
                        <div class="id-meta">
                            <small>Nomor Induk Siswa (NIS)</small>
                            <strong>242610314</strong>
                        </div>
                    </div>

                    <div class="id-row-card">
                        <div class="id-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div class="id-meta">
                            <small>Asal Sekolah</small>
                            <strong>SMKN 4 Tasikmalaya</strong>
                        </div>
                    </div>

                                        <div class="id-row-card">
                        <div class="id-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <div class="id-meta">
                            <small>Kompetensi Keahlian</small>
                                                    <strong>Pengembangan Perangkat Lunak dan Gim (PPLG)</strong>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="sub-label">Spesifikasi Aplikasi</h3>

                <div class="tech-stack-box">
                    <div class="tech-row">
                        <span>Framework</span>
                        <strong>Laravel Blade  PHP</strong>
                    </div>
                    <div class="tech-row">
                        <span>Tahun Pembuatan</span>
                        <strong>2026</strong>
                    </div>
                    <div class="tech-row">
                        <span>Status Sistem</span>
                        <strong style="color: #059669;">Aktif  Terintegrasi</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
