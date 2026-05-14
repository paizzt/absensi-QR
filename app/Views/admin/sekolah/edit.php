<?= $this->extend('templates/admin_page_layout') ?>

<?= $this->section('content') ?>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 mx-auto">
                
                <?= view('\App\Views\admin\_message_block') ?>

                <div class="card">
                    <div class="card-header card-header-success">
                        <h4 class="card-title">Edit Data Sekolah</h4>
                        <p class="card-category">Perbarui informasi sekolah</p>
                    </div>
                    <div class="card-body mt-4">
                        <form action="<?= base_url('admin/sekolah/update/' . $sekolah->id_sekolah) ?>" method="post">
                            <?= csrf_field() ?>
                            
                            <div class="form-group bmd-form-group">
                                <label class="bmd-label-floating">Nama Sekolah <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= session('errors.nama_sekolah') ? 'is-invalid' : '' ?>" name="nama_sekolah" value="<?= old('nama_sekolah', $sekolah->nama_sekolah) ?>" required>
                                <div class="invalid-feedback">
                                    <?= session('errors.nama_sekolah') ?>
                                </div>
                            </div>

                            <div class="form-group bmd-form-group mt-4">
                                <label class="bmd-label-floating">Alamat Lengkap</label>
                                <textarea class="form-control" name="alamat" rows="3"><?= old('alamat', $sekolah->alamat) ?></textarea>
                            </div>

                            <div class="mt-5 text-right">
                                <a href="<?= base_url('admin/sekolah') ?>" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-success">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>