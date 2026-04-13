<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Ekskul</title>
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
      <h3 class="card-title text-center mb-4">Edit Ekskul</h3>

      <form action="<?= base_url('/admin/ekskul/update/' . $ekskul['id']) ?>" method="post">
        <div class="mb-3">
          <label for="nama_ekskul" class="form-label">Nama Ekskul</label>
          <input type="text" id="nama_ekskul" name="nama_ekskul" class="form-control" value="<?= esc($ekskul['nama_ekskul']) ?>" required>
        </div>

        <div class="mb-3">
          <label for="pembina" class="form-label">Pembina</label>
          <input type="text" id="pembina" name="pembina" class="form-control" value="<?= esc($ekskul['pembina']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
