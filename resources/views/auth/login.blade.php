<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Absensi SMKN 2 Mojokerto</title>
    {{-- Menggunakan Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background-color: #f7f7ff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            flex-direction: column;
        }

        .logo-area {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .logo-area img {
            height: 60px;
            margin-right: 15px;
        }

        .logo-text {
            font-weight: bold;
            font-size: 1.5rem;
            text-align: left;
            line-height: 1.2;
            color: #333;
        }

        .login-box {
            background-color: #dcdcdc;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border-radius: 0;
            /* Membuat kotak input terlihat tegas */
        }
    </style>
</head>

<body>

    {{-- Bagian Logo dan Judul Sekolah --}}
    <div class="logo-area">
        {{-- Ganti dengan URL logo SMK NEGERI 2 KOTA MOJOKERTO yang asli --}}
        <img src="{{ asset('image/logo.png') }}" alt="Logo SMK" loading="eager">
        <div class="logo-text">SMK NEGERI 2<br>KOTA MOJOKERTO</div>
    </div>

    {{-- Box Form Login --}}
    <div class="login-box shadow-sm">
        <h3 class="mb-4">Login</h3>

        {{-- Menampilkan Error Validasi dari Controller --}}
        @if ($errors->any())
            <div class="alert alert-danger p-2 small">
                Username atau Password salah.
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            {{-- Field Username --}}
            <div class="mb-3">
                <input type="text" name="username" class="form-control p-3 @error('username') is-invalid @enderror"
                    placeholder="USERNAME" required value="{{ old('username') }}">
                @error('username')
                    <div class="invalid-feedback text-start small">{{ $message }}</div>
                @enderror
            </div>

            {{-- Field Password --}}
            <div class="mb-3">
                <input type="password" name="password" class="form-control p-3 @error('password') is-invalid @enderror"
                    placeholder="PASSWORD" required>
                {{-- Error password biasanya digabungkan dengan error username --}}
            </div>

            {{-- Tombol Login Merah --}}
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-success btn-lg rounded-pill">Login</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
