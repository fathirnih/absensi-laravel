<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Siswa</title>
  <!-- Argon CSS -->
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-default">

<div class="container mt-5">
  <div class="text-center mb-4">
    <h2>Data Siswa</h2>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
      {{ session('success') }}
    </div>
  @endif

  <div class="mb-3 text-end">
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Siswa
    </a>
  </div>

  <div class="card shadow border-0">
    <div class="card-body p-3">
      <div class="table-responsive">
        <table class="table align-items-center mb-0">
          <thead class="thead-dark">
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($siswas as $siswa)
              <tr>
                <td>{{ $siswa->name }}</td>
                <td>{{ $siswa->email }}</td>
                <td class="text-center">
                  <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                  <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus siswa ini?')">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center">Belum ada siswa yang mendaftar</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="mt-3 text-start">
    <a href="{{ route('dashboard.mentor') }}" class="btn btn-secondary">
      <i class="bi bi-arrow-left-circle"></i> Kembali
    </a>
  </div>
</div>

<!-- Argon JS -->
<script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>

</body>
</html>
