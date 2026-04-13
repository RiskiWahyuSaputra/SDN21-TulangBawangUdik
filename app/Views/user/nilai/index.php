<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Nilai SDN 21 TBU</title>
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
    <a href="<?= base_url('/') ?>" class="btn btn-danger text-light fw-bold">Kembali</a>
  </nav>

  <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Menu</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="list-unstyled">
        <li><a href="<?= base_url('user/siswa') ?>" class="a-menu">Data Siswa</a></li>
        <li><a href="<?= base_url('user/nilai') ?>" class="a-menu">Nilai</a></li>
        <li><a href="<?= base_url('user/ekskul') ?>" class="a-menu">Ekskul</a></li>
      </ul>
    </div>
  </div>

<div class="container mt-4">
  <h2>Data Nilai</h2>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Nama Siswa</th>
          <th>Mata Pelajaran</th>
          <th>Semester</th>
          <th>Tahun Ajaran</th>
          <th>Nilai</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($user as $n): ?>
        <tr>
          <td><?= esc($n['nama_lengkap']) ?></td>
          <td><?= esc($n['mata_pelajaran']) ?></td>
          <td><?= esc($n['semester']) ?></td>
          <td><?= esc($n['tahun_ajaran']) ?></td>
          <td><?= esc($n['nilai']) ?></td>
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
