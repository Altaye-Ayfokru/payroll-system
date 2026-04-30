<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="base-url" content="<?= BASE_URL ?>">
<meta name="csrf-token" content="<?= csrfToken() ?>">
<title><?= e($pageTitle ?? 'Dashboard') ?> — PayrollPro</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/dashboard.css') ?>">
<link rel="stylesheet" href="<?= asset('css/forms.css') ?>">
<link rel="stylesheet" href="<?= asset('css/components.css') ?>">
<style>
.sidebar{background:linear-gradient(180deg,#0f172a 0%,#1e293b 100%)}
.nav-item{display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border-radius:10px;color:#94a3b8;font-size:.875rem;font-weight:500;text-decoration:none;transition:all .2s;margin:.1rem .75rem}
.nav-item i{width:20px;text-align:center;flex-shrink:0;font-size:1rem}
.nav-item span{flex:1;white-space:nowrap;overflow:hidden}
.nav-item:hover{color:#f1f5f9;background:rgba(255,255,255,.07)}
.nav-item.active{color:#fff;background:rgba(99,102,241,.18);border-left:3px solid #6366f1;padding-left:calc(.875rem - 3px)}
.nav-item.active i{color:#a5b4fc}
.nav-item-danger:hover{color:#fca5a5;background:rgba(239,68,68,.12)}
.nav-section-label{font-size:.65rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(148,163,184,.5);padding:1.1rem 1.5rem .35rem}
.sidebar-brand{display:flex;align-items:center;gap:.875rem;padding:1.25rem 1.5rem;border-bottom:1px solid rgba(255,255,255,.06)}
.brand-icon{width:40px;height:40px;border-radius:12px;flex-shrink:0;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;box-shadow:0 4px 12px rgba(99,102,241,.4)}
.brand-name{display:block;font-size:1rem;font-weight:700;color:#f1f5f9}
.brand-tagline{display:block;font-size:.68rem;color:#64748b}
.sidebar-toggle-btn{margin-left:auto;background:none;border:none;color:#64748b;cursor:pointer;font-size:1rem;padding:4px;border-radius:6px}
.sidebar-toggle-btn:hover{color:#f1f5f9}
.sidebar-user{display:flex;align-items:center;gap:.75rem;padding:.875rem 1.25rem;margin:.75rem;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.07)}
.sidebar-avatar{width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid rgba(99,102,241,.5);flex-shrink:0}
.sidebar-user-name{display:block;font-size:.85rem;font-weight:600;color:#f1f5f9}
.sidebar-user-role{display:inline-flex;align-items:center;gap:4px;font-size:.68rem;font-weight:600;padding:1px 8px;border-radius:20px;margin-top:2px}
.badge-role-admin{background:rgba(99,102,241,.25);color:#a5b4fc}
.badge-role-hr{background:rgba(139,92,246,.25);color:#c4b5fd}
.badge-role-employee{background:rgba(16,185,129,.25);color:#6ee7b7}
.sidebar-nav{flex:1;overflow-y:auto;padding:.5rem 0}
.sidebar-nav::-webkit-scrollbar{width:3px}
.sidebar-nav::-webkit-scrollbar-thumb{background:rgba(255,255,255,.1);border-radius:4px}
.topbar{position:sticky;top:0;z-index:400;height:64px;background:rgba(255,255,255,.97);backdrop-filter:blur(12px);border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;padding:0 1.5rem;box-shadow:0 1px 3px rgba(0,0,0,.06)}
.topbar-left{display:flex;align-items:center;gap:1rem}
.topbar-menu-btn{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#64748b;background:transparent;border:1px solid transparent;cursor:pointer;transition:all .2s;font-size:1.1rem}
.topbar-menu-btn:hover{background:#f1f5f9;border-color:#e2e8f0;color:#0f172a}
.topbar-breadcrumb{display:flex;align-items:center;gap:.375rem;font-size:.875rem}
.breadcrumb-icon{color:#94a3b8}
.breadcrumb-sep{color:#cbd5e1}
.breadcrumb-page{font-weight:700;color:#0f172a}
.topbar-right{display:flex;align-items:center;gap:.5rem}
.topbar-date{display:flex;align-items:center;gap:.5rem;padding:.375rem .875rem;border-radius:20px;background:#f1f5f9;border:1px solid #e2e8f0;font-size:.8rem;color:#64748b;font-weight:500;white-space:nowrap}
.topbar-date i{color:#6366f1}
.topbar-icon-btn{position:relative;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#64748b;background:transparent;border:1px solid transparent;cursor:pointer;transition:all .2s;font-size:1.1rem}
.topbar-icon-btn:hover{background:#f1f5f9;border-color:#e2e8f0;color:#0f172a}
.notif-badge{position:absolute;top:6px;right:6px;min-width:16px;height:16px;padding:0 4px;border-radius:8px;background:#ef4444;color:#fff;font-size:.6rem;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid #fff;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.1)}}
.notif-wrapper,.profile-wrapper{position:relative}
.notif-dropdown,.profile-dropdown{position:absolute;top:calc(100% + 8px);right:0;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 20px 40px rgba(0,0,0,.12);z-index:500;display:none;animation:dropIn .2s ease}
.notif-dropdown.open,.profile-dropdown.open{display:block}
@keyframes dropIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.notif-dropdown{width:340px}
.notif-header{display:flex;align-items:center;justify-content:space-between;padding:.875rem 1.125rem;border-bottom:1px solid #f1f5f9;font-weight:700;font-size:.875rem}
.notif-mark-all{background:none;border:none;cursor:pointer;color:#6366f1;font-size:.75rem;font-weight:600}
.notif-list{max-height:300px;overflow-y:auto}
.notif-item{display:flex;gap:.75rem;padding:.875rem 1.125rem;border-bottom:1px solid #f8fafc;cursor:pointer;transition:background .15s}
.notif-item:hover{background:#f8fafc}
.notif-item.unread{background:#f0f4ff}
.notif-item-icon{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0}
.notif-icon-payroll{background:#e0e7ff;color:#6366f1}
.notif-icon-success{background:#d1fae5;color:#10b981}
.notif-icon-warning{background:#fef3c7;color:#f59e0b}
.notif-icon-info{background:#dbeafe;color:#3b82f6}
.notif-item-msg{font-size:.8rem;color:#0f172a;line-height:1.4}
.notif-item-time{font-size:.7rem;color:#94a3b8;margin-top:2px}
.notif-empty{padding:24px;text-align:center;color:#94a3b8;font-size:.85rem}
.notif-empty i{display:block;font-size:1.5rem;margin-bottom:6px;color:#10b981}
.topbar-profile-btn{display:flex;align-items:center;gap:.625rem;padding:.375rem .75rem .375rem .375rem;border-radius:20px;border:1px solid #e2e8f0;background:transparent;cursor:pointer;transition:all .2s}
.topbar-profile-btn:hover{background:#f1f5f9;border-color:#cbd5e1}
.topbar-avatar{width:30px;height:30px;border-radius:50%;object-fit:cover;border:2px solid #a5b4fc}
.topbar-user-info{display:flex;flex-direction:column}
.topbar-username{font-size:.82rem;font-weight:700;color:#0f172a;white-space:nowrap}
.topbar-userrole{font-size:.68rem;color:#64748b}
.topbar-chevron{color:#94a3b8;font-size:.75rem;transition:transform .2s}
.profile-dropdown{width:220px;padding:.5rem}
.profile-dropdown-header{display:flex;align-items:center;gap:.75rem;padding:.875rem 1rem;background:linear-gradient(135deg,#f0f4ff,#faf5ff);border-radius:10px;margin-bottom:.375rem}
.profile-dropdown a{display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border-radius:8px;font-size:.85rem;color:#374151;transition:background .15s}
.profile-dropdown a:hover{background:#f1f5f9}
.profile-dropdown a i{width:16px;color:#64748b}
.profile-dropdown a.text-danger{color:#ef4444}
.profile-dropdown a.text-danger:hover{background:#fef2f2}
.dropdown-divider{height:1px;background:#f1f5f9;margin:.375rem 0}
.flash-message{display:flex;align-items:center;gap:.75rem;padding:.875rem 1.25rem;margin:0 1.5rem .5rem;border-radius:10px;font-size:.875rem;font-weight:500;animation:slideDown .3s ease}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.flash-success{background:#d1fae5;color:#065f46;border-left:4px solid #10b981}
.flash-error{background:#fee2e2;color:#991b1b;border-left:4px solid #ef4444}
.flash-warning{background:#fef3c7;color:#92400e;border-left:4px solid #f59e0b}
.flash-info{background:#dbeafe;color:#1e40af;border-left:4px solid #3b82f6}
.flash-close{margin-left:auto;background:none;border:none;cursor:pointer;opacity:.6;font-size:.9rem}
.main-wrapper{margin-left:260px;min-height:100vh;display:flex;flex-direction:column;transition:margin-left .3s ease;background:#f8fafc}
.page-content{flex:1;padding:1.75rem}
@media(max-width:1024px){
  .sidebar{transform:translateX(-100%);transition:transform .3s ease;z-index:500}
  .sidebar.open{transform:translateX(0)}
  .main-wrapper{margin-left:0}
  .topbar-date{display:none}
}
@media(max-width:768px){
  .page-content{padding:1rem}
  .topbar-username,.topbar-userrole{display:none}
}
</style>
</head>
<body>
<?php if (!empty($_SESSION['user_id'])): ?>
<div id="sidebarOverlay" onclick="closeSidebar()" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:499;backdrop-filter:blur(2px)"></div>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fas fa-coins"></i></div>
    <div><span class="brand-name">PayrollPro</span><span class="brand-tagline">HR &amp; Payroll Suite</span></div>
    <button class="sidebar-toggle-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>
  </div>
  <div class="sidebar-user">
    <img src="<?= !empty($_SESSION['user']['avatar']) ? url($_SESSION['user']['avatar']) : asset('images/default-avatar.svg') ?>" alt="Avatar" class="sidebar-avatar">
    <div>
      <span class="sidebar-user-name"><?= e($_SESSION['user_name'] ?? 'User') ?></span>
      <span class="sidebar-user-role badge-role-<?= e($_SESSION['user_role'] ?? 'employee') ?>">
        <i class="fas fa-<?= $_SESSION['user_role']==='admin'?'shield-alt':($_SESSION['user_role']==='hr'?'user-tie':'user') ?>"></i>
        <?= ucfirst($_SESSION['user_role'] ?? 'employee') ?>
      </span>
    </div>
  </div>
  <nav class="sidebar-nav">
    <?php $uri = $_SERVER['REQUEST_URI'] ?? ''; ?>
    <div class="nav-section-label">Main</div>
    <a href="<?= url('dashboard') ?>" class="nav-item <?= str_contains($uri,'dashboard')?'active':'' ?>"><i class="fas fa-th-large"></i><span>Dashboard</span></a>
    <?php if (isHR()): ?>
    <div class="nav-section-label">HR Management</div>
    <a href="<?= url('employees') ?>" class="nav-item <?= str_contains($uri,'employees')?'active':'' ?>"><i class="fas fa-users"></i><span>Employees</span></a>
    <a href="<?= url('payroll') ?>" class="nav-item <?= str_contains($uri,'payroll')?'active':'' ?>"><i class="fas fa-money-bill-wave"></i><span>Payroll</span></a>
    <a href="<?= url('attendance') ?>" class="nav-item <?= str_contains($uri,'attendance')?'active':'' ?>"><i class="fas fa-clock"></i><span>Attendance</span></a>
    <a href="<?= url('leaves/approvals') ?>" class="nav-item <?= str_contains($uri,'leaves')?'active':'' ?>"><i class="fas fa-calendar-check"></i><span>Leave Approvals</span></a>
    <a href="<?= url('reports') ?>" class="nav-item <?= str_contains($uri,'reports')?'active':'' ?>"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
    <?php endif; ?>
    <?php if ($_SESSION['user_role']==='employee'): ?>
    <div class="nav-section-label">My Workspace</div>
    <a href="<?= url('attendance') ?>" class="nav-item <?= str_contains($uri,'attendance')?'active':'' ?>"><i class="fas fa-clock"></i><span>My Attendance</span></a>
    <a href="<?= url('leaves') ?>" class="nav-item <?= str_contains($uri,'leaves')?'active':'' ?>"><i class="fas fa-calendar-alt"></i><span>My Leaves</span></a>
    <a href="<?= url('payroll/history') ?>" class="nav-item <?= str_contains($uri,'payroll')?'active':'' ?>"><i class="fas fa-file-invoice-dollar"></i><span>My Payslips</span></a>
    <?php endif; ?>
    <?php if (isAdmin()): ?>
    <div class="nav-section-label">Administration</div>
    <a href="<?= url('users') ?>" class="nav-item <?= str_contains($uri,'/users')?'active':'' ?>"><i class="fas fa-user-shield"></i><span>Users &amp; Roles</span></a>
    <a href="<?= url('settings') ?>" class="nav-item <?= str_contains($uri,'settings')?'active':'' ?>"><i class="fas fa-cog"></i><span>Settings</span></a>
    <?php endif; ?>
    <div class="nav-section-label">Account</div>
    <a href="<?= url('profile') ?>" class="nav-item <?= str_contains($uri,'profile')?'active':'' ?>"><i class="fas fa-user-circle"></i><span>My Profile</span></a>
    <a href="<?= url('auth/logout') ?>" class="nav-item nav-item-danger"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
  </nav>
</aside>
<div class="main-wrapper" id="mainWrapper">
  <header class="topbar">
    <div class="topbar-left">
      <button class="topbar-menu-btn" id="topbarMenuBtn"><i class="fas fa-bars"></i></button>
      <div class="topbar-breadcrumb">
        <span class="breadcrumb-icon"><i class="fas fa-home"></i></span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-page"><?= e($pageTitle ?? 'Dashboard') ?></span>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date"><i class="fas fa-calendar-day"></i><span><?= date('D, M d Y') ?></span></div>
      <div class="notif-wrapper" id="notifWrapper">
        <button class="topbar-icon-btn" id="notifBtn">
          <i class="fas fa-bell"></i>
          <span class="notif-badge" id="notifBadge" style="display:none">0</span>
        </button>
        <div class="notif-dropdown" id="notifDropdown">
          <div class="notif-header">
            <span><i class="fas fa-bell" style="color:#6366f1;margin-right:6px"></i>Notifications</span>
            <button class="notif-mark-all" id="markAllRead">Mark all read</button>
          </div>
          <div class="notif-list" id="notifList">
            <div class="notif-empty"><i class="fas fa-check-circle"></i><span>All caught up!</span></div>
          </div>
        </div>
      </div>
      <div class="profile-wrapper" id="profileWrapper">
        <button class="topbar-profile-btn" id="profileBtn">
          <img src="<?= !empty($_SESSION['user']['avatar']) ? url($_SESSION['user']['avatar']) : asset('images/default-avatar.svg') ?>" alt="Avatar" class="topbar-avatar">
          <div class="topbar-user-info">
            <span class="topbar-username"><?= e($_SESSION['user_name'] ?? '') ?></span>
            <span class="topbar-userrole"><?= ucfirst($_SESSION['user_role'] ?? '') ?></span>
          </div>
          <i class="fas fa-chevron-down topbar-chevron"></i>
        </button>
        <div class="profile-dropdown" id="profileDropdown">
          <div class="profile-dropdown-header">
            <img src="<?= !empty($_SESSION['user']['avatar']) ? url($_SESSION['user']['avatar']) : asset('images/default-avatar.svg') ?>" alt="" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid #a5b4fc">
            <div>
              <div style="font-weight:700;font-size:.875rem;color:#0f172a"><?= e($_SESSION['user_name'] ?? '') ?></div>
              <div style="font-size:.72rem;color:#64748b"><?= e($_SESSION['user']['email'] ?? '') ?></div>
            </div>
          </div>
          <div class="dropdown-divider"></div>
          <a href="<?= url('profile') ?>"><i class="fas fa-user-circle"></i> My Profile</a>
          <?php if (isAdmin()): ?><a href="<?= url('settings') ?>"><i class="fas fa-cog"></i> Settings</a><?php endif; ?>
          <div class="dropdown-divider"></div>
          <a href="<?= url('auth/logout') ?>" class="text-danger"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
        </div>
      </div>
    </div>
  </header>
  <?php
  $flash = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);
  if ($flash):
  ?>
  <div class="flash-message flash-<?= e($flash['type']) ?>" id="flashMsg">
    <i class="fas fa-<?= $flash['type']==='success'?'check-circle':($flash['type']==='error'?'exclamation-circle':'info-circle') ?>"></i>
    <span><?= e($flash['message']) ?></span>
    <button class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
  </div>
  <?php endif; ?>
  <main class="page-content">
<?php endif; ?>

