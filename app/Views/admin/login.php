<?= $this->extend('templates/starting_page_layout'); ?>

<?= $this->section('navaction') ?>
<!-- <a href="<?= base_url('/'); ?>" class="btn btn-outline-primary pull-right pl-3 rounded-pill">
    <i class="material-icons mr-2">qr_code</i>
    Scan QR
</a> -->
<?= $this->endSection() ?>

<?= $this->section('content'); ?>
<style>
    /* CSS tambahan untuk efek animasi dan penyempurnaan UI */
    .card-login {
        transition: all 0.3s ease-in-out;
    }
    .card-login:hover {
        transform: translateY(-5px); /* Efek melayang saat kursor diarahkan */
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
    }
    .input-group-text {
        color: #9c27b0; /* Warna ungu khas Material, ubah jika tema Anda berbeda */
        background-color: transparent;
        border: none;
        padding-left: 0;
    }
    .invalid-feedback.position-absolute {
        bottom: -20px; /* Mencegah form lompat saat pesan error muncul */
    }
</style>

<div class="main-panel">
   <div class="content d-flex align-items-center min-vh-100 px-3">
      <div class="container-fluid">
         <div class="row justify-content-center">
            <!-- Menyesuaikan ukuran kolom agar lebih proporsional -->
            <div class="col-xxl-4 col-lg-5 col-md-7 col-sm-9 col-12">
               
               <div class="card card-login shadow border-0 rounded-lg mt-5">
                  
                  <!-- Header dengan Ikon Besar -->
                  <div class="card-header card-header-primary text-center py-4 mt-n5 mx-4 rounded-lg shadow-lg">
                     <div class="mb-2">
                         <i class="material-icons" style="font-size: 3.5rem;">account_circle</i>
                     </div>
                     <h3 class="card-title font-weight-bold mb-1">Selamat Datang</h3>
                     <p class="card-category text-white-50 mb-0">Silahkan login untuk melanjutkan</p>
                  </div>

                  <div class="card-body p-4 p-sm-5">
                     <?= view('\App\Views\admin\_message_block') ?>
                     
                     <form action="<?= url_to('login') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <!-- Input Email/Username dengan Icon -->
                        <div class="input-group mt-4 mb-2">
                           <div class="input-group-prepend d-flex align-items-center">
                              <span class="input-group-text pr-3">
                                 <i class="material-icons">email</i>
                              </span>
                           </div>
                           <div class="form-group flex-grow-1 bmd-form-group mb-0 position-relative">
                              <?php if ($config->validFields === ['email']): ?>
                                 <label class="bmd-label-floating"><?= lang('Auth.email') ?></label>
                                 <input type="email" class="form-control <?php if (session('errors.login')): ?>is-invalid<?php endif ?>" name="login" autofocus required>
                              <?php else: ?>
                                 <label class="bmd-label-floating"><?= lang('Auth.emailOrUsername') ?></label>
                                 <input type="text" class="form-control <?php if (session('errors.login')): ?>is-invalid<?php endif ?>" name="login" autofocus required>
                              <?php endif; ?>
                              <div class="invalid-feedback position-absolute">
                                 <?= session('errors.login') ?>
                              </div>
                           </div>
                        </div>

                        <!-- Input Password dengan Icon -->
                        <div class="input-group mt-4 pt-2">
                           <div class="input-group-prepend d-flex align-items-center">
                              <span class="input-group-text pr-3">
                                 <i class="material-icons">lock_outline</i>
                              </span>
                           </div>
                           <div class="form-group flex-grow-1 bmd-form-group mb-0 position-relative">
                              <label class="bmd-label-floating">Password</label>
                              <input type="password" name="password" class="form-control <?php if (session('errors.password')): ?>is-invalid<?php endif ?>" required>
                              <div class="invalid-feedback position-absolute">
                                 <?= session('errors.password') ?>
                              </div>
                           </div>
                        </div>

                        <!-- Baris Remember Me & Lupa Password (Sejajar Kiri & Kanan) -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-5 mb-4">
                           <?php if ($config->allowRemembering): ?>
                              <div class="form-check m-0">
                                 <label class="form-check-label text-muted" style="cursor: pointer;">
                                    <input type="checkbox" name="remember" class="form-check-input" <?php if (old('remember')): ?> checked <?php endif ?>>
                                    <?= lang('Auth.rememberMe') ?>
                                    <span class="form-check-sign">
                                       <span class="check"></span>
                                    </span>
                                 </label>
                              </div>
                           <?php endif; ?>

                           <?php if ($config->activeResetter): ?>
                              <a href="<?= url_to('forgot') ?>" class="text-primary text-decoration-none font-weight-bold" style="font-size: 0.85rem;">
                                 <?= lang('Auth.forgotYourPassword') ?>
                              </a>
                           <?php endif; ?>
                        </div>

                        <!-- Tombol Login -->
                        <div class="mt-2">
                           <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-bold shadow-sm rounded-pill d-flex justify-content-center align-items-center">
                              <i class="material-icons mr-2" style="font-size: 1.2rem;">login</i>
                              <?= lang('Auth.loginAction') ?>
                           </button>
                        </div>
                     </form>
                  </div>
               </div>
               
               <!-- Teks Footer Opsional di luar kotak login -->
               <div class="text-center mt-4 text-muted" style="font-size: 0.85rem;">
                  &copy; <?= date('Y') ?> App Name. All rights reserved.
               </div>

            </div>
         </div>
      </div>
   </div>
</div>
<?= $this->endSection(); ?>