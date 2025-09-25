<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Mentor</title>
  <!-- Argon CSS -->
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">

  <div class="main-content">
    <div class="container mt-4">
      <div class="text-center mb-4">
        <h2 class="mb-1">Dashboard Mentor</h2>
        <p>Selamat datang, {{ Auth::user()->name }}</p>
      </div>

      {{-- Navbar --}}
      <nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded shadow mb-4">
        <div class="container-fluid">
          <a class="navbar-brand fw-bold text-white" href="#">
            Mentor Dashboard
          </a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                 <!-- Pengajuan Izin -->
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('izin.izinmentor') }}">
            <i class="bi bi-file-earmark-text"></i> Pengajuan Izin
          </a>
        </li>
              <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('siswa.index') }}">
                  <i class="bi bi-people"></i> Kelola Data Siswa
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('mentor.absens.index') }}">
                  <i class="bi bi-clock-history"></i> Riwayat Absen
                </a>
              </li>
              <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="btn btn-danger btn-sm ms-3">Logout</button>
                </form>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <div class="alert alert-info shadow-sm">
        <i class="bi bi-info-circle"></i> Silakan gunakan menu di atas untuk mengelola data siswa dan melihat riwayat absen.
      </div>

      {{-- Konten bisa ditambahkan di sini --}}
      <div class="card shadow border-0">
        <div class="card-body">
          <p>Selamat datang di Dashboard Mentor, pilih menu di atas untuk mulai.</p>
        </div>
      </div>

    </div>
  </div>

  <!-- Argon JS & Bootstrap -->
  <script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>
</body>
</html>
