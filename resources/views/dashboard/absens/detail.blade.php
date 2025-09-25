<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Absen {{ $siswa->name }}</title>
  <!-- Argon CSS -->
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card shadow border-0">
        <div class="card-body p-4">
          <h3 class="mb-4 text-center">Riwayat Absen {{ $siswa->name }}</h3>

          <table class="table table-bordered table-striped">
            <thead class="thead-light">
              <tr>
                <th>Tanggal</th>
                <th>Shift</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Lokasi Masuk</th>
                <th>Lokasi Pulang</th>
              </tr>
            </thead>
            <tbody>
              @forelse($absens as $absen)
              <tr>
                <td>{{ $absen->tanggal }}</td>
                <td>{{ $absen->shift }}</td>
                <td>{{ $absen->jam_masuk }}</td>
                <td>{{ $absen->jam_keluar ?? '-' }}</td>
                <td>{{ $absen->lokasi }}</td>
                <td>
                  @if($absen->jam_keluar)
                    <span class="badge {{ $absen->lokasi_keluar == 'DILUAR KANTOR' ? 'bg-danger' : 'bg-success' }}">
                      {{ $absen->lokasi_keluar }}
                    </span>
                  @else
                    <span class="badge bg-warning">Belum Pulang</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center">Belum ada riwayat absen</td>
              </tr>
              @endforelse
            </tbody>
          </table>

          <div class="mt-4 text-center">
            <a href="{{ route('mentor.absens.index') }}" class="btn btn-secondary">
              <i class="bi bi-arrow-left-circle"></i> Kembali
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
