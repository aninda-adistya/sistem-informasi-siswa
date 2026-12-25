
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #14294d;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
            color: white;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            padding: 10px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #294b7c;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px 35px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-mortarboard-fill me-2"></i>
            SISWA APP
        </div>

        <small class="text-white-50 ms-3">MENU UTAMA</small>

        <a href="#" class="active mt-3">
            <i class="bi bi-grid-fill me-2"></i> Dashboard
        </a>

        <a href="#">
            <i class="bi bi-people-fill me-2"></i> Data Siswa
        </a>

        <a href="#">
            <i class="bi bi-building me-2"></i> Data Kelas
        </a>

        <hr class="border-secondary my-4">

        <small class="text-white-50 ms-3">AKUN</small>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="btn text-start text-white w-100 mt-3"
                style="background:#294b7c; padding:12px 15px;">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <div>
                <h5 class="fw-bold mb-1">Dashboard</h5>
                <small class="text-muted">Sistem Informasi Pendataan Siswa</small>
            </div>

            <div class="text-end">
                <span class="fw-semibold">
                    <i class="bi bi-person-circle me-1"></i> Admin
                </span>
            </div>
        </div>

        <div class="mb-4">
            <h4 class="fw-bold">Selamat Datang, Admin!</h4>
            <p class="text-muted">
                Berikut ringkasan informasi data sekolah.
            </p>
        </div>

        <div class="row g-4 mb-4">

            <div class="col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Siswa</p>
                            <h2 class="fw-bold mb-0">0</h2>
                        </div>

                        <div class="stat-icon text-primary"
                            style="background:#e7efff;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Kelas</p>
                            <h2 class="fw-bold mb-0">0</h2>
                        </div>

                        <div class="stat-icon text-success"
                            style="background:#e4f7ed;">
                            <i class="bi bi-building"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="content-card">
            <h5 class="fw-bold mb-2">Informasi Sistem</h5>

            <p class="text-muted mb-0">
                Selamat menggunakan Sistem Informasi Pendataan Siswa.
                Melalui aplikasi ini, admin dapat mengelola data siswa
                dan data kelas secara terstruktur.
            </p>
        </div>

    </main>

</body>
</html>
