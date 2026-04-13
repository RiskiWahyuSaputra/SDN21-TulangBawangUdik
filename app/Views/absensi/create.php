<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Absensi</title>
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
      <h3 class="text-center mb-4">Tambah Absensi</h3>
      <form method="post" action="<?= base_url('admin/absensi/store') ?>">

        <div class="mb-3">
          <label for="id_siswa" class="form-label">Nama Siswa</label>
          <select name="id_siswa" id="id_siswa" class="form-select" required>
            <option value="">-- Pilih Siswa --</option>
            <?php foreach ($siswa as $s): ?>
              <option value="<?= $s['id'] ?>"><?= esc($s['nama_lengkap']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="tanggal" class="form-label">Tanggal</label>
          <input type="date" name="tanggal" id="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="status" class="form-label">Status Kehadiran</label>
          <select name="status" id="status" class="form-select" required>
            <option value="">-- Pilih Status --</option>
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alpa">Alpa</option>
          </select>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
