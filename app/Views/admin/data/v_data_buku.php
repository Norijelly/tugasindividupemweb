<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Buku</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Semua Buku</h3>
                
                <div class="card-tools">
                    <a href="<?= base_url('data-buku/add'); ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Tambah Data
                    </a>
                </div>
            </div>
                     
            <div class="card-body">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-x-octagon-fill"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <table id="example1" class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Buku</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if (isset($buku) && is_array($buku)): ?>
                            <?php foreach ($buku as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['nomor_buku'] ?? '-' ?></td>
                                <td><?= $row['judul'] ?></td>
                                <td><?= $row['penulis'] ?></td>
                                <td><?= $row['penerbit'] ?></td>
                                <td><?= date('Y/m/d', strtotime($row['tahun'])) ?></td>
                                <td><?= $row['stok'] ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('data-buku/edit/' . $row['id']); ?>" class="btn btn-warning btn-sm mr-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('data-buku/delete/' . $row['id']); ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data buku ini?');">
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
                                <td colspan="7" class="text-center">Tidak ada data buku yang tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>