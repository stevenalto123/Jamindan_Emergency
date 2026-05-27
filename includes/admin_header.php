<?php
// includes/admin_header.php
// Call after requireAdmin() is already set
$page = $page ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Admin') ?> – Jamindan Emergency Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --red:#e52222; --red2:#b91212;
            --dark:#0c0f1e; --dark2:#111425;
            --card:#161b30; --card2:#1a2038;
            --border:#222840; --border2:#2a3050;
            --text:#dde2f0; --muted:#6e7898;
            --green:#34c479; --yellow:#f5a623; --blue:#4a9eff;
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Source Sans 3',sans-serif;background:var(--dark);color:var(--text);display:flex;min-height:100vh;}

        /* Sidebar */
        .sidebar{width:240px;background:var(--dark2);border-right:1px solid var(--border);display:flex;flex-direction:column;flex-shrink:0;position:fixed;height:100vh;z-index:100;}
        .sidebar-logo{padding:24px 20px;border-bottom:1px solid var(--border);}
        .sidebar-logo span{font-family:'Oswald',sans-serif;font-size:1.1rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;line-height:1.3;}
        .sidebar-logo small{display:block;color:var(--muted);font-size:0.72rem;margin-top:4px;letter-spacing:1px;text-transform:uppercase;}
        .sidebar-nav{padding:16px 0;flex:1;}
        .nav-label{padding:8px 20px 4px;font-size:0.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:1.5px;font-weight:600;}
        .sidebar-nav a{display:flex;align-items:center;gap:10px;padding:11px 20px;color:var(--muted);text-decoration:none;font-size:0.9rem;font-weight:500;transition:all 0.2s;border-left:3px solid transparent;}
        .sidebar-nav a:hover{color:var(--text);background:rgba(255,255,255,0.04);border-left-color:var(--border2);}
        .sidebar-nav a.active{color:#fff;background:rgba(229,34,34,0.1);border-left-color:var(--red);}
        .sidebar-footer{padding:20px;border-top:1px solid var(--border);}
        .user-info{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
        .user-avatar{width:34px;height:34px;background:var(--red);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem;color:#fff;}
        .user-meta{flex:1;min-width:0;}
        .user-name{font-size:0.88rem;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .user-role{font-size:0.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;}
        .btn-logout{width:100%;background:rgba(229,34,34,0.1);border:1px solid rgba(229,34,34,0.3);color:var(--red);padding:9px;border-radius:8px;cursor:pointer;font-size:0.85rem;font-weight:600;font-family:inherit;transition:all 0.2s;text-align:center;text-decoration:none;display:block;}
        .btn-logout:hover{background:rgba(229,34,34,0.2);border-color:var(--red);}

        /* Main */
        .main{margin-left:240px;flex:1;display:flex;flex-direction:column;}
        .topbar{background:var(--dark2);border-bottom:1px solid var(--border);padding:0 32px;height:60px;display:flex;align-items:center;justify-content:space-between;}
        .topbar h1{font-family:'Oswald',sans-serif;font-size:1.4rem;font-weight:600;color:#fff;text-transform:uppercase;letter-spacing:1px;}
        .topbar-right{display:flex;align-items:center;gap:16px;}
        .badge-admin{background:rgba(229,34,34,0.15);border:1px solid rgba(229,34,34,0.4);color:var(--red);padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:700;letter-spacing:0.5px;}
        .content{padding:32px;flex:1;}

        /* Cards & Tables */
        .card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:28px;margin-bottom:24px;}
        .card-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--border);}
        .card-title{font-family:'Oswald',sans-serif;font-size:1.1rem;font-weight:600;color:#fff;text-transform:uppercase;letter-spacing:0.5px;}
        .stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px;margin-bottom:28px;}
        .stat{background:var(--card2);border:1px solid var(--border2);border-radius:10px;padding:20px;position:relative;overflow:hidden;}
        .stat::before{content:'';position:absolute;top:0;left:0;width:100%;height:3px;background:linear-gradient(90deg,var(--red),var(--red2));}
        .stat-label{font-size:0.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;}
        .stat-val{font-family:'Oswald',sans-serif;font-size:2.2rem;font-weight:700;color:#fff;}
        .stat-sub{font-size:0.78rem;color:var(--muted);margin-top:4px;}

        table{width:100%;border-collapse:collapse;}
        thead th{padding:12px 16px;text-align:left;font-size:0.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1px;border-bottom:2px solid var(--border2);background:var(--card2);}
        tbody td{padding:14px 16px;border-bottom:1px solid var(--border);font-size:0.92rem;color:var(--text);}
        tbody tr:hover{background:rgba(255,255,255,0.02);}
        tbody tr:last-child td{border-bottom:none;}

        .badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;}
        .badge-admin-role{background:rgba(229,34,34,0.15);color:var(--red);border:1px solid rgba(229,34,34,0.3);}
        .badge-user-role{background:rgba(74,158,255,0.15);color:var(--blue);border:1px solid rgba(74,158,255,0.3);}
        .badge-pending{background:rgba(245,166,35,0.15);color:var(--yellow);border:1px solid rgba(245,166,35,0.3);}
        .badge-responding{background:rgba(74,158,255,0.15);color:var(--blue);border:1px solid rgba(74,158,255,0.3);}
        .badge-resolved{background:rgba(52,196,121,0.15);color:var(--green);border:1px solid rgba(52,196,121,0.3);}

        .btn{display:inline-block;padding:8px 18px;border-radius:6px;font-size:0.85rem;font-weight:600;cursor:pointer;font-family:inherit;border:none;text-decoration:none;transition:all 0.2s;}
        .btn-primary{background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;}
        .btn-primary:hover{opacity:0.9;transform:translateY(-1px);}
        .btn-sm{padding:6px 14px;font-size:0.8rem;}
        .btn-ghost{background:rgba(255,255,255,0.06);color:var(--text);border:1px solid var(--border2);}
        .btn-ghost:hover{background:rgba(255,255,255,0.1);}
        .btn-danger{background:rgba(229,34,34,0.12);color:var(--red);border:1px solid rgba(229,34,34,0.3);}
        .btn-danger:hover{background:rgba(229,34,34,0.25);}
        .actions{display:flex;gap:8px;}

        .alert-msg{padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:0.9rem;font-weight:500;}
        .alert-success{background:rgba(52,196,121,0.1);border:1px solid rgba(52,196,121,0.3);color:var(--green);}
        .alert-error{background:rgba(229,34,34,0.1);border:1px solid rgba(229,34,34,0.3);color:#ff8080;}

        /* Form styles */
        .form-group{margin-bottom:18px;}
        .form-group label{display:block;font-size:0.8rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:7px;}
        .form-control{width:100%;background:#0c0f1e;border:1px solid var(--border2);border-radius:8px;padding:11px 14px;color:var(--text);font-size:0.95rem;font-family:inherit;transition:border-color 0.2s;}
        .form-control:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 3px rgba(229,34,34,0.1);}
        select.form-control option{background:#111425;}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:500;align-items:center;justify-content:center;}
        .modal-overlay.open{display:flex;}
        .modal{background:var(--card);border:1px solid var(--border2);border-radius:14px;padding:32px;width:500px;max-width:95vw;}
        .modal-title{font-family:'Oswald',sans-serif;font-size:1.3rem;font-weight:600;color:#fff;margin-bottom:24px;text-transform:uppercase;}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo">
        <span>🚨 Jamindan<br>Emergency</span>
        <small>Admin Panel</small>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>
        <a href="dashboard.php" class="<?= $page==='dashboard'?'active':'' ?>">📊 Dashboard</a>
        <a href="incidents.php" class="<?= $page==='incidents'?'active':'' ?>">📋 Incident Reports</a>
        <div class="nav-label">Management</div>
        <a href="users.php"    class="<?= $page==='users'?'active':'' ?>">👥 User Management</a>
        <a href="logs.php"     class="<?= $page==='logs'?'active':'' ?>">🗂 Activity Logs</a>
    </nav>
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
            <div class="user-meta">
                <div class="user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="../logout.php" class="btn-logout">⏏ Logout</a>
    </div>
</aside>
<div class="main">
    <div class="topbar">
        <h1><?= htmlspecialchars($title ?? 'Dashboard') ?></h1>
        <div class="topbar-right">
            <span class="badge-admin">🔒 ADMIN ACCESS</span>
        </div>
    </div>
    <div class="content">
