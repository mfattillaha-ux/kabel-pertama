<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Kata Sandi - SIMSERVIKOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: linear-gradient(135deg, #003d27, #087a4b, #b9eecb);
            font-family: Arial, sans-serif;
        }
        .recovery-card {
            width: min(100%, 480px);
            padding: 36px;
            border: 1px solid #ffffff70;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 20px 60px #002d1f45;
        }
        .recovery-card h1 {
            color: #075b32;
            font-size: 1.6rem;
            font-weight: 700;
        }
        .btn-green {
            background: #087a4b;
            color: #fff;
        }
        .btn-green:hover {
            background: #065e3a;
            color: #fff;
        }
    </style>
</head>
<body>
    <main class="recovery-card">
        <h1>Atur ulang kata sandi</h1>
        <p class="text-secondary">Gunakan kata sandi baru minimal 8 karakter.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3">
                <label for="email" class="form-label">Alamat email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $email) }}"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Kata sandi baru</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control"
                    autocomplete="new-password"
                    required
                >
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    autocomplete="new-password"
                    required
                >
            </div>
            <button type="submit" class="btn btn-green w-100">Simpan kata sandi baru</button>
        </form>

        <a class="d-inline-block mt-3" href="{{ route('login') }}">Kembali ke Login</a>
    </main>
</body>
</html>
