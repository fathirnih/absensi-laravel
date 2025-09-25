<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Siswa</title>
  <!-- Argon CSS -->
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">
     <div class="mt-3 text-start">
    <a href="{{ route('dashboard.siswa') }}" class="btn btn-secondary">
      <i class="bi bi-arrow-left-circle"></i> Kembali
    </a>
  </div>

<div class="container mt-5">
  <div class="text-center mb-4">
    <h2>Selamat Datang, {{ Auth::user()->name }}</h2>
  </div>

  {{-- Alerts --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
      {{ session('error') }}
    </div>
  @endif

  {{-- Form Absen --}}
  <div class="card shadow border-0 mb-4">
    <div class="card-header bg-gradient-primary text-white">
      <h5 class="mb-0">Absen Hari Ini</h5>
    </div>
    <div class="card-body">
      <form id="formAbsen" action="{{ route('absen.masuk') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label for="shift" class="form-label">Pilih Shift</label>
          <select name="shift" id="shift" class="form-select">
            <option value="Pagi">Pagi</option>
            <option value="Sore">Sore</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="lokasiDeteksi" class="form-label">Lokasi</label>
          <input type="text" id="lokasiDeteksi" class="form-control" readonly value="Mendeteksi...">
        </div>

        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <button type="submit" class="btn btn-primary w-100">Absen Masuk</button>
      </form>
    </div>
  </div>

  {{-- Tabel Riwayat Absen --}}
  <div class="card shadow border-0">
    <div class="card-header bg-gradient-primary text-white">
      <h5 class="mb-0">Riwayat Absen</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered table-striped mb-0">
        <thead class="thead-light">
          <tr>
            <th>Tanggal</th>
            <th>Shift</th>
            <th>Jam Masuk</th>
            <th>Jam Pulang</th>
            <th>Lokasi</th>
            <th>Aksi</th>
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
                @if(!$absen->jam_keluar)
                  <form action="{{ route('absen.pulang', $absen->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="latitude" id="latitude-{{ $absen->id }}">
                    <input type="hidden" name="longitude" id="longitude-{{ $absen->id }}">
                    <button type="submit" class="btn btn-danger btn-sm w-100" id="btnPulang-{{ $absen->id }}">Absen Pulang</button>
                  </form>
                @else
                  <button type="button" class="btn {{ $absen->lokasi == 'KANTOR' ? 'btn-success' : 'btn-danger' }} btn-sm w-100" disabled>
                    Sudah Pulang
                  </button>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">Belum ada riwayat absen</td>
            </tr>
          @endforelse
          <div class="mt-3 text-start">

  </div>
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Ambil Lokasi --}}
<script>
const kantorLat = -7.845942390970147;
const kantorLng = 110.36100721501431;

function hitungJarak(lat1, lng1, lat2, lng2) {
  const toRad = x => x * Math.PI / 180;
  const R = 6371; // km
  const dLat = toRad(lat2 - lat1);
  const dLng = toRad(lng2 - lng1);
  const a = Math.sin(dLat/2)**2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng/2)**2;
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
  return R * c;
}

// Deteksi lokasi
if (navigator.geolocation) {
  navigator.geolocation.getCurrentPosition(function(position) {
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;

    const latInput = document.getElementById("latitude");
    const lngInput = document.getElementById("longitude");
    const lokasiInput = document.getElementById("lokasiDeteksi");

    if(latInput && lngInput && lokasiInput) {
      latInput.value = lat;
      lngInput.value = lng;
      const jarak = hitungJarak(kantorLat, kantorLng, lat, lng);
      lokasiInput.value = jarak <= 2 ? "KANTOR" : "DILUAR KANTOR";
    }

    @foreach($absens as $absen)
      const latBtn{{ $absen->id }} = document.getElementById("latitude-{{ $absen->id }}");
      const lngBtn{{ $absen->id }} = document.getElementById("longitude-{{ $absen->id }}");
      if(latBtn{{ $absen->id }} && lngBtn{{ $absen->id }}) {
        latBtn{{ $absen->id }}.value = lat;
        lngBtn{{ $absen->id }}.value = lng;
      }
    @endforeach

  }, function(error){
    if(document.getElementById("lokasiDeteksi")) {
      document.getElementById("lokasiDeteksi").value = "Lokasi tidak tersedia";
    }
  });
} else {
  alert("Browser tidak mendukung GPS.");
}

// Alert otomatis hilang
setTimeout(() => {
  document.querySelectorAll('.alert').forEach(a => a.style.display = 'none');
}, 4000);
</script>

<!-- Argon JS -->
<script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>

</body>
</html>
