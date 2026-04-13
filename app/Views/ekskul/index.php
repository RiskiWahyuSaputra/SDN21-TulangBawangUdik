<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Ekskul SDN 21 TBU</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fdfce7;
    }
    .container {
      margin-top: 50px;
    }
    .table thead {
      background-color: #0e4839;
      color: white;
    }
    .table-striped tbody tr:nth-of-type(odd) {
      background-color: #f2f6fc;
    }
    .navbar-custom {
      background-color: #0e4839;
    }
    .a-menu {
      font-size: 20px;
    }
    .navbar {
      background-color: #0e4839;
    }
    .navbar .navbar-brand,
    .navbar .btn {
      color: #fff;
    }
    .offcanvas {
      background-color: #0e4839;
      color: #fff;
    }
    .offcanvas a {
      color: #fff;
      text-decoration: none;
    }
    .offcanvas a:hover {
      text-decoration: underline;
    }
    .dashboard-content {
      padding: 2rem;
    }
    .navbar-custom {
  background-color: #0e4839;
}
.a-menu {
  font-size: 20px;
}
.navbar {
  background-color: #0e4839;
}

.navbar .navbar-brand,
.navbar .btn {
  color: #fff;
}

.offcanvas {
  background-color: #0e4839;
  color: #fff;
}

.offcanvas a {
  color: #fff;
  text-decoration: none;
}

.offcanvas a:hover {
  text-decoration: underline;
}

.dashboard-content {
  padding: 2rem;
}
  </style>
</head>
<body>

<nav class="navbar navbar-dark px-3">
    <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
      ☰
    </button>
    <a class="navbar-brand text-white d-flex align-items-center" href="index.php">
        SDN 21 Tulang Bawang Udik
      </a>
     <a href="<?= base_url('logout') ?>" class="btn btn-danger text-light fw-bold">Kembali</a>
  </nav>

  <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Menu</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="list-unstyled">
        <li><a href="<?= base_url('admin/siswa') ?>" class="a-menu">Data Siswa</a></li>
        <li><a href="<?= base_url('admin/nilai') ?>" class="a-menu">Nilai</a></li>
        <li><a href="<?= base_url('admin/absensi') ?>" class="a-menu">Absensi</a></li>
        <li><a href="<?= base_url('admin/ekskul') ?>" class="a-menu">Ekskul</a></li>
      </ul>
    </div>
  </div>

<!-- Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="list-unstyled">
      <li><a href="<?= base_url('siswa') ?>" class="a-menu">Data Siswa</a></li>
      <li><a href="<?= base_url('nilai') ?>" class="a-menu">Nilai</a></li>
      <li><a href="<?= base_url('absensi') ?>" class="a-menu">Absensi</a></li>
      <li><a href="<?= base_url('ekskul') ?>" class="a-menu">Ekskul</a></li>
    </ul>
  </div>
</div>

<!-- Content -->
<div class="container mt-4">
  <h2>Data Ekskul</h2>
  <a href="<?= base_url('admin/ekskul/create') ?>" class="btn btn-primary mb-3">+ Tambah Ekskul</a>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">  
      <thead class="table-dark">
        <tr>
          <th>Nama Ekskul</th>
          <th>Pembina</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ekskul as $e): ?>
        <tr>
          <td><?= esc($e['nama_ekskul']) ?></td>
          <td><?= esc($e['pembina']) ?></td>
          <td>
            <a href="<?= base_url('admin/ekskul/edit/' . $e['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="<?= base_url('admin/ekskul/delete/' . $e['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
            <a href="<?= base_url('admin/ekskul/assignForm/' . $e['id']) ?>" class="btn btn-sm btn-info text-white">Daftarkan Siswa</a>
            <a href="<?= base_url('admin/ekskul/detail/' . $e['id']) ?>" class="btn btn-sm btn-secondary">Detail</a>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
