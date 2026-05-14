<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-success mb-48">
                        <h4 class="card-title">Edit Data Petugas</h4>
                        <p class="card-category">Perbarui informasi akun petugas</p>
                    </div>
                    <div class="card-body mx-5 my-3">

                        <?= view('\App\Views\admin\_message_block') ?>

                        <form action="<?= base_url('admin/petugas/update') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $data['id']; ?>">

                            <div class="form-group mt-4">
                                <label for="email"><?= lang('Auth.email') ?></label>
                                <input type="email" id="email" class="form-control <?php if (session('errors.email')): ?>is-invalid<?php endif ?>" name="email" 
                                    placeholder="example@email.com" value="<?= old('email', $data['email']) ?>">
                                <div class="invalid-feedback">
                                    <?= session('errors.email') ?>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <label for="username"><?= lang('Auth.username') ?></label>
                                <input type="text" id="username" class="form-control <?php if (session('errors.username')): ?>is-invalid<?php endif ?>" name="username" 
                                    placeholder="yourusername" value="<?= old('username', $data['username']) ?>">
                                <div class="invalid-feedback">
                                    <?= session('errors.username') ?>
                                </div>
                            </div>

                            <div class="form-group mt-4">
                                <label for="password"><?= lang('Auth.password') ?></label>
                                <input type="password" id="password" name="password" class="form-control <?php if (session('errors.password')): ?>is-invalid<?php endif ?>" autocomplete="off">
                                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                                <div class="invalid-feedback">
                                    <?= session('errors.password') ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mt-4">
                                        <label for="role">Role</label>
                                        <select class="custom-select <?php if (session('errors.role')): ?>is-invalid<?php endif ?>" id="role" name="role">
                                            <option value="">--Pilih role--</option>
                                            <?php foreach ($roles as $role): ?>
                                                <option value="<?= $role->value ?>" <?= old('role', $data['is_superadmin']) == (string) $role->value ? 'selected' : ''; ?>>
                                                    <?= $role->label() ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="invalid-feedback">
                                            <?= session('errors.role') ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mt-4">
                                        <label for="id_guru">Hubungkan ke Guru (Opsional)</label>
                                        <select class="custom-select" id="id_guru" name="id_guru">
                                            <option value="">--Pilih Guru--</option>
                                            <?php foreach ($guru as $g): ?>
                                                <option value="<?= $g['id_guru']; ?>" <?= old('id_guru', $data['id_guru']) == $g['id_guru'] ? 'selected' : ''; ?>>
                                                    <?= $g['nama_guru']; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mt-4">
                                        <label for="id_sekolah">Tugaskan ke Sekolah (Opsional)</label>
                                        <select class="custom-select" id="id_sekolah" name="id_sekolah">
                                            <option value="">-- Hanya berlaku jika role adalah Admin/Petugas/Scanner --</option>
                                            <?php if (isset($sekolah) && !empty($sekolah)): ?>
                                                <?php foreach ($sekolah as $s): ?>
                                                    <option value="<?= $s->id_sekolah ?>" <?= old('id_sekolah', $data['id_sekolah']) == $s->id_sekolah ? 'selected' : ''; ?>>
                                                        <?= esc($s->nama_sekolah) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <small class="form-text text-muted">Ubah sekolah jika ingin memindahkan petugas ke sekolah lain.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-5">
                                <a href="<?= base_url('admin/petugas') ?>" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-success pull-right">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>