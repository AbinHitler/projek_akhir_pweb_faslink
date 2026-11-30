<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · FASLINK</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/faslink.css') }}" rel="stylesheet">
</head>
<body>
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="card-soft p-4 p-md-5" style="max-width:440px;width:100%">
        <div class="text-center mb-4">
            <div class="mx-auto mb-3 d-grid" style="width:56px;height:56px;border-radius:16px;background:var(--navy);color:#fff;place-items:center;font-size:30px"><i class="bi bi-buildings"></i></div>
            <h2 class="fw-bold" style="color:var(--navy-dark)">FASLINK</h2>
            <p class="muted mb-0">Masuk untuk menggunakan layanan fasilitas kampus.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label class="form-label" for="identifier">NIM atau Email</label>
            <input class="form-control mb-3" id="identifier" name="identifier" value="{{ old('identifier') }}" required autofocus placeholder="Masukkan NIM atau email" autocomplete="username">

            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control mb-4" id="password" name="password" required placeholder="Masukkan password" autocomplete="current-password">

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar</a></p>
    </div>
</div>
</body>
</html>
