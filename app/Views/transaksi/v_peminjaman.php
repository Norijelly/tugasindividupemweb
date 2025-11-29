<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1><?= $title; ?></h1>
        </div>
    </section>
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="<?= base_url('transaksi/save-pinjam'); ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label for="peminjam_id">Peminjam (Mahasiswa/Dosen)</label>
                        <select name="peminjam_id" class="form-control select2" required>
                            <option value="">-- Pilih Peminjam --</option>
                            <?php foreach ($peminjam as $p): ?>
                                <option 
                                    value="<?= $p['id']; ?>"
                                    <?= (old('peminjam_id') == $p['id']) ? 'selected' : ''; ?>
                                >
                                    <?= $p['nim']; ?> - <?= $p['nama']; ?> (<?= $p['status']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Pastikan Peminjam terdaftar di Data Peminjam.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="buku_id">Buku yang Dipinjam</label>
                        <select name="buku_id" class="form-control select2" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php foreach ($buku as $b): ?>
                                <option 
                                    value="<?= $b['id']; ?>"
                                    <?= (old('buku_id') == $b['id']) ? 'selected' : ''; ?>
                                >
                                    <?= $b['judul']; ?> (Stok: <?= $b['stok']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Hanya menampilkan buku yang memiliki stok.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_pinjam">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" 
                            value="<?= old('tanggal_pinjam', date('Y-m-d')); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="due_date">Tanggal Harus Kembali (Contoh: 7 Hari)</label>
                        <?php 
                            // Tentukan 7 hari ke depan sebagai default due date
                            $dueDateDefault = date('Y-m-d', strtotime('+7 days'));
                        ?>
                        <input type="date" name="due_date" class="form-control" 
                            value="<?= old('due_date', $dueDateDefault); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Proses Peminjaman</button>
                    <a href="<?= base_url('dashboard'); ?>" class="btn btn-default">Batal</a>
                </form>
            </div>
        </div>
    </section>
</div>