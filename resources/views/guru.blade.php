@extends('layout')

@section('content')
<style>
    .guru-full-desktop { position: relative; left: 50%; right: 50%; margin-left: -50vw; margin-right: -50vw; width: 100vw; min-height: calc(100vh - 66px); background: #f8fafc; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; overflow-x: hidden; padding-bottom: 64px; }
    .guru-banner-full { position: relative; width: 100%; background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #3730a3 100%); padding: 48px 6% 84px; color: #ffffff; overflow: hidden; }
    .guru-pattern { position: absolute; inset: 0; background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1.5px, transparent 1.5px); background-size: 24px 24px; opacity: 0.55; pointer-events: none; }
    .guru-glow-1 { position: absolute; top: -80px; right: 5%; width: 320px; height: 320px; background: #38bdf8; border-radius: 50%; filter: blur(80px); opacity: 0.35; pointer-events: none; }
    .guru-glow-2 { position: absolute; bottom: -100px; left: 8%; width: 280px; height: 280px; background: #818cf8; border-radius: 50%; filter: blur(80px); opacity: 0.35; pointer-events: none; }
    .guru-banner-inner { position: relative; z-index: 2; display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap; }
    .guru-banner-text span { display: inline-block; background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255, 255, 255, 0.3); color: #e0f2fe; font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 999px; margin-bottom: 12px; }
    .guru-banner-text h1 { font-size: 32px; font-weight: 800; margin: 0 0 8px; }
    .guru-banner-text p { font-size: 15px; color: rgba(224, 242, 254, 0.92); margin: 0; }
    .guru-count-box { background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); border: 1.5px solid rgba(255, 255, 255, 0.32); border-radius: 18px; padding: 16px 28px; text-align: center; }
    .guru-count-box strong { display: block; font-size: 28px; font-weight: 800; color: #ffffff; }
    .guru-count-box small { font-size: 12.5px; color: #dbeafe; font-weight: 600; }

    .guru-content-area { position: relative; z-index: 3; padding: 0 6%; margin-top: -46px; }
    .alert-success-modern { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 14px 20px; border-radius: 14px; margin-bottom: 18px; font-size: 14px; font-weight: 600; }
    .table-card-modern { background: #ffffff; border-radius: 22px; border: 1px solid #e2e8f0; box-shadow: 0 14px 32px -10px rgba(15, 23, 42, 0.08); overflow: hidden; }
    .table-toolbar { padding: 24px 30px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; background: #fcfdff; }
    .search-form-modern { display: flex; align-items: center; gap: 12px; flex: 1; }
    .search-input-wrap { position: relative; flex: 1; }
    .search-input-wrap svg { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none; }
    .search-input-wrap input { width: 100%; padding: 12px 16px 12px 42px; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 14px; color: #1e293b; outline: none; box-sizing: border-box; }
    .btn-search-modern { padding: 12px 24px; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: #ffffff; border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; }
    .btn-reset-modern { padding: 12px 16px; background: #f1f5f9; color: #475569; text-decoration: none; border-radius: 12px; font-size: 13.5px; font-weight: 600; }
    .btn-add-guru { padding: 12px 22px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 6px 14px rgba(16, 185, 129, 0.25); flex-shrink: 0; }

    .table-responsive-modern { width: 100%; overflow-x: auto; }
    .guru-table { width: 100%; border-collapse: collapse; text-align: left; }
    .guru-table thead th { background: #f8fafc; color: #475569; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; padding: 16px 30px; border-bottom: 1px solid #e2e8f0; }
    .guru-table tbody tr { border-bottom: 1px solid #f1f5f9; }
    .guru-table tbody tr:hover { background: #f8faff; }
    .guru-table td { padding: 18px 30px; font-size: 14.5px; color: #334155; vertical-align: middle; }
    .col-no { font-weight: 700; color: #94a3b8; width: 70px; }
    .nip-text { font-family: 'Consolas', monospace; font-size: 13.5px; color: #475569; background: #f8fafc; padding: 5px 12px; border-radius: 8px; border: 1px solid #e2e8f0; display: inline-block; }
    .teacher-profile { display: flex; align-items: center; gap: 14px; }
    .teacher-avatar { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%); color: #1d4ed8; font-weight: 800; font-size: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .teacher-name { font-weight: 700; color: #0f172a; font-size: 15px; }
    .badge-mapel { display: inline-flex; padding: 6px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; }
    .badge-status { display: inline-flex; align-items: center; gap: 7px; padding: 6px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 700; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; background: #10b981; }
    .empty-state { text-align: center; padding: 48px 20px; color: #64748b; }

    .modal-backdrop-custom { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 20px; }
    .modal-backdrop-custom.show { display: flex; }
    .modal-box-custom { background: #ffffff; width: 100%; max-width: 480px; border-radius: 22px; border: 1px solid #e2e8f0; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; }
    .modal-header-custom { background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%); color: #ffffff; padding: 20px 26px; display: flex; justify-content: space-between; align-items: center; }
    .modal-header-custom h3 { margin: 0; font-size: 18px; font-weight: 800; }
    .btn-close-modal { background: rgba(255,255,255,0.18); border: none; color: #ffffff; width: 32px; height: 32px; border-radius: 50%; font-size: 18px; cursor: pointer; }
    .modal-body-custom { padding: 24px 26px; }
    .form-group-modal { margin-bottom: 16px; }
    .form-group-modal label { display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .form-group-modal input, .form-group-modal select { width: 100%; padding: 11px 14px; border: 1.5px solid #cbd5e1; border-radius: 11px; font-size: 14px; color: #0f172a; outline: none; box-sizing: border-box; }
    .modal-footer-custom { padding: 16px 26px 24px; display: flex; justify-content: flex-end; gap: 10px; }
    .btn-cancel-modal { padding: 10px 18px; background: #f1f5f9; color: #475569; border: none; border-radius: 11px; font-size: 13.5px; font-weight: 700; cursor: pointer; }
    .btn-save-modal { padding: 10px 22px; background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); color: #ffffff; border: none; border-radius: 11px; font-size: 13.5px; font-weight: 700; cursor: pointer; }
</style>

@php
    $listGuru = $gurus ?? ($guru ?? collect());
@endphp

<div class="guru-full-desktop">
    <div class="guru-banner-full">
        <div class="guru-pattern"></div>
        <div class="guru-glow-1"></div>
        <div class="guru-glow-2"></div>
        <div class="guru-banner-inner">
            <div class="guru-banner-text">
                <span>Direktori Pendidik • PPLG</span>
                <h1>Data Guru PPLG</h1>
                <p>Daftar identitas tenaga pengajar produktif beserta mata pelajaran yang diampu.</p>
            </div>
            <div class="guru-count-box">
                <strong>{{ $listGuru->count() }} Guru</strong>
                <small>Total Pengajar Aktif</small>
            </div>
        </div>
    </div>

    <div class="guru-content-area">
        @if(session('success'))
            <div class="alert-success-modern">&#10004; {{ session('success') }}</div>
        @endif

        <div class="table-card-modern">
            <div class="table-toolbar">
                <form action="{{ url()->current() }}" method="GET" class="search-form-modern">
                    <div class="search-input-wrap">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><path stroke-linecap="round" d="M21 21l-4.35-4.35"></path></svg>
                        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama guru atau NIP...">
                    </div>
                    <button type="submit" class="btn-search-modern">Cari</button>
                    @if(request('cari'))
                        <a href="{{ url()->current() }}" class="btn-reset-modern">Reset</a>
                    @endif
                </form>

                {{-- TOMBOL TAMBAH GURU HANYA MUNCUL JIKA ADMIN SUDAH LOGIN --}}
                @auth
                    <button type="button" class="btn-add-guru" onclick="document.getElementById('modalTambahGuru').classList.add('show')">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Guru</span>
                    </button>
                @endauth
            </div>

            <div class="table-responsive-modern">
                <table class="guru-table">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($listGuru as $index => $item)
                            @php
                                $nama = $item->nama_guru ?? ($item->nama ?? '-');
                                $inisial = strtoupper(substr($nama, 0, 1));
                                $mapel = $item->mataPelajaran->nama_mapel ?? ($item->mata_pelajaran ?? '-');
                                $status = $item->status ?? 'Aktif';
                            @endphp
                            <tr>
                                <td class="col-no">{{ $index + 1 }}</td>
                                <td><span class="nip-text">{{ $item->nip ?? '-' }}</span></td>
                                <td>
                                    <div class="teacher-profile">
                                        <div class="teacher-avatar">{{ $inisial }}</div>
                                        <span class="teacher-name">{{ $nama }}</span>
                                    </div>
                                </td>
                                <td><span class="badge-mapel">{{ $mapel }}</span></td>
                                <td><span class="badge-status"><span class="status-dot"></span>{{ $status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">Data guru tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@auth
<div id="modalTambahGuru" class="modal-backdrop-custom">
    <div class="modal-box-custom">
        <div class="modal-header-custom">
            <h3>Tambah Data Guru Baru</h3>
            <button type="button" class="btn-close-modal" onclick="document.getElementById('modalTambahGuru').classList.remove('show')">&times;</button>
        </div>
        <form action="{{ route('guru.store') }}" method="POST">
            @csrf
            <div class="modal-body-custom">
                <div class="form-group-modal">
                    <label>NIP</label>
                    <input type="text" name="nip" placeholder="Contoh: 199001012022031001" required>
                </div>
                <div class="form-group-modal">
                    <label>Nama Lengkap &amp; Gelar</label>
                    <input type="text" name="nama_guru" placeholder="Contoh: Rina Marlina, S.Kom." required>
                </div>
                <div class="form-group-modal">
                    <label>Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" placeholder="Contoh: Pemrograman Web" required>
                </div>
                <div class="form-group-modal">
                    <label>Status</label>
                    <select name="status">
                        <option value="Aktif">Aktif</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer-custom">
                <button type="button" class="btn-cancel-modal" onclick="document.getElementById('modalTambahGuru').classList.remove('show')">Batal</button>
                <button type="submit" class="btn-save-modal">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endauth
@endsection
