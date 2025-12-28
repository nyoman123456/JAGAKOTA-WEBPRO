@extends('layouts.app')

@section('title', 'Daftar Baru - Aplikasi')

@section('content')
    <style>
        /* Menggunakan style yang sama agar konsisten */
        body {
            background-color: #FEF9F0;
            background-image: url("{{ asset('image/reportcarrousel-background.svg') }}");
            background-position: bottom;
            background-repeat: no-repeat;
            background-size: contain;
            /* Gunakan min-height agar bisa discroll jika form panjang */
            min-height: 100vh;
        }

        .register-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 40px;
            max-width: 500px;
            /* Sedikit lebih lebar dari login */
            width: 100%;
            margin-bottom: 50px;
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
            outline: none;
        }

        .form-label {
            font-weight: 700;
            /* Lebih tebal sesuai gambar */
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
            /* Border hijau tebal */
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
    </style>

    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100 py-5">

        <div class="card register-card">
            <h2 class="fw-bold mb-4">Daftar Baru</h2>

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">Pos-el</label>
                    <input type="email" name="email" id="email"
                        class="form-control form-control-custom @error('email') is-invalid @enderror"
                        placeholder="Pengguna@gmail.com" value="{{ old('email') }}">
                    @error('email')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <input type="password" name="password" id="password"
                        class="form-control form-control-custom @error('password') is-invalid @enderror"
                        placeholder="KataSandi">
                    @error('password')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input type="text" name="name" id="name"
                        class="form-control form-control-custom @error('name') is-invalid @enderror"
                        placeholder="Nama Pengguna" value="{{ old('name') }}">
                    @error('name')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="birth_date">Tanggal Lahir</label>
                    <input type="date" name="birth_date" id="birth_date"
                        class="form-control form-control-custom @error('birth_date') is-invalid @enderror"
                        value="{{ old('birth_date') }}">
                    @error('birth_date')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="city">Kota/Kabupaten</label>
                    <input type="text" name="city" id="city"
                        class="form-control form-control-custom @error('city') is-invalid @enderror"
                        placeholder="Kota Bogor" value="{{ old('city') }}">
                    @error('city')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="form-label" for="address">Alamat</label>
                    <input type="text" name="address" id="address"
                        class="form-control form-control-custom @error('address') is-invalid @enderror"
                        placeholder="Jalan Pengguna nomor 1" value="{{ old('address') }}">
                    @error('address')
                        <div class="text-danger mt-1 small fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-sage">Daftarkan</button>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ url('/login') }}" class="btn btn-outline-sage">Halaman Masuk</a>
                </div>

            </form>
        </div>
    </div>
@endsection