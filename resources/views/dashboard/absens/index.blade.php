<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Siswa</title>
  <!-- Argon CSS -->
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow border-0">
        <div class="card-body p-4">
          <h3 class="mb-4 text-center">Daftar Siswa</h3>

          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
              {{ session('success') }}
            </div>
          @endif

          <ul class="list-group">
            @forelse($siswa as $s)
              <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $s->name }}
                <a href="{{ route('mentor.absens.detail', $s->id) }}" class="btn btn-info btn-sm">
                  <i class="bi bi-clock-history"></i> Lihat Absen
                </a>
              </li>
            @empty
              <li class="list-group-item text-center">Belum ada siswa</li>
            @endforelse
          </ul>

          <div class="mt-4 text-center">
            <a href="{{ route('dashboard.mentor') }}" class="btn btn-secondary">
              <i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard Mentor
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Argon JS -->
<script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>

</body>
</html>
