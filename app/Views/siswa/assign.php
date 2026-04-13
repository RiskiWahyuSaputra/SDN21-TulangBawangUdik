<h2>Assign Siswa ke Ekskul</h2>

<form action="/ekskul/assign" method="post">
    <input type="hidden" name="id_ekskul" value="<?= esc($ekskul_id) ?>">

    <label>Pilih Siswa:</label><br>
    <select name="id_siswa" required>
        <option value="">-- Pilih Siswa --</option>
        <?php foreach ($siswa as $s): ?>
            <option value="<?= esc($s['id']) ?>"><?= esc($s['nama_lengkap']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Tambah ke Ekskul</button>
</form>
