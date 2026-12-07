<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!tokenFormValid()) {
        $pesanError = 'Form sudah kedaluwarsa. Silakan coba masuk lagi.';
    } else {
        require_once __DIR__ . '/../config/koneksi.php';

        $email = trim((string) filter_input(INPUT_POST, 'email'));
        $password = (string) filter_input(INPUT_POST, 'password');

        $stmt = $koneksi->prepare(
            'SELECT id, password_hash
             FROM admins
             WHERE email = ? AND is_active = 1
             LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['token_form'] = bin2hex(random_bytes(32));

            header('Location: dashboard.php');
            exit;
        }

        $pesanError = 'Email atau password salah, atau akun tidak aktif.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Halaman Login Admin KenalObat - Portal Administrator.">
  <title>Login Admin — KenalObat</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Project Stylesheets -->
  <link rel="stylesheet" href="<?= versioned_asset_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= kenalobat_url() ?>assets/css/animasi.css">

  <style>
    /* Custom Scoped Styles - KenalObat Admin Login UI */
    :root {
      --ko-primary: #14B8A6;
      --ko-deep-teal: #0F9E9A;
      --ko-navy: #142338;
      --ko-secondary: #64748B;
      --ko-border: #E2E8F0;
      --ko-bg: #FAFCFD;
      --ko-soft-teal: #E5F6F4;
      --ko-white: #FFFFFF;
      --ko-font-heading: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      --ko-font-body: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    body.admin-login-body {
      background-color: var(--ko-bg);
      color: var(--ko-navy);
      font-family: var(--ko-font-body);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      position: relative;
      margin: 0;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }

    /* Decorative blob clipping layer - prevents horizontal overflow */
    .blob-layer {
      position: fixed;
      inset: 0;
      overflow: hidden;
      pointer-events: none;
      z-index: 0;
    }

    /* Organic Background Blobs matching reference screenshot */
    .blob-top-center {
      position: absolute;
      display: block;
      top: -160px;
      left: 30%;
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(20, 184, 166, 0.08) 0%, rgba(14, 165, 198, 0.03) 55%, transparent 75%);
      border-radius: 50% 50% 60% 40% / 40% 60% 40% 60%;
      pointer-events: none;
      z-index: 0;
      filter: blur(50px);
    }

    .blob-bottom-right {
      position: absolute;
      display: block;
      bottom: -180px;
      right: -120px;
      width: 680px;
      height: 680px;
      background: radial-gradient(circle, rgba(15, 158, 154, 0.09) 0%, rgba(20, 184, 166, 0.02) 60%, transparent 80%);
      border-radius: 40% 60% 50% 50% / 50% 40% 60% 50%;
      pointer-events: none;
      z-index: 0;
      filter: blur(60px);
    }

    /* Header Nav */
    .admin-login-header {
      position: relative;
      z-index: 10;
      padding: 32px 0 12px;
    }

    .admin-brand {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
    }

    .admin-brand img {
      width: 42px;
      height: 42px;
      object-fit: contain;
    }

    .admin-brand .brand-text {
      font-family: var(--ko-font-heading);
      font-weight: 800;
      font-size: 1.5rem;
      letter-spacing: -0.03em;
      color: var(--ko-navy);
      line-height: 1;
    }

    .admin-brand .brand-text .highlight {
      color: var(--ko-deep-teal);
    }

    /* Container gutters - keeps Bootstrap row negative margins inside the viewport */
    .admin-login-body .page-shell {
      max-width: 1680px;
      padding-left: 28px;
      padding-right: 28px;
      margin-left: auto;
      margin-right: auto;
    }

    @media (min-width: 992px) {
      .admin-login-body .page-shell {
        padding-left: 48px;
        padding-right: 48px;
      }
    }

    @media (min-width: 1400px) {
      .admin-login-body .page-shell {
        padding-left: 128px;
        padding-right: 100px;
      }
    }

    @media (max-width: 767.98px) {
      .admin-login-body .page-shell {
        padding-left: 20px;
        padding-right: 20px;
      }
    }

    /* Main Container */
    .admin-login-main {
      position: relative;
      z-index: 1;
      flex: 1;
      display: flex;
      align-items: center;
      padding: 20px 0 60px;
    }

    /* Left Branding Section */
    .admin-badge {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 11px 20px;
      background-color: var(--ko-soft-teal);
      color: var(--ko-deep-teal);
      font-family: var(--ko-font-heading);
      font-weight: 700;
      font-size: 0.9375rem;
      border-radius: 50px;
      margin-bottom: 30px;
    }

    .admin-badge i {
      font-size: 1.05rem;
    }

    .admin-headline {
      font-family: var(--ko-font-heading);
      font-weight: 800;
      font-size: clamp(2.2rem, 3.4vw, 3.5rem);
      line-height: 1.13;
      letter-spacing: -0.035em;
      color: var(--ko-navy);
      margin-bottom: 24px;
    }

    .admin-headline .highlight-teal {
      color: var(--ko-primary);
    }

    .admin-description {
      color: var(--ko-secondary);
      font-size: 1.0625rem;
      line-height: 1.65;
      max-width: 520px;
      margin-bottom: 30px;
    }

    /* Illustration Container */
    .admin-illustration-wrap {
      position: relative;
      width: 100%;
      max-width: 520px;
      margin-top: 6px;
    }

    .admin-illustration {
      width: 100%;
      height: auto;
      max-height: 340px;
      object-fit: contain;
      filter: drop-shadow(0 14px 28px rgba(15, 158, 154, 0.07));
    }

    /* Floating Motion */
    @keyframes subtleFloat {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-8px);
      }
    }

    .animated-float {
      animation: subtleFloat 6s ease-in-out infinite;
    }

    /* Right Login Card */
    .admin-card-wrapper {
      max-width: 680px;
      margin-left: auto;
      margin-right: auto;
    }

    @media (min-width: 992px) {
      .admin-card-wrapper {
        margin-left: auto;
        margin-right: 0;
      }
    }

    .admin-card {
      background: var(--ko-white);
      border: 1px solid var(--ko-border);
      border-radius: 24px;
      padding: 50px 52px 56px;
      box-shadow: 0 24px 48px -18px rgba(20, 35, 56, 0.08), 0 2px 4px rgba(20, 35, 56, 0.02);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .admin-card-title {
      font-family: var(--ko-font-heading);
      font-weight: 800;
      font-size: 3rem;
      line-height: 1.05;
      letter-spacing: -0.04em;
      color: var(--ko-navy);
      margin-bottom: 10px;
    }

    .admin-card-subtitle {
      color: var(--ko-secondary);
      font-size: 1.125rem;
      line-height: 1.5;
      margin-bottom: 44px;
    }

    /* Form Fields */
    .form-group-custom {
      margin-bottom: 26px;
    }

    .form-label-custom {
      font-family: var(--ko-font-heading);
      font-weight: 700;
      font-size: 0.9375rem;
      color: var(--ko-navy);
      margin-bottom: 10px;
      display: block;
    }

    .input-icon-group {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon-group .input-icon-left {
      position: absolute;
      left: 16px;
      color: #94A3B8;
      font-size: 1.1rem;
      pointer-events: none;
      transition: color 0.2s ease;
    }

    .input-icon-group .form-control-custom {
      width: 100%;
      height: 64px;
      padding-left: 48px;
      padding-right: 16px;
      background-color: var(--ko-white);
      border: 1.5px solid var(--ko-border);
      border-radius: 12px;
      font-family: var(--ko-font-body);
      font-size: 1rem;
      color: var(--ko-navy);
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .input-icon-group.has-right-icon .form-control-custom {
      padding-right: 46px;
    }

    .input-icon-group .form-control-custom::placeholder {
      color: #94A3B8;
    }

    .input-icon-group .form-control-custom:focus {
      outline: none;
      border-color: var(--ko-primary);
      box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12);
    }

    .input-icon-group:focus-within .input-icon-left {
      color: var(--ko-primary);
    }

    .btn-toggle-password {
      position: absolute;
      right: 10px;
      background: transparent;
      border: none;
      color: #94A3B8;
      font-size: 1.15rem;
      padding: 6px 8px;
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: color 0.2s ease, background-color 0.2s ease;
    }

    .btn-toggle-password:hover {
      color: var(--ko-navy);
      background-color: #F1F5F9;
    }

    /* Submit Button */
    .btn-admin-submit {
      width: 100%;
      height: 68px;
      background-color: var(--ko-primary);
      color: var(--ko-white);
      font-family: var(--ko-font-heading);
      font-weight: 700;
      font-size: 1.0625rem;
      border: none;
      border-radius: 12px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      cursor: pointer;
      margin-top: 6px;
      box-shadow: 0 4px 14px rgba(20, 184, 166, 0.22);
      transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-admin-submit:hover {
      background-color: var(--ko-deep-teal);
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(15, 158, 154, 0.32);
      color: var(--ko-white);
    }

    .btn-admin-submit:active {
      transform: translateY(0);
      box-shadow: 0 2px 6px rgba(15, 158, 154, 0.2);
    }

    .btn-admin-submit:disabled {
      background-color: #94A3B8;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .btn-admin-submit i {
      font-size: 1.15rem;
    }

    /* Security Note Footer */
    .security-note-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-top: 28px;
    }

    .security-note-divider .line {
      flex: 1;
      height: 1px;
      background-color: var(--ko-border);
    }

    .security-note-content {
      display: flex;
      align-items: center;
      gap: 6px;
      color: #94A3B8;
      font-size: 0.82rem;
      font-weight: 600;
      white-space: nowrap;
    }

    .security-note-content i {
      color: var(--ko-primary);
      font-size: 0.95rem;
    }

    /* Status Alert */
    .auth-alert {
      border-radius: 10px;
      font-size: 0.875rem;
      padding: 12px 16px;
      margin-bottom: 20px;
      display: none;
    }

    /* Entrance Animations */
    .fade-in-entry, .fade-up-entry, .fade-right-entry {
      opacity: 1;
    }

    @media (prefers-reduced-motion: no-preference) {
      .fade-in-entry {
        animation: fadeInEntry 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
      }
      .fade-up-entry {
        animation: fadeUpEntry 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
      }
      .fade-right-entry {
        animation: fadeRightEntry 0.75s cubic-bezier(0.16, 1, 0.3, 1) both;
      }
    }

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }

    @keyframes fadeInEntry {
      to { opacity: 1; }
    }

    @keyframes fadeUpEntry {
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeRightEntry {
      to { opacity: 1; transform: translateX(0); }
    }

    /* Accessibility */
    @media (prefers-reduced-motion: reduce) {
      .fade-in-entry, .fade-up-entry, .fade-right-entry {
        animation: none !important;
        opacity: 1 !important;
        transform: none !important;
      }
      .animated-float {
        animation: none !important;
      }
      .btn-admin-submit, .admin-card {
        transition: none !important;
      }
    }

    /* Responsive */
    @media (max-width: 991.98px) {
      .admin-headline {
        font-size: 2.4rem;
      }
      .admin-illustration {
        max-height: 280px;
      }
      .admin-card {
        padding: 36px 30px;
      }
      .admin-card-wrapper {
        margin-left: auto;
        margin-right: auto;
        margin-top: 10px;
      }
    }

    @media (max-width: 767.98px) {
      .admin-login-header {
        padding: 20px 0 10px;
      }
      .admin-headline {
        font-size: 2rem;
      }
      .admin-description {
        font-size: 0.95rem;
        margin-bottom: 24px;
      }
      .admin-illustration-wrap {
        margin-bottom: 24px;
      }
      .admin-illustration {
        max-height: 220px;
      }
      .admin-card {
        padding: 30px 22px;
        border-radius: 18px;
      }
      .admin-card-title {
        font-size: 1.55rem;
      }
    }
  </style>
</head>

<body class="admin-login-body">
  <!-- Decorative Blobs -->
  <div class="blob-layer" aria-hidden="true">
    <span class="blob-top-center"></span>
    <span class="blob-bottom-right"></span>
  </div>

  <!-- Header Section with Logo; tanpa tombol hamburger pada halaman login -->
  <header class="site-header">
    <nav class="navbar navbar-expand-lg" aria-label="Header login admin">
      <div class="container-fluid page-shell">
        <a class="brand" href="<?= kenalobat_url() ?>index.php">
          <img src="<?= kenalobat_url() ?>assets/logo.png" alt="" width="42" height="42" />
          <span>Kenal<span>Obat</span></span>
        </a>
      </div>
    </nav>
  </header>

  <!-- Main Split Layout -->
  <main class="admin-login-main">
    <div class="container page-shell">
      <div class="row align-items-center g-4 g-lg-5">
        
        <!-- Left Section: Branding & Info -->
        <div class="col-lg-6 col-xl-6">
          <div class="pe-lg-2">
            
            <!-- Badge -->
            <div class="admin-badge fade-in-entry delay-1">
              <i class="bi bi-shield-check" aria-hidden="true"></i>
              <span>Portal Administrator</span>
            </div>

            <!-- Headline -->
            <h1 class="admin-headline fade-up-entry delay-2">
              Kelola Edukasi<br>
              Kesehatan dengan<br>
              <span class="highlight-teal">Lebih Mudah</span>
            </h1>

            <!-- Body Description -->
            <p class="admin-description fade-up-entry delay-3">
              Masuk ke ruang administrator untuk mengelola konten, data obat, dan informasi edukasi di KenalObat.
            </p>

            <!-- Medical Illustration -->
            <div class="admin-illustration-wrap fade-up-entry delay-4">
              <img src="<?= kenalobat_url() ?>assets/buukkuuu.png" alt="Ilustrasi Medis KenalObat" class="admin-illustration animated-float">
            </div>

          </div>
        </div>

        <!-- Right Section: Login Admin Card -->
        <div class="col-lg-6 col-xl-6">
          <div class="admin-card-wrapper fade-right-entry delay-3">
            <div class="admin-card">
              
              <!-- Card Header -->
              <h2 class="admin-card-title">Login Admin</h2>
              <p class="admin-card-subtitle">Masuk ke ruang pengelolaan konten KenalObat.</p>

              <!-- Alert Container for Feedback -->
                <?php if ($pesanError !== ''): ?>
                  <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
                  </div>
                <?php endif; ?>

              <!-- Form -->
             <form id="adminLoginForm" action="login.php" method="post" data-admin-submit>
              <input type="hidden" name="token_form" value="<?= $_SESSION['token_form'] ?>">
                
                <!-- Email Input -->
                <div class="form-group-custom">
                  <label for="adminEmail" class="form-label-custom">Email</label>
                  <div class="input-icon-group">
                    <i class="bi bi-envelope input-icon-left" aria-hidden="true"></i>
                   <input type="email" id="adminEmail" name="email" class="form-control-custom" placeholder="admin@kenalobat.id" required autocomplete="username">
                  </div>
                </div>

                <!-- Password Input -->
                <div class="form-group-custom">
                  <label for="adminPassword" class="form-label-custom">Password</label>
                  <div class="input-icon-group has-right-icon">
                    <i class="bi bi-lock input-icon-left" aria-hidden="true"></i>
                    <input type="password" id="adminPassword" name="password" class="form-control-custom" placeholder="Masukkan password" required autocomplete="current-password">
                    <button type="button" id="btnTogglePassword" class="btn-toggle-password" aria-label="Tampilkan password" title="Tampilkan password">
                      <i class="bi bi-eye" id="iconTogglePassword" aria-hidden="true"></i>
                    </button>
                  </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btnSubmitLogin" class="btn-admin-submit">
                  <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                  <span id="btnSubmitText">Masuk ke Dashboard</span>
                </button>
              </form>

              <!-- Administrator Security Note -->
              <div class="security-note-divider">
                <div class="line"></div>
                <div class="security-note-content">
                  <i class="bi bi-shield-check" aria-hidden="true"></i>
                  <span>Akses khusus administrator</span>
                </div>
                <div class="line"></div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="<?= kenalobat_url() ?>assets/js/admin.js" defer></script>
  <!-- Login Interaction & Authentication Script -->
  <script src="<?= versioned_asset_url('assets/js/script.js') ?>"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const togglePasswordBtn = document.getElementById('btnTogglePassword');
      const passwordInput = document.getElementById('adminPassword');
      const iconTogglePassword = document.getElementById('iconTogglePassword');
      const loginForm = document.getElementById('adminLoginForm');
      const submitBtn = document.getElementById('btnSubmitLogin');
      const submitText = document.getElementById('btnSubmitText');
      const authAlert = document.getElementById('authAlert');
      const authAlertMessage = document.getElementById('authAlertMessage');

      // 1. Password Visibility Toggle
      if (togglePasswordBtn && passwordInput && iconTogglePassword) {
        togglePasswordBtn.addEventListener('click', function () {
          const isPassword = passwordInput.getAttribute('type') === 'password';
          passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
          
          if (isPassword) {
            iconTogglePassword.classList.remove('bi-eye');
            iconTogglePassword.classList.add('bi-eye-slash');
          } else {
            iconTogglePassword.classList.remove('bi-eye-slash');
            iconTogglePassword.classList.add('bi-eye');
          }
        });
      }
    });
  </script>
  <!-- Data Architecture Scripts -->
  <script src="<?= kenalobat_url() ?>assets/js/config/config.js"></script>
  <script src="<?= kenalobat_url() ?>data/mockData.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/repositories/dataRepository.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/services/apiService.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/components/uiComponents.js"></script>
  <script src="<?= kenalobat_url() ?>assets/js/app.js"></script>
</body>
</html>
