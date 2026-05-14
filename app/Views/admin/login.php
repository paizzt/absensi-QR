<?= $this->extend('templates/starting_page_layout'); ?>

<?= $this->section('navaction') ?>
<!-- Tombol navigasi atas disembunyikan agar tampilan lebih clean -->
<?= $this->endSection() ?>

<?= $this->section('content'); ?>
<style>
    /* =========================================
       0. SEMBUNYIKAN NAVBAR BAWAAN TEMPLATE
       ========================================= */
    nav.navbar {
        display: none !important;
    }

    /* =========================================
       1. ANIMASI & KEYFRAMES
       ========================================= */
    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes floatUp {
        0% { opacity: 0; transform: translateY(40px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* Animasi orb (bola cahaya di background) */
    @keyframes moveOrb1 {
        0% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(50px, 50px) scale(1.1); }
        100% { transform: translate(0, 0) scale(1); }
    }
    @keyframes moveOrb2 {
        0% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-50px, -50px) scale(1.2); }
        100% { transform: translate(0, 0) scale(1); }
    }

    /* =========================================
       2. BACKGROUND MODERN MESH GRADIENT
       ========================================= */
    .bg-login-modern {
        background: linear-gradient(-45deg, #1e3c72, #2a5298, #667eea, #764ba2);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
        position: relative;
        overflow: hidden;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Bola Cahaya Glow (Orbs) */
    .orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        z-index: 0;
        opacity: 0.6;
    }
    .orb-1 {
        width: 400px; height: 400px;
        background: #00d2ff;
        top: -100px; left: -100px;
        animation: moveOrb1 10s ease-in-out infinite;
    }
    .orb-2 {
        width: 500px; height: 500px;
        background: #f12711;
        bottom: -150px; right: -100px;
        animation: moveOrb2 12s ease-in-out infinite;
    }

    /* =========================================
       3. KARTU LOGIN (GLASSMORPHISM)
       ========================================= */
    .card-login {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        z-index: 10; /* Di atas orb */
        padding: 40px 30px;
        opacity: 0;
        animation: floatUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .card-login:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.4);
    }

    /* Header Logo */
    .login-logo {
        background: linear-gradient(135deg, #667eea, #764ba2);
        width: 90px;
        height: 90px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: -80px auto 20px auto; /* Mengambang di atas kartu */
        box-shadow: 0 10px 25px rgba(118, 75, 162, 0.5);
        border: 4px solid #fff;
        transition: transform 0.3s ease;
    }
    .card-login:hover .login-logo {
        transform: rotate(10deg) scale(1.05);
    }
    .login-logo i {
        font-size: 40px;
        color: white;
    }

    /* =========================================
       4. FORM INPUT KUSTOM
       ========================================= */
    .custom-input-group {
        position: relative;
        margin-bottom: 1.5rem;
        opacity: 0;
        animation: floatUp 0.8s ease forwards;
    }
    .stagger-1 { animation-delay: 0.1s; }
    .stagger-2 { animation-delay: 0.2s; }
    .stagger-3 { animation-delay: 0.3s; }
    .stagger-4 { animation-delay: 0.4s; }

    .custom-input-group i.icon-left {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #764ba2;
        font-size: 22px;
        z-index: 10;
        transition: 0.3s;
    }
    
    .form-control-modern {
        width: 100%;
        padding: 15px 20px 15px 50px;
        border-radius: 12px;
        border: 2px solid rgba(118, 75, 162, 0.2);
        background: #f8f9fa;
        font-size: 1rem;
        color: #333;
        transition: all 0.3s ease;
    }
    .form-control-modern:focus {
        outline: none;
        border-color: #667eea;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
    }
    .custom-input-group:focus-within i.icon-left {
        color: #667eea;
    }

    /* Tombol Toggle Show/Hide Password */
    .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #999;
        z-index: 10;
        transition: color 0.3s;
    }
    .toggle-password:hover { color: #667eea; }

    /* =========================================
       5. TOMBOL LOGIN & FOOTER
       ========================================= */
    .btn-modern {
        background: linear-gradient(to right, #667eea, #764ba2, #667eea);
        background-size: 200% auto;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 14px 20px;
        font-size: 1.1rem;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
        width: 100%;
        transition: 0.5s;
        box-shadow: 0 8px 20px rgba(118, 75, 162, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .btn-modern:hover {
        background-position: right center;
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(118, 75, 162, 0.6);
        color: white;
    }
    .btn-modern:active { transform: translateY(1px); }

    /* Ingat Saya Checkbox */
    .custom-checkbox .custom-control-label::before {
        border-radius: 6px;
        border: 2px solid #764ba2;
    }
    .custom-checkbox .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #667eea;
        border-color: #667eea;
    }

    .footer-text {
        position: relative;
        z-index: 10;
        color: rgba(255, 255, 255, 0.8);
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    /* Error Messages */
    .invalid-text {
        color: #e3342f;
        font-size: 0.85rem;
        margin-top: 5px;
        margin-left: 5px;
        display: block;
    }
</style>

<div class="main-panel">
   <div class="bg-login-modern">
      
      <!-- Orb Cahaya Background -->
      <div class="orb orb-1"></div>
      <div class="orb orb-2"></div>

      <div class="container">
         <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-9 col-11">
               
               <div class="card-login">
                  
                  <!-- Logo Mengambang -->
                  <div class="login-logo">
                     <i class="material-icons">qr_code_scanner</i>
                  </div>

                  <div class="text-center mb-4 stagger-1" style="opacity: 0; animation: floatUp 0.8s ease forwards;">
                     <h3 class="font-weight-bold mb-1" style="color: #2c3e50; font-family: 'Roboto', sans-serif;">Absensi Digital</h3>
                     <p class="text-muted" style="font-size: 0.95rem;">Selamat datang! Silakan masuk ke akun Anda.</p>
                  </div>

                  <?= view('\App\Views\admin\_message_block') ?>
                  
                  <form action="<?= url_to('login') ?>" method="post">
                     <?= csrf_field() ?>
                     
                     <!-- Input Email/Username -->
                     <div class="custom-input-group stagger-2">
                        <i class="material-icons icon-left">person_outline</i>
                        <?php if ($config->validFields === ['email']): ?>
                           <input type="email" class="form-control-modern <?= session('errors.login') ? 'border-danger' : '' ?>" name="login" placeholder="<?= lang('Auth.email') ?>" autofocus required>
                        <?php else: ?>
                           <input type="text" class="form-control-modern <?= session('errors.login') ? 'border-danger' : '' ?>" name="login" placeholder="<?= lang('Auth.emailOrUsername') ?>" autofocus required>
                        <?php endif; ?>
                        
                        <?php if(session('errors.login')): ?>
                           <span class="invalid-text"><?= session('errors.login') ?></span>
                        <?php endif; ?>
                     </div>

                     <!-- Input Password dengan Toggle -->
                     <div class="custom-input-group stagger-3">
                        <i class="material-icons icon-left">lock_outline</i>
                        <input type="password" id="passwordField" name="password" class="form-control-modern <?= session('errors.password') ? 'border-danger' : '' ?>" placeholder="Password" required>
                        
                        <!-- Toggle Button -->
                        <i class="material-icons toggle-password" id="toggleIcon" onclick="togglePasswordVisibility()" title="Tampilkan Password">visibility_off</i>

                        <?php if(session('errors.password')): ?>
                           <span class="invalid-text"><?= session('errors.password') ?></span>
                        <?php endif; ?>
                     </div>

                     <!-- Baris Remember Me & Lupa Password -->
                     <div class="d-flex justify-content-between align-items-center mb-4 stagger-4">
                        <?php if ($config->allowRemembering): ?>
                           <div class="custom-control custom-checkbox">
                              <input type="checkbox" class="custom-control-input" id="rememberMe" name="remember" <?php if (old('remember')): ?> checked <?php endif ?>>
                              <label class="custom-control-label text-muted font-weight-bold" for="rememberMe" style="cursor: pointer; padding-top: 2px;">
                                 <?= lang('Auth.rememberMe') ?>
                              </label>
                           </div>
                        <?php endif; ?>

                        <?php if ($config->activeResetter): ?>
                           <a href="<?= url_to('forgot') ?>" class="text-decoration-none font-weight-bold" style="color: #667eea; font-size: 0.9rem; transition: 0.3s;" onmouseover="this.style.color='#764ba2'" onmouseout="this.style.color='#667eea'">
                              Lupa Password?
                           </a>
                        <?php endif; ?>
                     </div>

                     <!-- Tombol Login -->
                     <div class="mt-4 stagger-4" style="animation-delay: 0.5s;">
                        <button type="submit" class="btn-modern">
                           <?= lang('Auth.loginAction') ?>
                           <i class="material-icons">arrow_forward</i>
                        </button>
                     </div>
                  </form>
               </div>
               
               <!-- Teks Footer -->
               <div class="text-center mt-5 footer-text">
                  <p class="mb-0" style="font-size: 0.9rem; font-weight: 500;">
                     &copy; <?= date('Y') ?> <b>Absensi QR</b>. All rights reserved.
                  </p>
               </div>

            </div>
         </div>
      </div>
   </div>
</div>

<!-- Script untuk Show/Hide Password -->
<script>
   function togglePasswordVisibility() {
      const passwordField = document.getElementById("passwordField");
      const toggleIcon = document.getElementById("toggleIcon");
      
      if (passwordField.type === "password") {
         passwordField.type = "text";
         toggleIcon.textContent = "visibility";
         toggleIcon.style.color = "#667eea"; // Warna saat aktif
      } else {
         passwordField.type = "password";
         toggleIcon.textContent = "visibility_off";
         toggleIcon.style.color = "#999"; // Warna saat non-aktif
      }
   }
</script>

<?= $this->endSection(); ?>