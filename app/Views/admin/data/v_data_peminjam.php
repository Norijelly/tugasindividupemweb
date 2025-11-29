<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Data Peminjam</h1>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Semua Peminjam</h3>
                
                <div class="card-tools">
                    <a href="<?= base_url('data-peminjam/add'); ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Tambah Data
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Kelas</th>
                            <th>Prodi</th>
                            <th>No. HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if (isset($peminjam) && is_array($peminjam)): ?>
                            <?php foreach ($peminjam as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['nim'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['status'] ?></td>
                                <td><?= $row['kelas'] ?></td>
                                <td><?= $row['prodi'] ?></td>
                                <td><?= $row['nomor_hp'] ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('data-peminjam/edit/' . $row['id']); ?>" class="btn btn-warning btn-sm mr-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('data-peminjam/delete/' . $row['id']); ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data peminjam yang tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>