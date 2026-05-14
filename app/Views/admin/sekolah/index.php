<?= $this->extend('templates/admin_page_layout') ?>

<?= $this->section('content') ?>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                
                <?= view('\App\Views\admin\_message_block') ?>

                <div class="card">
                    <div class="card-header card-header-primary d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title">Data Sekolah</h4>
                            <p class="card-category">Manajemen daftar sekolah yang terdaftar di sistem</p>
                        </div>
                        <a href="<?= base_url('admin/sekolah/tambah') ?>" class="btn btn-info btn-sm">
                            <i class="material-icons">add</i> Tambah Sekolah
                        </a>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="text-primary">
                                    <th>No</th>
                                    <th>Nama Sekolah</th>
                                    <th>Alamat</th>
                                    <th class="text-right">Aksi</th>
                                </thead>
                                <tbody>
                                    <?php if(empty($sekolah)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data sekolah.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach($sekolah as $s): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= esc($s->nama_sekolah) ?></td>
                                                <td><?= esc($s->alamat) ?></td>
                                                <td class="td-actions text-right">
                                                    <a href="<?= base_url('admin/sekolah/edit/' . $s->id_sekolah) ?>" rel="tooltip" title="Edit" class="btn btn-success btn-link btn-sm">
                                                        <i class="material-icons">edit</i>
                                                    </a>
                                                    <form action="<?= base_url('admin/sekolah/delete/' . $s->id_sekolah) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" rel="tooltip" title="Hapus" class="btn btn-danger btn-link btn-sm">
                                                            <i class="material-icons">close</i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>