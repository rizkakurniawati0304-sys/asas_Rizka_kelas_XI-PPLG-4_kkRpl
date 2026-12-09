<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPLG SMKN 4</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; display: flex; min-height: 100vh; }
        a { text-decoration: none; }

        /* Sidebar */
        aside { width: 250px; background: #0f172a; color: #ffffff; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; border-bottom: 1px solid #1e293b; display: flex; align-items: center; gap: 12px; }
        .sidebar-header img { width: 32px; height: 32px; border-radius: 6px; }
        .sidebar-header span { font-weight: bold; font-size: 18px; }
        .sidebar-nav { flex: 1; padding: 16px; display: flex; flex-direction: column; gap: 8px; }
        .sidebar-nav a { color: #cbd5e1; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; }
        .sidebar-nav a.active { background: #2563eb; color: #ffffff; }
        .sidebar-nav a:hover:not(.active) { background: #1e293b; }
        .sidebar-footer { padding: 16px; border-top: 1px solid #1e293b; }
        .btn-logout { width: 100%; background: #dc2626; color: #fff; border: none; padding: 10px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-logout:hover { background: #b91c1c; }

        /* Main Content */
        main { flex: 1; padding: 32px; overflow-y: auto; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .topbar h1 { font-size: 24px; color: #0f172a; }
        .user-info { font-size: 14px; color: #475569; }

        /* Alert */
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 28px; }
        .stat-card { background: #ffffff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .stat-card .label { font-size: 13px; color: #64748b; }
        .stat-card .value { font-size: 28px; font-weight: bold; margin-top: 4px; color: #2563eb; }

        /* Box / Form / Table */
        .box { background: #ffffff; padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 28px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
        .box h2 { font-size: 18px; margin-bottom: 16px; color: #0f172a; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr auto; gap: 12px; }
        input[type="text"] { padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; width: 100%; }
        .btn-submit { background: #2563eb; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { background: #1d4ed8; }

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f8fafc; color: #475569; font-weight: 600; }
        .btn-delete { background: #fee2e2; color: #dc2626; border: none; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-delete:hover { background: #fecaca; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            aside { width: 100%; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside>
        <div class="sidebar-header">
            <img src="{{ asset('images/logo-pplg.jpg') }}" alt="Logo">
            <span>Admin PPLG</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('home') }}" target="_blank">Lihat Web Pengunjung ↗</a>
        </nav>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main>
        <div class="topbar">
            <h1>Dashboard Manajemen Jurusan</h1>
            <div class="user-info">Halo, <strong>{{ Auth::user()->name ?? 'Admin' }}</strong></div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Kartu Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Mata Pelajaran</div>
                <div class="value">{{ $mapels->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="label">Total Guru Produktif</div>
                <div class="value" style="color: #059669;">{{ $gurus->count() }}</div>
            </div>
        </div>

        <!-- Form Tambah Mata Pelajaran -->
        <div class="box">
            <h2>Tambah Mata Pelajaran Baru</h2>
            <form action="{{ route('mapel.store') }}" method="POST" class="form-grid">
                @csrf
                <input type="text" name="nama_mapel" placeholder="Nama Mata Pelajaran" required>
                <input type="text" name="deskripsi" placeholder="Deskripsi Singkat">
                <button type="submit" class="btn-submit">Simpan Data</button>
            </form>
        </div>

        <!-- Tabel Data Mata Pelajaran -->
        <div class="box">
            <h2>Daftar Mata Pelajaran</h2>
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Deskripsi</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mapels as $index => $mapel)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="font-weight: 600;">{{ $mapel->nama_mapel ?? $mapel->nama }}</td>
                            <td style="color: #64748b;">{{ $mapel->deskripsi }}</td>
                            <td style="text-align: center;">
                                <form action="{{ route('mapel.destroy', $mapel->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #94a3b8; padding: 24px;">Belum ada data mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
