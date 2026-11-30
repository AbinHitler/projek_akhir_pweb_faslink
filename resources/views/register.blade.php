<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar · FASLINK</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/faslink.css') }}" rel="stylesheet">
</head>
<body>
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="card-soft p-4 p-md-5" style="max-width:460px;width:100%">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color:var(--navy-dark)">Daftar FASLINK</h2>
            <p class="muted mb-0">Buat akun mahasiswa terlebih dahulu.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label class="form-label" for="name">Nama lengkap</label>
            <input class="form-control mb-3" id="name" name="name" pattern="[A-Za-zÀ-ÿ .'-]+" title="Nama hanya boleh berisi huruf." value="{{ old('name') }}" required>

            <label class="form-label" for="nim">NIM</label>
            <input class="form-control mb-3" id="nim" name="nim" value="{{ old('nim') }}" required>

            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control mb-3" id="email" name="email" value="{{ old('email') }}" required>

            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control mb-3" id="password" name="password" minlength="8" required>

            <label class="form-label" for="password_confirmation">Konfirmasi password</label>
            <input type="password" class="form-control mb-4" id="password_confirmation" name="password_confirmation" minlength="8" required>

            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>

        <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login</a></p>
    </div>
</div>
</body>
</html>
