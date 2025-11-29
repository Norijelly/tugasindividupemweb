<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Tambah Data Peminjam</h1>
        </div>
    </section>
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="<?= base_url('data-peminjam/save'); ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label for="nim">NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?= old('nim'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= old('nama'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Mahasiswa" <?= (old('status') == 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                            <option value="Dosen" <?= (old('status') == 'Dosen') ? 'selected' : ''; ?>>Dosen</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="kelas">Kelas (Isi jika Mahasiswa)</label>
                        <input type="text" name="kelas" class="form-control" value="<?= old('kelas'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="prodi">Program Studi (Prodi)</label>
                        <input type="text" name="prodi" class="form-control" value="<?= old('prodi'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="nomor_hp">Nomor HP</label>
                        <input type="text" name="nomor_hp" class="form-control" value="<?= old('nomor_hp'); ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                    <a href="<?= base_url('data-peminjam'); ?>" class="btn btn-default">Batal</a>
                </form>
            </div>
        </div>
    </section>
</div>