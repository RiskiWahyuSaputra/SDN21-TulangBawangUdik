<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Ekskul</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fdfce7;
    }
  </style>
</head>
<body>

<div class="container mt-5 mb-5">
  <div class="card shadow-lg border-0" style="background-color: #004d40;">
    <div class="card-body text-white">
      <h3 class="card-title text-center mb-4">Detail Ekskul</h3>

      <div class="mb-3">
        <p><strong>Nama Ekskul:</strong> <?= esc($ekskul['nama_ekskul']) ?></p>
        <p><strong>Pembina:</strong> <?= esc($ekskul['pembina']) ?></p>
      </div>

      <h5 class="mt-4">Daftar Siswa Terdaftar</h5>

      <?php if (!empty($siswa_terdaftar)): ?>
        <ul class="list-group list-group-flush mb-3">
          <?php foreach ($siswa_terdaftar as $s): ?>
            <li class="list-group-item bg-light">
              <?= esc($s['nama_lengkap']) ?> <span class="text-muted">(NIS: <?= esc($s['nis']) ?>)</span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-warning">Belum ada siswa yang terdaftar di ekskul ini.</p>
      <?php endif; ?>

      <div class="text-center mt-4">
        <a href="<?= base_url('admin/ekskul') ?>" class="btn btn-outline-light">← Kembali ke Daftar Ekskul</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
