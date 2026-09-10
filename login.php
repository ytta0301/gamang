<?php
declare(strict_types=1);

require __DIR__ . '/koneksi.php';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
  header('Location: index.php');
    exit;
}

// Kalau sudah login, langsung lempar ke halaman admin.
if (!empty($_SESSION['admin'])) {
    header('Location: input.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $query = $koneksi->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
        $query->execute(['email' => $email]);
        $admin = $query->fetch();

        if ($admin && password_verify($password, (string) ($admin['password'] ?? ''))) {
            unset($admin['password']);
            session_regenerate_id(true);
            $_SESSION['admin'] = $admin;
            header('Location: input.php');
            exit;
        }

        $error = 'Email atau password salah.';
    }
}
?>
<!doctype html>
<html lang="en"><head>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://api.fontshare.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap">
<link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=switzer@400,500,700&display=swap">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ledgerline Admin — Secure Sign In</title>

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}
html,body{width:100%;min-height:100vh;overflow-x:hidden;max-width:100%;}
body{font-family:var(--gesso-font-body),sans-serif;color:var(--gesso-fg);background:var(--gesso-canvas);line-height:1.4;}
img,svg{display:block;max-width:100%;}
button{font:inherit;color:inherit;background:none;border:none;cursor:pointer;}
a{color:inherit;text-decoration:none;}
h1{text-wrap:balance}
p{text-wrap:pretty}

:root{
  --gesso-canvas:#0A0A0A;
  --gesso-surface:#3f4d80;
  --gesso-surface-elevated:#4b5888;
  --gesso-surface-recessed:#0a0a0a;
  --gesso-fg:#FFFFFF;
  --gesso-fg-muted:#8A8A8E;
  --gesso-accent:#3D5AFE;
  --gesso-accent-2:#7745f4;
  --gesso-on-accent:#FFFFFF;
  --gesso-font-display:"Space Grotesk", system-ui, -apple-system, sans-serif;
  --gesso-font-body:"Switzer", system-ui, -apple-system, sans-serif;
  --gesso-radius-sm:8px; --gesso-radius-md:16px; --gesso-radius-lg:24px; --gesso-radius-full:9999px;
  --gesso-duration-fast:150ms; --gesso-easing-default:ease-out;
}

html,body{width:100%;min-height:100%;overflow-x:hidden;}
body{
  padding-inline:clamp(20px,5vw,64px);
}

.shell{
  min-height:calc(100vh - 80px);
  display:flex; align-items:center; justify-content:center;
  padding-block:48px;
}

.auth-card{
  width:100%; max-width:420px;
  background:var(--gesso-surface-elevated);
  border-radius:var(--gesso-radius-lg);
  padding:clamp(32px,6vw,48px);
  display:flex; flex-direction:column; gap:32px;
}

.card-head{
  display:flex; flex-direction:column; align-items:center; gap:16px; text-align:center;
}
.lock-badge{
  width:56px; height:56px; border-radius:var(--gesso-radius-full);
  background:var(--gesso-accent);
  display:flex; align-items:center; justify-content:center;
}
.lock-badge svg{color:var(--gesso-on-accent); width:24px; height:24px;}
.card-title{
  font-family:var(--gesso-font-display);
  font-size:26px; line-height:30px; font-weight:700;
  color:var(--gesso-fg);
}

.field-group{
  display:flex; flex-direction:column; gap:20px;
}
.field{
  display:flex; flex-direction:column; gap:8px;
}
.field label{
  font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:0.06em;
  color:var(--gesso-fg-muted);
}
.field-well{
  display:flex; align-items:center; gap:12px;
  background:var(--gesso-surface-recessed);
  border-radius:var(--gesso-radius-md);
  padding:0 16px;
  height:48px;
  transition:box-shadow var(--gesso-duration-fast) var(--gesso-easing-default);
}
.field-well svg{color:var(--gesso-fg-muted); flex-shrink:0; width:16px; height:16px;}
.field-well input{
  background:transparent; border:none; outline:none; flex:1;
  color:var(--gesso-fg); font-family:var(--gesso-font-body);
  font-size:15px; height:100%;
}
.field-well input::placeholder{color:var(--gesso-fg-muted); opacity:0.7;}
.field-well:focus-within{
  box-shadow:0 0 0 2px var(--gesso-accent);
}

.btn-primary{
  width:100%; height:52px;
  background:var(--gesso-accent); color:var(--gesso-on-accent);
  border:none; border-radius:var(--gesso-radius-md);
  font-family:var(--gesso-font-body);
  font-size:15px; font-weight:600;
  display:flex; align-items:center; justify-content:center; gap:12px;
  cursor:pointer;
  transition:background-color var(--gesso-duration-fast) var(--gesso-easing-default), transform 80ms var(--gesso-easing-default);
}
.btn-primary svg{width:16px; height:16px;}
.btn-primary:hover{background:color-mix(in oklch, var(--gesso-accent) 88%, black);}
.btn-primary:active{transform:translateY(1px) scale(0.98);}
.btn-primary:focus-visible{outline:2px solid var(--gesso-fg); outline-offset:2px;}

@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{animation-duration:0.01ms !important; animation-iteration-count:1 !important; transition-duration:0.01ms !important;}
}

@media (max-width:640px){
  .auth-card{padding:28px 20px;}
}
</style>
</head>
<body>

<main class="shell">

  <section class="auth-card">

    <div class="card-head">
      <div class="lock-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      </div>
      <h1 class="card-title">admin area</h1>

    </div>

    <form class="field-group" method="post" action="login.php">
		<?php if ($error !== ''): ?>
		  <p style="color:#ff9b9b;font-size:13px;text-align:center;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
		<?php endif; ?>
      <div class="field">
        <label for="email">Email</label>
        <div class="field-well">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 7l-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect width="20" height="16" x="2" y="4" rx="2"/></svg>
          <input id="email" name="email" type="email" placeholder="you@company.com" autocomplete="email" required />
        </div>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="field-well">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15.5 7.5l2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L19 4m2-2l-9.6 9.6"/><circle cx="7.5" cy="15.5" r="5.5"/></svg>
          <input id="password" name="password" type="password" placeholder="••••••••••" autocomplete="current-password" required />
        </div>
      </div>

      <button type="submit" class="btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Sign In
      </button>

    </form>

  </section>

</main>

</body></html>