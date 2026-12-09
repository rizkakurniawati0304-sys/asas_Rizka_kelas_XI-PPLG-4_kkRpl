<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-light: #2563eb;
            --emerald: #059669;
            --dark: #0f172a;
            --bg-body: #f1f5f9;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        body { background-color: var(--bg-body); color: var(--text-main); display: flex; min-height: 100vh; }
        a { text-decoration: none; }

        /* Sidebar Estetik */
        aside {
            width: 260px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.12);
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .sidebar-header img {
            width: 40px; height: 40px; border-radius: 10px;
            object-fit: cover; border: 2px solid rgba(56, 189, 248, 0.4);
        }
        .brand-info { display: flex; flex-direction: column; }
        .brand-title { font-weight: 800; font-size: 17px; letter-spacing: 0.3px; color: #ffffff; }
        .brand-sub { font-size: 11px; color: #94a3b8; font-weight: 600; }

        .sidebar-nav { flex: 1; padding: 20px 16px; display: flex; flex-direction: column; gap: 8px; }
        .nav-label {
            font-size: 10px; font-weight: 800; color: #64748b;
            text-transform: uppercase; letter-spacing: 1px; padding: 0 12px 6px;
        }
        .sidebar-nav a {
            color: #cbd5e1; padding: 12px 16px; border-radius: 12px;
            font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 10px;
            transition: all 0.2s ease;
        }
        .sidebar-nav a.active {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }
        .sidebar-nav a:hover:not(.active) {
            background: rgba(255, 255, 255, 0.07);
            color: #ffffff;
            transform: translateX(4px);
        }

        .sidebar-footer { padding: 20px 16px; border-top: 1px solid rgba(255, 255, 255, 0.08); }
        .btn-logout {
            width: 100%; background: rgba(220, 38, 38, 0.15); color: #fca5a5;
            border: 1px solid rgba(220, 38, 38, 0.35); padding: 11px; border-radius: 12px;
            font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.2s ease;
        }
        .btn-logout:hover { background: #dc2626; color: #ffffff; border-color: #dc2626; }

        /* Main Content */
        main { flex: 1; padding: 32px 40px; overflow-y: auto; }
        
        /* Topbar Header */
        .topbar {
            background: #ffffff; padding: 20px 28px; border-radius: 18px;
            border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;
        }
        .topbar-title h1 { font-size: 22px; font-weight: 800; color: var(--dark); }
        .topbar-title p { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
        
        .user-badge {
            display: flex; align-items: center; gap: 10px;
            background: #f8fafc; border: 1px solid var(--border-color);
            padding: 8px 16px; border-radius: 50px; font-size: 13px; color: #334155;
        }
        .user-dot { width: 8px; height: 8px; background: #10b981; border-radius: 50%; }

        /* Alert Notifikasi */
        .alert-success {
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border: 1px solid #6ee7b7; border-left: 5px solid #059669;
            color: #065f46; padding: 14px 20px; border-radius: 12px;
            margin-bottom: 24px; font-size: 14px; font-weight: 600;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.08);
        }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; margin-bottom: 32px; }
        .stat-card {
            background: #ffffff; padding: 24px 28px; border-radius: 18px;
            border: 1px solid var(--border-color); box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
            display: flex; align-items: center; justify-content: space-between;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative; overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08); }
        .stat-card.blue { border-left: 5px solid var(--primary-light); }
        .stat-card.green { border-left: 5px solid var(--emerald); }
        .stat-card .label { font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card .value { font-size: 34px; font-weight: 800; margin-top: 6px; color: var(--dark); }
        .stat-icon {
            width: 54px; height: 54px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 24px;
        }
        .stat-icon.blue { background: #eff6ff; color: var(--primary-light); }
        .stat-icon.green { background: #ecfdf5; color: var(--emerald); }

        /* Box / Form / Table */
        .box {
            background: #ffffff; padding: 28px; border-radius: 20px;
            border: 1px solid var(--border-color); margin-bottom: 32px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }
        .box-header {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9;
        }
        .box-header::before {
            content: ''; width: 5px; height: 22px; border-radius: 4px;
            background: linear-gradient(180deg, #2563eb, #38bdf8); display: inline-block;
        }
        .box-header.green::before { background: linear-gradient(180deg, #059669, #34d399); }
        .box-header h2 { font-size: 18px; font-weight: 800; color: var(--dark); }

        .form-grid { display: grid; grid-template-columns: 1fr 1.6fr auto; gap: 14px; }
        .form-grid-guru { display: grid; grid-template-columns: 1fr 1.4fr 1.4fr auto; gap: 14px; }
        
        input[type="text"], select {
            padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 10px;
            font-size: 14px; width: 100%; background: #f8fafc; color: var(--text-main);
            transition: all 0.2s ease;
        }
        input[type="text"]:focus, select:focus {
            outline: none; background: #ffffff; border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .btn-submit {
            background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff;
            border: none; padding: 11px 24px; border-radius: 10px;
            font-weight: 700; font-size: 14px; cursor: pointer;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25); transition: all 0.2s ease;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35); }
        
        .btn-submit-green {
            background: linear-gradient(135deg, #059669, #047857); color: #fff;
            border: none; padding: 11px 24px; border-radius: 10px;
            font-weight: 700; font-size: 14px; cursor: pointer;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25); transition: all 0.2s ease;
        }
        .btn-submit-green:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35); }

        /* Table Estetik */
        .table-wrapper { overflow-x: auto; border-radius: 12px; border: 1px solid var(--border-color); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 14px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        th {
            background: #f8fafc; color: #475569; font-weight: 700;
            font-size: 12px; text-transform: uppercase; letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-color);
        }
        tbody tr { transition: background-color 0.15s ease; }
        tbody tr:hover { background-color: #f8fafc; }
        tbody tr:last-child td { border-bottom: none; }

        .badge-no {
            display: inline-flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; background: #eff6ff; color: var(--primary-light);
            border-radius: 8px; font-weight: 700; font-size: 13px;
        }

        .btn-save-sm {
            background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe;
            padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: all 0.2s ease;
        }
        .btn-save-sm:hover { background: #2563eb; color: #ffffff; border-color: #2563eb; }
        
        .btn-delete {
            background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;
            padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: all 0.2s ease;
        }
        .btn-delete:hover { background: #dc2626; color: #ffffff; border-color: #dc2626; }

        @media (max-width: 900px) {
            body { flex-direction: column; }
            aside { width: 100%; height: auto; position: static; }
            main { padding: 20px; }
            .form-grid, .form-grid-guru { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <aside>
        <div class="sidebar-header">
            <img src="<?php echo e(asset('images/logo-pplg.jpg')); ?>" alt="Logo PPLG">
            <div class="brand-info">
                <span class="brand-title">Admin PPLG</span>
                <span class="brand-sub">SMKN 4 Tasikmalaya</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            <a href="<?php echo e(route('dashboard')); ?>" class="active">📊 Dashboard Jurusan</a>
            <a href="<?php echo e(route('home')); ?>" target="_blank">🌐 Lihat Web Pengunjung ↗</a>
        </nav>
        <div class="sidebar-footer">
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-logout">🚪 Keluar (Logout)</button>
            </form>
        </div>
    </aside>

    <main>
        <div class="topbar">
            <div class="topbar-title">
                <h1>Dashboard Manajemen Jurusan</h1>
                <p>Kelola data kurikulum mata pelajaran dan direktori guru produktif PPLG</p>
            </div>
            <div class="user-badge">
                <span class="user-dot"></span>
                <span>Halo, <strong><?php echo e(Auth::user()->name ?? 'Administrator'); ?></strong></span>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert-success">
                ✅ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card blue">
                <div>
                    <div class="label">Total Mata Pelajaran</div>
                    <div class="value"><?php echo e($mapels->count()); ?></div>
                </div>
                <div class="stat-icon blue">📚</div>
            </div>
            <div class="stat-card green">
                <div>
                    <div class="label">Total Guru Produktif</div>
                    <div class="value"><?php echo e($gurus->count()); ?></div>
                </div>
                <div class="stat-icon green">👩‍🏫</div>
            </div>
        </div>

        <div class="box">
            <div class="box-header">
                <h2>Tambah Mata Pelajaran Baru</h2>
            </div>
            <form action="<?php echo e(route('mapel.store')); ?>" method="POST" class="form-grid">
                <?php echo csrf_field(); ?>
                <input type="text" name="nama_mapel" placeholder="Nama Mata Pelajaran" required>
                <input type="text" name="deskripsi" placeholder="Deskripsi Singkat Pembelajaran">
                <button type="submit" class="btn-submit">+ Simpan Mapel</button>
            </form>
        </div>

        <div class="box">
            <div class="box-header">
                <h2>Daftar Mata Pelajaran (Edit Deskripsi)</h2>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px; text-align: center;">No</th>
                            <th style="width: 250px;">Nama Mata Pelajaran</th>
                            <th>Deskripsi</th>
                            <th style="width: 175px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $mapel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td style="text-align: center;"><span class="badge-no"><?php echo e($index + 1); ?></span></td>
                                <td>
                                    <form id="update-mapel-<?php echo e($mapel->id); ?>" action="<?php echo e(route('mapel.update', $mapel->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                    </form>
                                    <input type="text" form="update-mapel-<?php echo e($mapel->id); ?>" name="nama_mapel" value="<?php echo e($mapel->nama_mapel ?? $mapel->nama); ?>" required style="font-weight: 600;">
                                </td>
                                <td>
                                    <input type="text" form="update-mapel-<?php echo e($mapel->id); ?>" name="deskripsi" value="<?php echo e($mapel->deskripsi); ?>" placeholder="Ketik deskripsi mata pelajaran di sini...">
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <button type="submit" form="update-mapel-<?php echo e($mapel->id); ?>" class="btn-save-sm">Simpan</button>
                                        <form action="<?php echo e(route('mapel.destroy', $mapel->id)); ?>" method="POST" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: #94a3b8; padding: 28px;">Belum ada data mata pelajaran.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="box">
            <div class="box-header green">
                <h2>Tambah Guru Produktif Baru</h2>
            </div>
            <form action="<?php echo e(route('guru.store')); ?>" method="POST" class="form-grid-guru">
                <?php echo csrf_field(); ?>
                <input type="text" name="nip" placeholder="NIP (atau isi -)" required>
                <input type="text" name="nama_guru" placeholder="Nama Lengkap Guru" required>
                <select name="mata_pelajaran_id" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    <?php $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mapel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($mapel->id); ?>"><?php echo e($mapel->nama_mapel ?? $mapel->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="btn-submit-green">+ Simpan Guru</button>
            </form>
        </div>

        <div class="box">
            <div class="box-header green">
                <h2>Daftar Guru Produktif (Edit Data)</h2>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px; text-align: center;">No</th>
                            <th style="width: 195px;">NIP</th>
                            <th style="width: 245px;">Nama Guru</th>
                            <th>Mata Pelajaran</th>
                            <th style="width: 175px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td style="text-align: center;"><span class="badge-no" style="background: #ecfdf5; color: #059669;"><?php echo e($index + 1); ?></span></td>
                                <td>
                                    <form id="update-guru-<?php echo e($guru->id); ?>" action="<?php echo e(route('guru.update', $guru->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                    </form>
                                    <input type="text" form="update-guru-<?php echo e($guru->id); ?>" name="nip" value="<?php echo e($guru->nip ?? '-'); ?>" placeholder="NIP" required>
                                </td>
                                <td>
                                    <input type="text" form="update-guru-<?php echo e($guru->id); ?>" name="nama_guru" value="<?php echo e($guru->nama_guru ?? $guru->nama ?? ''); ?>" placeholder="Isi nama guru..." required style="font-weight: 600;">
                                </td>
                                <td>
                                    <select form="update-guru-<?php echo e($guru->id); ?>" name="mata_pelajaran_id">
                                        <?php $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mapel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($mapel->id); ?>" <?php echo e($guru->mata_pelajaran_id == $mapel->id ? 'selected' : ''); ?>>
                                                <?php echo e($mapel->nama_mapel ?? $mapel->nama); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <button type="submit" form="update-guru-<?php echo e($guru->id); ?>" class="btn-save-sm">Simpan</button>
                                        <form action="<?php echo e(route('guru.destroy', $guru->id)); ?>" method="POST" onsubmit="return confirm('Hapus data guru ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 28px;">Belum ada data guru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-Rizka-laravel13\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>