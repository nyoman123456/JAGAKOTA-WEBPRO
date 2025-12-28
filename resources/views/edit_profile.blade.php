@extends('layouts.app')

@section('title', 'Ubah Profil - JagaKota')

@section('content')
    <style>
        body {
            background-color: #FEF9F0;
            min-height: 100vh;
        }

        /* Card Container */
        .edit-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            max-width: 500px;
            /* Lebar dibatasi agar rapi di tengah */
            width: 100%;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin: 0 auto;
            /* Tengah secara horizontal */
        }

        /* Header */
        .page-title {
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 0;
        }

        .page-subtitle {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .divider {
            height: 2px;
            background-color: #F0E6D2;
            margin-bottom: 20px;
            width: 100%;
        }

        /* Upload Foto Section */
        .profile-upload-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        .upload-icon-box {
            width: 80px;
            height: 80px;
            border: 2px solid #D6B656;
            /* Warna emas outline */
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #D6B656;
            font-size: 2rem;
            margin-bottom: 10px;
            background-color: white;
        }

        .btn-upload-gold {
            background-color: #D6B656;
            color: white;
            border: none;
            padding: 5px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-upload-gold:hover {
            background-color: #c4a548;
        }

        /* Form Fields */
        .form-label {
            font-weight: 700;
            margin-bottom: 5px;
            color: #000;
        }

        .form-control-custom {
            background-color: #F2E8D5;
            border: none;
            border-radius: 8px;
            padding: 12px 15px;
            color: #555;
        }

        .form-control-custom:focus {
            background-color: #F2E8D5;
            box-shadow: 0 0 0 2px rgba(106, 142, 114, 0.5);
            outline: none;
        }

        /* Action Buttons */
        .btn-sage {
            background-color: #6A8E72;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 700;
            width: 100%;
            margin-bottom: 10px;
        }

        .btn-sage:hover {
            background-color: #587960;
            color: white;
        }

        .btn-outline-dark-custom {
            background-color: white;
            border: 2px solid #6A8E72;
            /* Border hijau sage */
            color: #000;
            padding: 10px;
            border-radius: 8px;
            font-weight: 700;
            width: 100%;
            display: block;
            text-align: center;
            text-decoration: none;
        }

        .btn-outline-dark-custom:hover {
            background-color: #f8fcf9;
            color: #000;
        }
    </style>



    <div class="container pb-5">
        <div class="edit-card">
            <h2 class="page-title">Ubah Profil</h2>
            <p class="page-subtitle">Perbaharui informasi profilmu</p>

            <div class="divider"></div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Ganti Profil</label>
                    <div class="profile-upload-area">
                        <div class="upload-icon-box" id="preview-box">
                            @if(auth()->user()->profile_picture)
                                <img src="{{ asset(auth()->user()->profile_picture) }}" alt="Profile"
                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">
                            @else
                                <i class="bi bi-image"></i>
                                <span
                                    style="position: absolute; font-size: 1rem; margin-left: 20px; margin-top: -20px;">+</span>
                            @endif
                        </div>
                        <button type="button" class="btn btn-upload-gold"
                            onclick="document.getElementById('profile_picture').click()">Unggah</button>
                        <input type="file" id="profile_picture" name="profile_picture" style="display: none;"
                            onchange="previewImage(this)">
                        @error('profile_picture')
                            <small class="text-danger fw-bold">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pengguna</label>
                    <input type="text" name="name" class="form-control form-control-custom"
                        value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name')
                        <small class="text-danger fw-bold">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Pos-el</label>
                    <input type="email" name="email" class="form-control form-control-custom"
                        value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email')
                        <small class="text-danger fw-bold">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kata Sandi (Kosongkan jika tidak ingin diubah)</label>
                    <input type="password" name="password" class="form-control form-control-custom"
                        placeholder="Sandi Baru">
                    @error('password')
                        <small class="text-danger fw-bold">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="form-label">Deskripsi Diri</label>
                    <textarea name="bio" class="form-control form-control-custom"
                        rows="3">{{ old('bio', auth()->user()->bio) }}</textarea>
                    @error('bio')
                        <small class="text-danger fw-bold">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-sage">Simpan Data Baru</button>
                    <a href="{{ url('/profile') }}" class="btn btn-outline-dark-custom">Batalkan Perubahan</a>
                </div>
            </form>

            <script>
                function previewImage(input) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            document.getElementById('preview-box').innerHTML = '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;">';
                        }
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            </script>
        </div>
    </div>
@endsection