@extends('layouts.app')

@section('title', 'Admin Progress - JagaKota')

@section('content')
    <style>
        /* --- Styles Khusus Admin Page (Konsisten) --- */
        body {
            background-color: #FEF9F0;
            overflow-x: hidden;
        }

        .admin-wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* --- Sidebar --- */
        .admin-sidebar {
            width: 250px;
            background-color: white;
            border-right: 1px solid #eee;
            display: flex;
            flex-direction: column;
            padding: 20px;
            flex-shrink: 0;
            z-index: 10;
        }

        .sidebar-logo {
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.2rem;
            color: #B88A4D;
        }

        .sidebar-menu {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .menu-link {
            text-decoration: none;
            color: #333;
            font-weight: 700;
            padding: 10px 15px;
            border-radius: 20px;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .menu-link:hover {
            background-color: #f0f0f0;
        }

        .menu-link.active {
            background-color: #757575;
            color: white;
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .user-profile-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #333;
            font-weight: 700;
        }

        /* --- Content Area --- */
        .admin-content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }

        /* --- DETAIL PROGRESS CARD (Tengah) --- */
        .progress-detail-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
            overflow-y: auto;
        }

        .report-header-row {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .report-main-img {
            width: 55%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            background-color: #ddd;
        }

        .report-info-col {
            flex: 1;
        }

        .info-label {
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .stats-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            color: #555;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .location-box {
            background-color: #F2E8D5;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        /* Form Elements */
        .form-label-custom {
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 8px;
            display: block;
        }

        .textarea-custom {
            background-color: #F2E8D5;
            border: none;
            border-radius: 8px;
            width: 100%;
            padding: 15px;
            min-height: 150px;
            resize: none;
            margin-bottom: 20px;
        }

        .textarea-custom:focus {
            outline: 2px solid #6A8E72;
        }

        .file-input-custom {
            background-color: #F2E8D5;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
            margin-bottom: 25px;
        }

        .footer-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .btn-finish {
            background-color: #6A8E72;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 8px;
            font-weight: 700;
        }

        .btn-finish:hover {
            background-color: #587960;
        }

        /* --- RIGHT LIST (Dengan Indikator Warna) --- */
        .queue-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding-right: 5px;
        }

        .queue-item {
            background: white;
            border-radius: 12px;
            padding: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            display: flex;
            gap: 10px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        /* Indikator Warna di Kanan */
        .status-indicator {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 15px;
        }

        .status-green {
            background-color: #A3D9A5;
        }

        /* Hijau Muda */
        .status-yellow {
            background-color: #FFF59D;
        }

        /* Kuning Muda */

        .queue-img {
            width: 80px;
            height: 60px;
            border-radius: 6px;
            object-fit: cover;
            background-color: #ddd;
        }

        .queue-content {
            flex-grow: 1;
            padding-right: 20px;
            /* Space agar tidak ketutup indikator */
        }

        .queue-stats {
            font-weight: 700;
            font-size: 0.85rem;
            margin-bottom: 2px;
        }

        .queue-loc {
            font-size: 0.8rem;
            color: #555;
        }

        /* Custom Scrollbar */
        .admin-content::-webkit-scrollbar {
            width: 8px;
        }

        .admin-content::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
        }
    </style>

    <div class="admin-wrapper">

        <div class="admin-sidebar">
            <div class="sidebar-logo">
                <img src="{{ asset('image/JagaKotaa.png') }}" alt="Logo">
            </div>

            <nav class="sidebar-menu">
                <a href="{{ url('/admin/dashboard') }}" class="menu-link">Beranda</a>
                <a href="{{ url('/admin/laporan') }}" class="menu-link">Laporan</a>
                <a href="#" class="menu-link active">Progress</a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ url('/profile') }}" class="user-profile-link">
                    <i class="bi bi-person-circle fs-4"></i>
                    Pengguna
                </a>
            </div>
        </div>

        <div class="admin-content">
            <div class="row h-100">

                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="progress-detail-card">

                        @if($selectedReport)
                            <div class="report-header-row">
                                <img src="{{ asset($selectedReport->image_path ?? 'image/no-image.jpg') }}"
                                    class="report-main-img" onerror="this.src='https://placehold.co/600x400?text=No+Image'">

                                <div class="report-info-col">
                                    <h6 class="fw-bold mb-3">Deskripsi Laporan:</h6>
                                    <p class="small">{{ $selectedReport->description }}</p>

                                    <div class="user-info">
                                        <i class="bi bi-person-circle"></i> {{ $selectedReport->user->name ?? 'Pengguna' }}
                                    </div>

                                    <div class="stats-row">
                                        <span><i class="bi bi-heart"></i> 0</span>
                                        <span><i class="bi bi-paperclip"></i> 0</span>
                                    </div>

                                    <div class="mb-2 fw-bold small">Lokasi:</div>
                                    <div class="location-box">
                                        {{ $selectedReport->location }}
                                    </div>

                                    <div class="mb-3">
                                        <div class="mb-2 fw-bold small">Lokasi di Peta (Klik untuk update posisi):</div>
                                        @include('partials.map', [
                                            'lat' => $selectedReport->latitude ?? '-6.200000',
                                            'lng' => $selectedReport->longitude ?? '106.816666',
                                            'zoom' => 13,
                                            'readonly' => false
                                        ])
                                    </div>

                                    <div class="text-end fw-bold small text-muted mt-2">
                                        {{ $selectedReport->created_at->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('admin.updateStatus', $selectedReport->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="latitude" value="{{ $selectedReport->latitude }}">
                                <input type="hidden" name="longitude" value="{{ $selectedReport->longitude }}">

                                <label class="form-label-custom">Aksi:</label>
                                <select name="status" class="form-select mb-3 fw-bold text-secondary"
                                    style="background-color: #F2E8D5; border:none;">
                                    <option value="verified">Update Progress (Tetap Diproses)</option>
                                    <option value="resolved">Selesai (Laporan Tuntas)</option>
                                </select>

                                <label class="form-label-custom">Catatan Progress :</label>
                                <textarea class="textarea-custom" name="notes"
                                    placeholder="Tulis catatan pengerjaan disini..."></textarea>

                                <label class="form-label-custom">Upload gambar:</label>
                                <input type="file" name="image" class="form-control file-input-custom">

                                <div class="footer-action">
                                    <span class="small fw-bold text-muted">Status saat ini: Terverifikasi</span>
                                    <button type="submit" class="btn btn-finish">Kirim Update</button>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-5">
                                <h5 class="text-muted">Pilih laporan yang sedang diproses</h5>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="queue-list">

                        @forelse($reports as $report)
                            <a href="{{ route('admin.progress', ['id' => $report->id]) }}" class="text-decoration-none">
                                <div class="queue-item"
                                    style="{{ isset($selectedReport) && $selectedReport->id == $report->id ? 'border-color: #6A8E72; background-color: #f9fdfa;' : '' }}">
                                    <img src="{{ asset($report->image_path ?? 'image/no-image.jpg') }}" class="queue-img"
                                        onerror="this.src='https://placehold.co/100x70?text=No+Image'">
                                    <div class="queue-content text-dark">
                                        <div class="queue-stats">{{ Str::limit($report->title, 20) }}</div>
                                        <div class="queue-loc">{{ $report->location }}</div>
                                    </div>
                                    <div class="status-indicator status-yellow"></div>
                                </div>
                            </a>
                        @empty
                            <p class="text-center text-muted mt-3">Tidak ada laporan yang sedang diproses.</p>
                        @endforelse

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection