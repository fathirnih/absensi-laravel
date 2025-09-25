<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Siswa Baru</title>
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
          <h3 class="mb-4 text-center">Tambah Siswa Baru</h3>

          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
              {{ session('success') }}
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('siswa.store') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label for="name" class="form-label">Nama Siswa</label>
              <input type="text" name="name" id="name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" id="email" class="form-control">
            </div>

            <div class="mb-3">
              <label for="role" class="form-label">Role</label>
              <select name="role" id="role" class="form-select">
                <option value="siswa" selected>Siswa</option>
                <option value="mentor">Mentor</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="text" name="password" id="password" class="form-control" required placeholder="Masukkan password">
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- Argon JS -->
<script src="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/js/argon-dashboard.min.js"></script>

</body>
</html>
