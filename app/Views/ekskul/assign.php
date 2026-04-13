<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Siswa ke Ekskul</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fdfce7;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow-lg border-0" style="max-width: 500px; width: 100%; background-color: #004d40;">
    <div class="card-body text-white">
      <h3 class="card-title text-center mb-4">Daftar Siswa ke Ekskul</h3>

      <form action="<?= base_url('admin/ekskul/assign') ?>" method="post">
        <input type="hidden" name="id_ekskul" value="<?= esc($ekskul_id) ?>">
        <div class="mb-3">
          <label for="id_siswa" class="form-label">Pilih Siswa</label>
          <select name="id_siswa" id="id_siswa" class="form-select" required>
            <option value="">-- Pilih Siswa --</option>
            <?php foreach ($siswa as $s): ?>
              <option value="<?= esc($s['id']) ?>">
                <?= esc($s['nama_lengkap']) ?> (NIS: <?= esc($s['nis']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold">Assign</button>
      </form>

      <div class="text-center mt-3">
        <a href="<?= base_url('admin/ekskul') ?>" class="text-light text-decoration-underline">← Kembali ke daftar ekskul</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
