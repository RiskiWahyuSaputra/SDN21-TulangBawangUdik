<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Nilai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fefee7;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-container {
      max-width: 600px;
      margin: 50px auto;
      background-color: #0d4d4d;
      color: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
    .form-label {
      font-weight: 600;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="form-container">
      <h3 class="text-center mb-4">Edit Nilai</h3>
      <form action="/admin/nilai/update/<?= $nilai['id'] ?>" method="post">

        <div class="mb-3">
          <label for="id_siswa" class="form-label">Nama Siswa</label>
          <select name="id_siswa" id="id_siswa" class="form-select" required>
            <?php foreach ($siswa as $s): ?>
              <option value="<?= $s['id'] ?>" <?= $s['id'] == $nilai['id_siswa'] ? 'selected' : '' ?>>
                <?= $s['nama_lengkap'] ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
          <input type="text" name="mata_pelajaran" id="mata_pelajaran" value="<?= esc($nilai['mata_pelajaran']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="semester" class="form-label">Semester</label>
          <input type="text" name="semester" id="semester" value="<?= esc($nilai['semester']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
          <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="<?= esc($nilai['tahun_ajaran']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="nilai" class="form-label">Nilai</label>
          <input type="number" name="nilai" id="nilai" value="<?= esc($nilai['nilai']) ?>" class="form-control" required>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
