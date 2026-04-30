<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — PayrollPro</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ── Reset ── */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;overflow:hidden}
body{font-family:'Inter',sans-serif;display:flex;height:100vh}

/* ── Left panel ── */
.auth-left{
  flex:1;min-width:0;
  background:linear-gradient(135deg,#1e1b4b 0%,#312e81 35%,#4f46e5 65%,#7c3aed 100%);
  display:flex;flex-direction:column;justify-content:center;align-items:center;
  padding:48px 40px;position:relative;overflow:hidden;
}
.blob{position:absolute;border-radius:50%;filter:blur(80px);opacity:.25;animation:float 8s ease-in-out infinite;pointer-events:none}
.blob-1{width:380px;height:380px;background:#818cf8;top:-80px;right:-80px}
.blob-2{width:280px;height:280px;background:#a78bfa;bottom:-40px;left:-40px;animation-delay:3s}
.blob-3{width:180px;height:180px;background:#c4b5fd;top:45%;left:25%;animation-delay:5s}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-24px)}}

.auth-left-inner{position:relative;z-index:1;text-align:center;color:#fff;max-width:400px;width:100%}
.brand-icon{width:76px;height:76px;background:rgba(255,255,255,.15);backdrop-filter:blur(12px);border-radius:22px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;border:1px solid rgba(255,255,255,.2);box-shadow:0 8px 32px rgba(0,0,0,.25)}
.brand-icon i{font-size:1.9rem;color:#fff}
.auth-left h1{font-size:2.2rem;font-weight:900;line-height:1.2;margin-bottom:10px}
.auth-left h1 em{font-style:normal;background:linear-gradient(135deg,#a5b4fc,#e879f9);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.auth-left p{font-size:.95rem;opacity:.78;line-height:1.7;margin-bottom:36px}
.features{display:flex;flex-direction:column;gap:12px;text-align:left}
.feat{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.07);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:11px 15px;transition:background .2s}
.feat:hover{background:rgba(255,255,255,.12)}
.feat-icon{width:34px;height:34px;border-radius:9px;background:rgba(255,255,255,.14);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.feat-icon i{font-size:.85rem;color:#a5b4fc}
.feat span{font-size:.84rem;opacity:.88;font-weight:500}

/* ── Right panel ── */
.auth-right{
  width:500px;flex-shrink:0;
  background:#fff;
  display:flex;flex-direction:column;
  overflow-y:auto;
  padding:0;
}
.auth-right-inner{
  padding:44px 48px;
  display:flex;flex-direction:column;
  min-height:100%;
  justify-content:center;
}
.auth-heading{margin-bottom:30px}
.auth-heading h2{font-size:1.75rem;font-weight:800;color:#0f172a;margin-bottom:5px;letter-spacing:-.02em}
.auth-heading p{color:#64748b;font-size:.88rem}

/* Demo box */
.demo-box{background:linear-gradient(135deg,#f0f4ff 0%,#faf5ff 100%);border:1px solid #ddd6fe;border-radius:12px;padding:14px 16px;margin-bottom:26px}
.demo-title{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#6366f1;margin-bottom:10px;display:flex;align-items:center;gap:6px}
.demo-row{display:flex;align-items:center;justify-content:space-between;padding:5px 0;border-bottom:1px solid rgba(99,102,241,.1)}
.demo-row:last-child{border-bottom:none}
.demo-role{font-size:.77rem;font-weight:600;color:#374151;display:flex;align-items:center;gap:5px}
.demo-btn{font-size:.75rem;color:#6366f1;font-family:monospace;background:#e0e7ff;padding:3px 9px;border-radius:5px;cursor:pointer;border:none;transition:all .15s;white-space:nowrap}
.demo-btn:hover{background:#c7d2fe;transform:scale(1.02)}

/* Alerts */
.alert-err{background:#fef2f2;border:1.5px solid #fecaca;border-radius:10px;padding:11px 15px;margin-bottom:18px;display:flex;align-items:center;gap:9px;font-size:.84rem;color:#dc2626;font-weight:500}
.alert-ok{background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:10px;padding:11px 15px;margin-bottom:18px;display:flex;align-items:center;gap:9px;font-size:.84rem;color:#16a34a;font-weight:500}

/* Form */
.fgroup{margin-bottom:18px}
.flabel{display:block;font-size:.81rem;font-weight:600;color:#374151;margin-bottom:6px}
.finput-wrap{position:relative}
.finput-wrap .fi-left{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.88rem;pointer-events:none;z-index:1}
.finput-wrap input{
  width:100%;padding:11px 13px 11px 40px;
  border:1.5px solid #e2e8f0;border-radius:10px;
  font-size:.88rem;font-family:inherit;color:#0f172a;
  background:#fff;transition:border-color .2s,box-shadow .2s;outline:none;
}
.finput-wrap input:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.12)}
.finput-wrap input::placeholder{color:#cbd5e1}
.toggle-eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;font-size:.88rem;padding:4px;transition:color .15s;z-index:1}
.toggle-eye:hover{color:#6366f1}

/* Sign in button */
.btn-login{
  width:100%;padding:13px;margin-top:6px;
  background:linear-gradient(135deg,#6366f1 0%,#8b5cf6 100%);
  color:#fff;border:none;border-radius:10px;
  font-size:.93rem;font-weight:700;font-family:inherit;
  cursor:pointer;transition:all .2s;
  display:flex;align-items:center;justify-content:center;gap:8px;
  box-shadow:0 4px 14px rgba(99,102,241,.3);
}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(99,102,241,.45)}
.btn-login:active{transform:translateY(0);box-shadow:0 2px 8px rgba(99,102,241,.3)}
.btn-login:disabled{opacity:.7;cursor:not-allowed;transform:none}

/* Footer */
.auth-foot{text-align:center;margin-top:22px;font-size:.84rem;color:#64748b}
.auth-foot a{color:#6366f1;font-weight:600;text-decoration:none}
.auth-foot a:hover{text-decoration:underline}

/* Responsive */
@media(max-width:860px){
  .auth-left{display:none}
  .auth-right{width:100%}
  .auth-right-inner{padding:36px 28px;justify-content:flex-start;padding-top:60px}
}
@media(max-height:680px){
  .auth-right-inner{padding:28px 48px;justify-content:flex-start}
  .auth-heading{margin-bottom:20px}
  .demo-box{margin-bottom:18px;padding:10px 14px}
  .fgroup{margin-bottom:14px}
}
</style>
</head>
<body>

<!-- ═══ LEFT PANEL ═══ -->
<div class="auth-left">
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>
  <div class="auth-left-inner">
    <div class="brand-icon"><i class="fas fa-coins"></i></div>
    <h1>Welcome to <em>PayrollPro</em></h1>
    <p>The complete HR &amp; Payroll management platform for modern businesses. Manage employees, process payroll, and track attendance — all in one place.</p>
    <div class="features">
      <div class="feat">
        <div class="feat-icon"><i class="fas fa-users"></i></div>
        <span>Employee Management &amp; Profiles</span>
      </div>
      <div class="feat">
        <div class="feat-icon"><i class="fas fa-money-bill-wave"></i></div>
        <span>Automated Payroll Processing</span>
      </div>
      <div class="feat">
        <div class="feat-icon"><i class="fas fa-clock"></i></div>
        <span>Attendance &amp; Leave Tracking</span>
      </div>
      <div class="feat">
        <div class="feat-icon"><i class="fas fa-chart-bar"></i></div>
        <span>Reports &amp; Analytics Dashboard</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══ RIGHT PANEL ═══ -->
<div class="auth-right">
  <div class="auth-right-inner">

    <div class="auth-heading">
      <h2>Sign in to your account</h2>
      <p>Enter your credentials to access the dashboard</p>
    </div>

    <!-- Demo credentials -->
    <div class="demo-box">
      <div class="demo-title"><i class="fas fa-key"></i> Demo Credentials — click to fill</div>
      <div class="demo-row">
        <span class="demo-role"><i class="fas fa-shield-alt" style="color:#6366f1"></i> Admin</span>
        <button class="demo-btn" onclick="fill('admin@payrollpro.com','Admin123')">admin@payrollpro.com / Admin123</button>
      </div>
      <div class="demo-row">
        <span class="demo-role"><i class="fas fa-user-tie" style="color:#8b5cf6"></i> HR</span>
        <button class="demo-btn" onclick="fill('hr@payrollpro.com','Hr1234')">hr@payrollpro.com / Hr1234</button>
      </div>
      <div class="demo-row">
        <span class="demo-role"><i class="fas fa-user" style="color:#10b981"></i> Employee</span>
        <button class="demo-btn" onclick="fill('john@payrollpro.com','John123')">john@payrollpro.com / John123</button>
      </div>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert-err"><i class="fas fa-exclamation-circle"></i><?= e($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
    <div class="alert-ok"><i class="fas fa-check-circle"></i><?= e($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= url('auth/login') ?>" id="loginForm" autocomplete="on">
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

      <div class="fgroup">
        <label class="flabel" for="email">Email Address</label>
        <div class="finput-wrap">
          <i class="fas fa-envelope fi-left"></i>
          <input type="email" id="email" name="email"
                 placeholder="you@example.com"
                 value="<?= e($_POST['email'] ?? '') ?>"
                 required autofocus autocomplete="email">
        </div>
      </div>

      <div class="fgroup">
        <label class="flabel" for="password">Password</label>
        <div class="finput-wrap">
          <i class="fas fa-lock fi-left"></i>
          <input type="password" id="password" name="password"
                 placeholder="Enter your password"
                 required autocomplete="current-password">
          <button type="button" class="toggle-eye" onclick="togglePwd()" title="Show/hide password">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <div class="auth-foot">
      Don't have an account? <a href="<?= url('auth/register') ?>">Create one</a>
    </div>

  </div><!-- /auth-right-inner -->
</div><!-- /auth-right -->

<script>
function fill(email, pwd) {
  document.getElementById('email').value = email;
  document.getElementById('password').value = pwd;
  document.getElementById('email').focus();
}
function togglePwd() {
  const inp = document.getElementById('password');
  const ico = document.getElementById('eyeIcon');
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.className = 'fas fa-eye-slash';
  } else {
    inp.type = 'password';
    ico.className = 'fas fa-eye';
  }
}
document.getElementById('loginForm').addEventListener('submit', function() {
  const btn = document.getElementById('loginBtn');
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
});
</script>
</body>
</html>
