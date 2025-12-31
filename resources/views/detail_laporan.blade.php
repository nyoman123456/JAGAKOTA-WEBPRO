@extends('layouts.app')

@section('title', 'Detail Laporan - JagaKota')

@section('content')
    <style>
        body {
            background-color: #FEF9F0;
            min-height: 100vh;
        }

        .btn-back {
            text-decoration: none;
            color: #333;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .btn-back:hover {
            color: #000;
        }

        .main-image-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .main-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            display: block;
        }

        .interaction-btn {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 700;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
            justify-content: center;
            cursor: pointer;
            transition: 0.2s;
        }

        .interaction-btn:hover {
            background-color: #f8f9fa;
        }

        .comment-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-top: 20px;
        }

        .comment-item {
            margin-bottom: 20px;
        }

        .comment-user {
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
        }

        .comment-bubble {
            background-color: #F2E8D5;
            padding: 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #444;
        }

        .info-card,
        .map-card,
        .progress-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status-verified,
        .status-resolved {
            background-color: #d1e7dd;
            /* Washout Green */
            color: #0f5132;
        }

        .status-pending {
            background-color: #fff3cd;
            /* Washout Yellow */
            color: #664d03;
        }

        .status-rejected {
            background-color: #f8d7da;
            /* Washout Red */
            color: #842029;
        }

        .map-placeholder {
            width: 100%;
            height: 250px;
            background-color: #eee;
            border-radius: 8px;
            object-fit: cover;
        }

        .btn-sage {
            background-color: #6A8E72;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-route {
            background-color: #6A8E72;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .empty-progress {
            text-align: center;
            padding: 30px 10px;
        }
    </style>

    <div class="container py-4">
        <a href="{{ url('/laporan') }}" class="btn-back">
            <i class="bi bi-x-circle"></i> Kembali
        </a>

        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="main-image-card shadow-sm">
                    {{-- Foto Dinamis dari Database --}}
                    @if($report->image_path)
                        <img src="{{ asset($report->image_path) }}" class="main-image" alt="Bukti Laporan">
                    @else
                        <img src="{{ asset('image/jalanrusak.png') }}" class="main-image" alt="Default">
                    @endif
                </div>

                <div class=" d-flex gap-3 mb-4">
                    {{-- Tombol Like Dinamis --}}
                    @php
                        $isLiked = false;
                        if (auth()->check()) {
                            $isLiked = $report->likes->contains('user_id', auth()->id());
                        }
                    @endphp
                    @auth
                        <form action="{{ route('laporan.like', $report->id) }}" method="POST" style="flex: 1;">
                            @csrf
                            <button type="submit" class="interaction-btn shadow-sm w-100 {{ $isLiked ? 'text-danger' : '' }}"
                                style="border: none;">
                                <i class="bi {{ $isLiked ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                {{ $report->likes->count() }} Suka
                            </button>
                        </form>
                    @else
                        <div class="interaction-btn shadow-sm">
                            <i class="bi bi-heart"></i> {{ $report->likes->count() }} Suka
                        </div>
                    @endauth

                    <div class="interaction-btn shadow-sm">
                        <i class="bi bi-chat-dots"></i> {{ $report->comments->count() }} Komentar
                    </div>
                </div>

                {{-- Bagian Komentar Dinamis --}}
                <div class="comment-section shadow-sm">
                    <h5 class="fw-bold mb-4">Komentar</h5>
                    
                    @forelse($report->comments as $comment)
                        <div class="comment-item">
                            <div class="comment-user">
                                <i class="bi bi-person-circle fs-5"></i> {{ $comment->user->name ?? 'Pengguna' }}
                                <small class="text-muted ms-2 fw-normal"
                                    style="font-size: 0.75rem;">{{ $comment->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="comment-bubble">{{ $comment->content }}</div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">Belum ada komentar. Jadilah yang pertama!</p>
                    @endforelse

                    <hr>
                    <div class="d-flex flex-column gap-2 mt-4">
                        <label class="fw-bold small">Tulis Pendapatmu</label>
                        @auth
                            <form action="{{ route('laporan.comment', $report->id) }}" method="POST">
                                @csrf
                                <div class="d-flex gap-2">
                                    <input type="text" name="comment" class="form-control"
                                        placeholder="Tulis komentar disini..." style="background-color: #F9F9F9;" required>
                                    <button type="submit" class="btn btn-sage text-nowrap">Kirim</button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-warning small mb-0">
                                Silakan <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Login</a> untuk
                                menulis komentar.
                            </div>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="info-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold mb-0">{{ $report->title }}</h5>
                        @php
                            $statusClass = 'status-pending';
                            if (in_array($report->status, ['verified', 'resolved']))
                                $statusClass = 'status-verified';
                            if ($report->status == 'rejected')
                                $statusClass = 'status-rejected';
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            <i class="bi bi-clock"></i> {{ ucfirst($report->status) }}
                        </span>
                    </div>
                    <div class="text-muted small mb-3">
                        <i class="bi bi-calendar"></i> {{ $report->created_at->translatedFormat('l, d F Y H:i') }}
                    </div>

                    <h6 class="fw-bold">Deskripsi Laporan</h6>
                    <p class="small text-muted mb-3">{{ $report->description }}</p>

                    <h6 class="fw-bold">Lokasi</h6>
                    <div class="small text-muted">
                        Alamat: {{ $report->location }}<br>
                        Pelapor: <strong>@ {{ $report->user->name ?? 'Anonim' }}</strong>
                    </div>
                </div>

                <div class="map-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt"></i> Lokasi di Peta</h6>
                        <button class="btn-route"><i class="bi bi-cursor-fill"></i> Rute</button>
                    </div>
                        @include('partials.map', [
                        'lat' => $report->latitude ?? '-6.200000',
                        'lng' => $report->longitude ?? '106.816666',
                        'zoom' => 13,
                        'readonly' => true
                    ])
                </div>

                <div class="progress-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history"></i> Progress Laporan</h6>
                        <span class="badge bg-secondary">{{ $report->progressUpdates->count() }} Update</span>
                    </div>

                    @forelse($report->progressUpdates as $update)
                        <div class="border-start border-3 pb-4 ps-3 position-relative" style="border-color: #ddd;">
                            <div class="position-absolute topp-0 start-0 translate-middle rounded-circle bg-white border border-2"
                                style="width: 12px; height: 12px; margin-top: 5px;"></div>

                            <div class="mb-1">
                                <span class="badge 
                                                    @if($update->status == 'verified') text-bg-success
                                                    @elseif($update->status == 'resolved') text-bg-primary
                                                    @elseif($update->status == 'rejected') text-bg-danger
                                                    @else text-bg-secondary @endif
                                                ">{{ ucfirst($update->status) }}</span>
                                <small class="text-muted ms-2">{{ $update->created_at->format('d M Y, H:i') }}</small>
                            </div>

                            <p class="mb-2 small">{{ $update->notes }}</p>

                            @if($update->image_path)
                                <img src="{{ asset($update->image_path) }}" alt="Progress Image"
                                    class="img-fluid rounded shadow-sm mt-2" style="max-height: 150px;">
                            @endif
                        </div>
                    @empty
                        <div class="empty-progress">
                            <div class="mb-2"><i class="bi bi-x-square" style="font-size: 2.5rem; color: #333;"></i></div>
                            <h6 class="fw-bold">Belum ada Progress Baru</h6>
                            <p class="text-muted small">Mohon menunggu dan secara berkala memantau kembali</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div style="height: 50px;"></div>
@endsection