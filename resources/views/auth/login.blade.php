
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Inventaris</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: #eff6ff;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
        }

        .card {
            width: 100%;
            max-width: 340px;
            padding: 25px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.08);
        }

        .logo {
            display: block;
            width: 44px;
            height: 40px;
            margin: 0 auto 12px;
            object-fit: contain;
        }

        h1 {
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            line-height: 1.4;
        }

        .subtitle {
            margin: 10px 0 8px;
            font-size: 12px;
            font-weight: 400;
            text-align: center;
            color: #64748b;
        }

        label {
            display: block;
            margin: 12px 0 6px;
            font-size: 11px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            height: 33px;
            padding: 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            color: #1e293b;
            background: #fff;
        }

        input:focus {
            outline: 2px solid #2563eb;
            outline-offset: 1px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 400;
            cursor: pointer;
        }

        .remember input {
            width: 13px;
            height: 13px;
            accent-color: #2563eb;
        }

        .btn {
            display: block;
            width: 100%;
            height: 33px;
            margin-top: 10px;
            border: 1px solid #2563eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-outline {
            background: #fff;
            color: #2563eb;
        }

        .btn-outline:hover {
            background: #eff6ff;
        }

        .back {
            display: inline-block;
            margin-top: 14px;
            font-size: 12px;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

        .error {
            margin-top: 4px;
            font-size: 11px;
            color: #dc2626;
        }

        @media (max-width: 380px) {
            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <main class="card">

        <img
            class="logo"
            src="{{ asset('images/logo sklh.jpeg') }}"
            alt="Logo Sekolah"
        >

        <h1>Masuk ke Inventaris</h1>

        <p class="subtitle">
            Gunakan akun yang diberikan sekolah.
        </p>

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="Masukkan username"
                autocomplete="username"
                required
            >

            @error('username')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
                required
            >

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <label class="remember">
                <input type="checkbox" name="remember">
                Ingat saya
            </label>

            <button type="submit" class="btn btn-primary">
                Masuk
            </button>

            <button
                type="button"
                class="btn btn-outline"
                data-demo="sarpras"
            >
                Demo: Staf Sarpras
            </button>

            <button
                type="button"
                class="btn btn-outline"
                data-demo="user"
            >
                Demo: User (Guru/Siswa)
            </button>

        </form>

        <a class="back" href="{{ url('/') }}">
            Kembali ke beranda
        </a>

    </main>

    <script>
        document.querySelectorAll('[data-demo]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('username').value =
                    button.dataset.demo;

                document.getElementById('password').value = 'password';
            });
        });
    </script>

</body>
</html>
