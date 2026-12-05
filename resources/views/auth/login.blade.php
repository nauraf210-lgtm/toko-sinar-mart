<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Toko Sinar Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-teal: #0F766E;
            --brand-emerald: #059669;
            --brand-teal-deep: #115E59;
            --brand-teal-soft: #F0FDFA;
            --text-dark: #0F172A;
            --text-muted: #64748B;
            --line-light: #E2E8F0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: #ffffff;
            color: var(--text-dark);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            flex-wrap: wrap;
        }

        /* Panel Kiri */
        .brand-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(155deg, var(--brand-teal-deep) 0%, var(--brand-teal) 52%, var(--brand-emerald) 100%);
            color: #ffffff;
            padding: 3rem 3.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 540px;
            height: 540px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.14);
            top: -140px;
            right: -180px;
            pointer-events: none;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.12);
            top: -80px;
            right: -120px;
            pointer-events: none;
        }

        .brand-mark {
            position: relative;
            z-index: 1;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            max-width: 440px;
            margin: 2rem 0;
        }

        .hero-title {
            font-size: clamp(2rem, 3.4vw, 3rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.02em;
            margin-bottom: 1.15rem;
        }

        .hero-desc {
            font-size: 1rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 0;
        }

        .brand-footer {
            position: relative;
            z-index: 1;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.72);
        }

        /* Panel Kanan */
        .form-panel {
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
        }

        .form-box {
            width: 100%;
            max-width: 390px;
        }

        .top-brand-name {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.01em;
            margin-bottom: 2.25rem;
        }

        .welcome-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.02em;
            margin-bottom: 0.35rem;
        }

        .welcome-sub {
            font-size: 0.88rem;
            color: var(--text-muted);
            margin-bottom: 1.75rem;
        }

        .form-label-clean {
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.35rem;
        }

        .input-clean {
            background-color: #f8fafc;
            border: 1px solid var(--line-light);
            border-radius: 6px;
            padding: 0.68rem 0.85rem;
            font-size: 0.92rem;
            color: var(--text-dark);
            transition: all 0.15s ease;
        }

        .input-clean:focus {
            background-color: #ffffff;
            border-color: var(--brand-emerald);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14);
        }

        .btn-masuk {
            background-color: var(--brand-teal);
            border: none;
            border-radius: 6px;
            padding: 0.72rem 1rem;
            font-size: 0.92rem;
            font-weight: 600;
            color: #ffffff;
            transition: background-color 0.15s ease;
        }

        .btn-masuk:hover,
        .btn-masuk:focus {
            background-color: var(--brand-emerald);
            color: #ffffff;
        }

        .helper-note {
            margin-top: 1.25rem;
            font-size: 0.8rem;
            color: var(--text-muted);
            text-align: center;
        }

        @media (max-width: 991.98px) {
            .brand-panel {
                padding: 2rem 1.75rem;
            }
            .hero-copy {
                margin: 1.5rem 0;
            }
            .top-brand-name {
                margin-bottom: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="col-12 col-lg-6 brand-panel">
            <div class="brand-mark">
                <i class="bi bi-asterisk"></i>
            </div>

            <div class="hero-copy">
                <h1 class="hero-title">Halo,<br>Sinar Mart!</h1>
                <p class="hero-desc">
                    Kelola stok barang, shift kasir, penerimaan pemasok, dan laporan operasional toko secara rapi, cepat, dan terpantau.
                </p>
            </div>

            <div class="brand-footer">
                &copy; {{ date('Y') }} Toko Sinar Mart. Seluruh hak cipta dilindungi.
            </div>
        </div>

        <div class="col-12 col-lg-6 form-panel">
            <div class="form-box">
                <div class="top-brand-name">SinarMart</div>

                <h2 class="welcome-title">Selamat Datang!</h2>
                <p class="welcome-sub">Masuk menggunakan akun resmi pengguna Toko Sinar Mart.</p>

                @if (session('error'))
                    <div class="alert alert-danger py-2 px-3 small" role="alert">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success py-2 px-3 small" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label-clean">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               class="form-control input-clean" placeholder="Masukkan username" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label-clean">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control input-clean" placeholder="Masukkan password" required>
                    </div>

                    <button type="submit" class="btn btn-masuk w-100">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="helper-note">
                    Akses disesuaikan otomatis berdasarkan peran pengguna.
                </div>
            </div>
        </div>
    </div>
</body>
</html>