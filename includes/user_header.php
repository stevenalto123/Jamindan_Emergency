<?php
$page = $page ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Dashboard') ?> – Jamindan Emergency</title>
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
        body{font-family:'Source Sans 3',sans-serif;background:var(--dark);color:var(--text);min-height:100vh;}
        header{background:linear-gradient(160deg,var(--red) 0%,var(--red2) 35%,#0c0f1e 100%);padding:20px 0;border-bottom:1px solid var(--border);}
        .hdr{max-width:1100px;margin:0 auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between;}
        .hdr-brand{display:flex;align-items:center;gap:12px;}
        .hdr-brand span{font-family:'Oswald',sans-serif;font-size:1.3rem;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:1px;}
        .hdr-brand small{display:block;color:rgba(255,255,255,0.65);font-size:0.72rem;letter-spacing:1.5px;text-transform:uppercase;}
        .hdr-right{display:flex;align-items:center;gap:12px;}
        .user-chip{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:20px;padding:6px 14px;}
        .user-chip span{color:#fff;font-size:0.88rem;font-weight:500;}
        .btn-logout{background:rgba(229,34,34,0.2);border:1px solid rgba(229,34,34,0.4);color:#ff8080;padding:7px 16px;border-radius:8px;cursor:pointer;font-size:0.85rem;font-weight:600;font-family:inherit;text-decoration:none;transition:all 0.2s;}
        .btn-logout:hover{background:rgba(229,34,34,0.35);}

        nav{background:var(--dark2);border-bottom:1px solid var(--border);}
        .nav-inner{max-width:1100px;margin:0 auto;padding:0 24px;display:flex;gap:0;}
        nav a{display:inline-block;padding:14px 22px;color:var(--muted);text-decoration:none;font-size:0.88rem;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;border-bottom:3px solid transparent;transition:all 0.2s;}
        nav a:hover{color:var(--text);}
        nav a.active{color:#fff;border-bottom-color:var(--red);}

        main{max-width:1100px;margin:0 auto;padding:32px 24px;}
        .card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:28px;margin-bottom:24px;}
        .card-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;padding-bottom:16px;border-bottom:1px solid var(--border);}
        .card-title{font-family:'Oswald',sans-serif;font-size:1.1rem;font-weight:600;color:#fff;text-transform:uppercase;letter-spacing:0.5px;}
        .badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;}
        .badge-pending{background:rgba(245,166,35,0.15);color:var(--yellow);border:1px solid rgba(245,166,35,0.3);}
        .badge-responding{background:rgba(74,158,255,0.15);color:var(--blue);border:1px solid rgba(74,158,255,0.3);}
        .badge-resolved{background:rgba(52,196,121,0.15);color:var(--green);border:1px solid rgba(52,196,121,0.3);}
        .form-group{margin-bottom:18px;}
        .form-group label{display:block;font-size:0.8rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:7px;}
        .form-control{width:100%;background:#0c0f1e;border:1px solid var(--border2);border-radius:8px;padding:12px 14px;color:var(--text);font-size:0.95rem;font-family:inherit;transition:border-color 0.2s;}
        .form-control:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 3px rgba(229,34,34,0.1);}
        select.form-control option{background:#111425;}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .btn{display:inline-block;padding:11px 24px;border-radius:8px;font-size:0.95rem;font-weight:600;cursor:pointer;font-family:inherit;border:none;text-decoration:none;transition:all 0.2s;}
        .btn-primary{background:linear-gradient(135deg,var(--red),var(--red2));color:#fff;box-shadow:0 4px 16px rgba(229,34,34,0.3);}
        .btn-primary:hover{transform:translateY(-2px);box-shadow:0 6px 24px rgba(229,34,34,0.45);}
        .btn-ghost{background:rgba(255,255,255,0.06);color:var(--text);border:1px solid var(--border2);}
        .alert-msg{padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:0.9rem;font-weight:500;}
        .alert-success{background:rgba(52,196,121,0.1);border:1px solid rgba(52,196,121,0.3);color:var(--green);}
        .alert-error{background:rgba(229,34,34,0.1);border:1px solid rgba(229,34,34,0.3);color:#ff8080;}
        table{width:100%;border-collapse:collapse;}
        thead th{padding:12px 16px;text-align:left;font-size:0.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1px;border-bottom:2px solid var(--border2);background:var(--card2);}
        tbody td{padding:13px 16px;border-bottom:1px solid var(--border);font-size:0.92rem;}
        tbody tr:last-child td{border-bottom:none;}
    </style>
</head>
<body>
<header>
    <div class="hdr">
        <div class="hdr-brand">
            <span>🚨 Jamindan Emergency Platform</span>
        </div>
        <div class="hdr-right">
            <div class="user-chip"><span>👤 <?= htmlspecialchars($_SESSION['user_name']) ?></span></div>
            <a href="../logout.php" class="btn-logout">⏏ Logout</a>
        </div>
    </div>
</header>
<nav>
    <div class="nav-inner">
        <a href="dashboard.php"    class="<?= $page==='dashboard'?'active':'' ?>">Dashboard</a>
        <a href="report.php"       class="<?= $page==='report'?'active':'' ?>">Report Incident</a>
        <a href="my_reports.php"   class="<?= $page==='my_reports'?'active':'' ?>">My Reports</a>
        <a href="tips.php"         class="<?= $page==='tips'?'active':'' ?>">Emergency Tips</a>
    </div>
</nav>
<main>
