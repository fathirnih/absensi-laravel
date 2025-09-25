<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengajuan Izin - Mentor</title>
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">

<div class="main-content container mt-4">

  <div class="text-center mb-4">
    <h2>Dashboard Mentor</h2>
    <p>Selamat datang, {{ Auth::user()->name }}</p>
  </div>

  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded shadow mb-4">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-white" href="{{ route('izin.izinmentor') }}">
        Pengajuan Izin
      </a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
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

  @if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- Tabel Pengajuan Izin --}}
  <div class="card shadow border-0">
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Nama Siswa</th>
            <th>Durasi</th>
            <th>Tanggal Mulai</th>
            <th>Jenis</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($izins as $izin)
          <tr>
            <td>{{ $izin->user->name }}</td>
            <td>{{ $izin->durasi }}</td>
            <td>{{ $izin->tanggal_mulai }}</td>
            <td>{{ $izin->jenis }}</td>
            <td>{{ $izin->keterangan }}</td>
            <td>
              <span class="badge {{ $izin->status == 'Belum Disetujui' ? 'bg-warning' : 'bg-success' }}">
                {{ $izin->status }}
              </span>
            </td>
            <td>
              @if($izin->status == 'Belum Disetujui')
              <form action="{{ route('izin.setujui', $izin->id) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-success btn-sm">Setujui</button>
              </form>
              <form action="{{ route('izin.tolak', $izin->id) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger btn-sm">Tolak</button>
              </form>
              @else
              <button class="btn btn-secondary btn-sm" disabled>Tindakan Selesai</button>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center">Belum ada pengajuan izin</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>
</body>
</html>
