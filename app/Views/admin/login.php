<?= $this->extend('templates/starting_page_layout'); ?>

<?= $this->section('navaction') ?>
<!-- <a href="<?= base_url('/'); ?>" class="btn btn-outline-primary pull-right pl-3 rounded-pill">
    <i class="material-icons mr-2">qr_code</i>
    Scan QR
</a> -->
<?= $this->endSection() ?>

<?= $this->section('content'); ?>
<style>
    /* Animasi Latar Belakang Gradient Berjalan */
    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Animasi Card Muncul */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Background Modern */
    .bg-login-modern {
        background: linear-gradient(-45deg, #667eea, #764ba2, #2a0845, #6441A5);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        position: relative;
        overflow: hidden;
    }

    /* Ornamen Lingkaran Glow di Background */
    .bg-login-modern::before, .bg-login-modern::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        filter: blur(80px);
        z-index: 0;
    }
    .bg-login-modern::before {
        background: rgba(238, 119, 82, 0.4);
        top: -50px;
        left: -50px;
        animation: gradientBG 10s ease-in-out infinite alternate;
    }
    .bg-login-modern::after {
        background: rgba(35, 166, 213, 0.4);
        bottom: -50px;
        right: -50px;
        animation: gradientBG 12s ease-in-out infinite alternate-reverse;
    }

    /* Kartu Login Glassmorphism */
    .card-login {
        border-radius: 1.5rem;
        background: rgba(255, 255, 255, 0.85); /* Sedikit transparan */
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 1rem 3rem rgba(0,0,0,0.2) !important;
        animation: fadeInUp 0.8s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
        z-index: 1; /* Di atas ornamen blur */
        transition: all 0.3s ease;
    }

    .card-login:hover {
        transform: translateY(-5px);
        box-shadow: 0 1.5rem 4rem rgba(0,0,0,0.25) !important;
    }

    /* Header Kartu */
    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1.5rem 1.5rem 0 0 !important;
        margin-top: -40px;
        padding: 2.5rem 1.5rem;
        box-shadow: 0 10px 25px rgba(118, 75, 162, 0.4);
        position: relative;
        overflow: hidden;
    }

    .login-header i {
        color: #fff;
        text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        transition: transform 0.4s ease;
    }

    .card-login:hover .login-header i {
        transform: scale(1.1);
    }

    /* Form Input */
    .input-group-text {
        color: #764ba2;
        background-color: transparent;
        border: none;
        padding-left: 0;
    }

    .form-control {
        border-radius: 0.5rem;
        padding: 0.75rem 1.25rem;
        border: 1px solid rgba(118, 75, 162, 0.2);
        background: rgba(255, 255, 255, 0.9);
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #764ba2;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.15);
    }

    .bmd-form-group .bmd-label-floating {
        left: 1.25rem;
        transition: all 0.3s ease;
    }

    /* Tombol Login */
    .btn-login {
        background: linear-gradient(to right, #667eea, #764ba2);
        background-size: 200% auto;
        border: none;
        border-radius: 50px;
        padding: 14px 30px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #fff;
        transition: 0.5s;
        box-shadow: 0 4px 15px rgba(118, 75, 162, 0.4);
    }

    .btn-login:hover {
        background-position: right center; /* Efek kilau menyapu */
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(118, 75, 162, 0.5);
    }

    .btn-login:active {
        transform: translateY(1px);
    }

    /* Validasi & Teks Bawah */
    .invalid-feedback.position-absolute {
        bottom: -22px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .form-check-label {
        font-size: 0.9rem;
    }

    .footer-text {
        position: relative;
        z-index: 1;
        color: rgba(255, 255, 255, 0.8) !important;
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
</style>

<div class="main-panel bg-login-modern">
   <div class="content d-flex align-items-center min-vh-100 py-5">
      <div class="container">
         <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-9 col-11">
               
               <div class="card card-login mt-5">
                  
                  <!-- Header Keren -->
                  <div class="card-header login-header text-center mx-4">
                     <div class="mb-3">
                         <i class="material-icons" style="font-size: 4.5rem;">fingerprint</i>
                     </div>
                     <h3 class="card-title text-white font-weight-bold mb-1" style="font-family: 'Roboto', sans-serif; letter-spacing: 1px;">Absensi QR</h3>
                     <p class="card-category text-white-50 mb-0" style="font-size: 0.95rem;">Sistem Presensi Digital</p>
                  </div>

                  <div class="card-body p-4 p-sm-5 pt-4">
                     <?= view('\App\Views\admin\_message_block') ?>
                     
                     <form action="<?= url_to('login') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <!-- Input Email/Username -->
                        <div class="input-group mt-4 mb-4">
                           <div class="input-group-prepend d-flex align-items-center">
                              <span class="input-group-text pr-3">
                                 <i class="material-icons">alternate_email</i>
                              </span>
                           </div>
                           <div class="form-group flex-grow-1 bmd-form-group mb-0 position-relative">
                              <?php if ($config->validFields === ['email']): ?>
                                 <label class="bmd-label-floating text-muted"><?= lang('Auth.email') ?></label>
                                 <input type="email" class="form-control <?php if (session('errors.login')): ?>is-invalid<?php endif ?>" name="login" autofocus required>
                              <?php else: ?>
                                 <label class="bmd-label-floating text-muted"><?= lang('Auth.emailOrUsername') ?></label>
                                 <input type="text" class="form-control <?php if (session('errors.login')): ?>is-invalid<?php endif ?>" name="login" autofocus required>
                              <?php endif; ?>
                              <div class="invalid-feedback position-absolute">
                                 <?= session('errors.login') ?>
                              </div>
                           </div>
                        </div>

                        <!-- Input Password -->
                        <div class="input-group mt-4 pt-2 mb-2">
                           <div class="input-group-prepend d-flex align-items-center">
                              <span class="input-group-text pr-3">
                                 <i class="material-icons">lock_outline</i>
                              </span>
                           </div>
                           <div class="form-group flex-grow-1 bmd-form-group mb-0 position-relative">
                              <label class="bmd-label-floating text-muted">Password</label>
                              <input type="password" name="password" class="form-control <?php if (session('errors.password')): ?>is-invalid<?php endif ?>" required>
                              <div class="invalid-feedback position-absolute">
                                 <?= session('errors.password') ?>
                              </div>
                           </div>
                        </div>

                        <!-- Baris Remember Me & Lupa Password -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-5 mb-4">
                           <?php if ($config->allowRemembering): ?>
                              <div class="form-check m-0">
                                 <label class="form-check-label text-secondary" style="cursor: pointer; font-weight: 500;">
                                    <input type="checkbox" name="remember" class="form-check-input" <?php if (old('remember')): ?> checked <?php endif ?>>
                                    <?= lang('Auth.rememberMe') ?>
                                    <span class="form-check-sign">
                                       <span class="check" style="background: #764ba2;"></span>
                                    </span>
                                 </label>
                              </div>
                           <?php endif; ?>

                           <?php if ($config->activeResetter): ?>
                              <a href="<?= url_to('forgot') ?>" class="text-decoration-none font-weight-bold" style="color: #764ba2; font-size: 0.85rem; transition: 0.3s;" onmouseover="this.style.color='#667eea'" onmouseout="this.style.color='#764ba2'">
                                 <?= lang('Auth.forgotYourPassword') ?>
                              </a>
                           <?php endif; ?>
                        </div>

                        <!-- Tombol Login -->
                        <div class="mt-4 pt-2">
                           <button type="submit" class="btn btn-login btn-block d-flex justify-content-center align-items-center w-100">
                              <i class="material-icons mr-2" style="font-size: 1.3rem;">login</i>
                              <?= lang('Auth.loginAction') ?>
                           </button>
                        </div>
                     </form>
                  </div>
               </div>
               
               <!-- Teks Footer -->
               <div class="text-center mt-5 footer-text" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                  &copy; <?= date('Y') ?> <b>Absensi QR</b>. All rights reserved.
               </div>

            </div>
         </div>
      </div>
   </div>
</div>
<?= $this->endSection(); ?>