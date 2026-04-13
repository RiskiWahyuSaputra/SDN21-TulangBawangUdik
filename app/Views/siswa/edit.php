<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fdfce7;
    }

    .form-container {
      background-color: #0e4839;
      color: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      max-width: 600px;
      margin: 40px auto;
    }

    .form-container h2 {
      color: #fff;
      text-align: center;
      margin-bottom: 25px;
    }

    .form-label {
      font-weight: 500;
    }

    .form-control,
    .form-select,
    textarea {
      border-radius: 6px;
      border: none;
      padding: 10px;
    }

  </style>
</head>
<body>

<div class="form-container">
  <h2>Edit Data Siswa</h2>
  <form action="<?= base_url('/admin/siswa/update/' . $siswa['id']) ?>" method="post">
    <div class="mb-3">
      <label for="nis" class="form-label">NIS</label>
      <input type="text" name="nis" class="form-control" value="<?= esc($siswa['nis']) ?>" required>
    </div>

    <div class="mb-3">
      <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
      <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($siswa['nama_lengkap']) ?>" required>
    </div>

    <div class="mb-3">
      <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-select" required>
        <option value="Laki-laki" <?= $siswa['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="Perempuan" <?= $siswa['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" class="form-control" value="<?= esc($siswa['tanggal_lahir']) ?>" required>
    </div>

    <div class="mb-3">
      <label for="alamat" class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="3" required><?= esc($siswa['alamat']) ?></textarea>
    </div>

    <div class="mb-3">
      <label for="kelas" class="form-label">Kelas</label>
      <input type="text" name="kelas" class="form-control" value="<?= esc($siswa['kelas']) ?>" required>
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button>
    </div>
  </form>
</div>

</body>
</html>
