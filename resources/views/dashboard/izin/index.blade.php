<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengajuan Izin</title>
  <!-- Argon CSS -->
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">

<div class="container mt-5">
  <div class="text-center mb-4">
    <h2>Pengajuan Izin</h2>
  </div>

  {{-- Alert --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
  @endif

  {{-- Form Pengajuan --}}
  <div class="card shadow border-0 mb-4">
    <div class="card-body">
      <form action="{{ route('izin.store') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label for="durasi" class="form-label">Durasi</label>
          <select name="durasi" id="durasi" class="form-select" required>
            <option value="Sehari">Sehari</option>
            <option value="Setengah Hari">Setengah Hari</option>
            <option value="Lebih dari Sehari">Lebih dari Sehari</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
          <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="jenis" class="form-label">Jenis</label>
          <select name="jenis" id="jenis" class="form-select" required>
            <option value="Sakit">Sakit</option>
            <option value="Keluarga">Keluarga</option>
            <option value="Kegiatan Sekolah">Kegiatan Sekolah</option>
            <option value="Lain-lain">Lain-lain</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="keterangan" class="form-label">Keterangan</label>
          <textarea name="keterangan" id="keterangan" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
      </form>
    </div>
  </div>

  {{-- Riwayat Pengajuan --}}
  <div class="card shadow border-0">
    <div class="card-body">
      <h5>Riwayat Pengajuan Izin</h5>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Durasi</th>
            <th>Tanggal Mulai</th>
            <th>Jenis</th>
            <th>Keterangan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($izins as $izin)
            <tr>
              <td>{{ $izin->durasi }}</td>
              <td>{{ $izin->tanggal_mulai }}</td>
              <td>{{ $izin->jenis }}</td>
              <td>{{ $izin->keterangan }}</td>
              <td>
                <span class="badge {{ $izin->status == 'Belum Disetujui' ? 'bg-warning' : 'bg-success' }}">
                  {{ $izin->status }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center">Belum ada pengajuan izin</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Argon JS -->
<script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>
</body>
</html>
