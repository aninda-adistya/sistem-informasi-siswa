
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #eef2f7;
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-card {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(15, 35, 70, .12);
        }

        .login-left {
            background: linear-gradient(145deg, #101f42, #234b83);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right {
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 25px;
        }

        .form-control {
            padding: 13px;
            border-radius: 10px;
        }

        .btn-login {
            background: #193967;
            color: white;
            padding: 13px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #102849;
            color: white;
        }

        @media (max-width: 767px) {
            .login-left {
                padding: 35px;
            }

            .login-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card row g-0">

        <div class="col-md-5 login-left">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h2 class="fw-bold mb-3">Sistem Informasi Pendataan Siswa</h2>

            <p class="text-white-50">
                Kelola informasi dan data siswa sekolah dengan lebih mudah,
                cepat, dan terorganisir.
            </p>

            <div class="mt-4">
                <i class="bi bi-shield-check me-2"></i>
                Sistem pengelolaan data sekolah
            </div>
        </div>

        <div class="col-md-7 login-right">
            <h3 class="fw-bold mb-2" style="color:#172b4d">
                Selamat Datang!
            </h3>

            <p class="text-muted mb-4">
                Silakan login untuk melanjutkan ke dashboard.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login Sekarang
                </button>
            </form>

            <p class="text-center text-muted mt-4 mb-0 small">
                © 2026 Sistem Informasi Pendataan Siswa
            </p>
        </div>

    </div>
</div>

</body>
</html>
