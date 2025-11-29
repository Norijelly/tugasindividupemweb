<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1><?= $title; ?></h1>
        </div>
    </section>
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="<?= base_url('data-buku/update/' . $buku['id']); ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT"> 
                    
                    <div class="form-group">
                        <label for="nomor_buku">Nomor Buku</label>
                        <input type="text" name="nomor_buku" class="form-control" value="<?= old('nomor_buku'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="judul">Judul</label>
                        <input type="text" name="judul" class="form-control" value="<?= old('judul', $buku['judul']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="<?= old('penulis', $buku['penulis']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= old('penerbit', $buku['penerbit']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tahun">Tahun Terbit</label>
                        <input type="date" name="tahun" class="form-control" value="<?= old('tahun', $buku['tahun']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= old('stok', $buku['stok']); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success">Update Data</button>
                    <a href="<?= base_url('data-buku'); ?>" class="btn btn-default">Batal</a>
                </form>
            </div>
        </div>
    </section>
</div>