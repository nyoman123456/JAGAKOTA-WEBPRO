@extends('layouts.app')

@section('title', 'Masuk - Aplikasi')

@section('content')
    <style>
        body {
            background-color: #FEF9F0;
            background-image: url("{{ asset('image/reportcarrousel-background.svg') }}");
            background-position: bottom;
            background-repeat: no-repeat;
            background-size: contain;
            min-height: 100vh;
        }

        .login-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 40px;
            max-width: 450px;
            width: 100%;
        }

        .divider {
            height: 2px;
            background-color: #F0E6D2;
            margin: 20px 0;
            width: 100%;
        }

        .form-control-custom {
            background-color: #F2ECD9;
            border: none;
            border-radius: 8px;
            padding: 12px 15px;
            color: #555;
        }

        .form-control-custom:focus {
            background-color: #F2ECD9;
            box-shadow: 0 0 0 2px rgba(106, 142, 114, 0.5);
        }

        .form-label {
            font-weight: 700;
            color: #000;
            margin-bottom: 8px;
        }

        .btn-sage {
            background-color: #6A8E72;
            color: white;
            border-radius: 8px;
            font-weight: 600;
            padding: 12px;
            border: none;
        }

        .btn-sage:hover {
            background-color: #597a60;
            color: white;
        }

        .btn-outline-sage {
            background-color: transparent;
            border: 2px solid #6A8E72;
            color: #000;
            border-radius: 8px;
            font-weight: 700;
            padding: 10px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-outline-sage:hover {
            background-color: #f8fcf9;
            color: #000;
        }

        .admin-link {
            font-size: 0.8rem;
            color: #000;
            text-decoration: none;
            font-weight: 600;
        }
    </style>

    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">
        <div class="card login-card">
            <h2 class="fw-bold mb-1">Masuk</h2>
            <p class="text-muted mb-0">Selamat datang kembali!</p>

            <div class="divider"></div>

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Pos-el</label>
                    <input type="email" name="email"
                        class="form-control form-control-custom @error('email') is-invalid @enderror" id="email"
                        placeholder="Pengguna@gmail.com" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" name="password"
                        class="form-control form-control-custom @error('password') is-invalid @enderror" id="password"
                        placeholder="KataSandi" required>
                    @error('password')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-sage">Masuk</button>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ url('/register') }}" class="btn btn-outline-sage">Daftar Baru</a>
                </div>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="#" class="admin-link">Mode Admin</a>
        </div>
    </div>
@endsection