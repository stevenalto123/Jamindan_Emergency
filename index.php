<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: /emergency_jamindan/admin/dashboard.php");
    } else {
        header("Location: /emergency_jamindan/user/dashboard.php");
    }
    exit;
}

$error = '';
$csrf  = generateCSRF();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $error = "Invalid request. Please try again.";
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = "Email and password are required.";
        } elseif (!validateEmail($email)) {
            $error = "Invalid email format.";
        } else {
            $result = login($email, $password);
            if ($result['success']) {
                if ($result['role'] === 'admin') {
                    header("Location: /emergency_jamindan/admin/dashboard.php");
                } else {
                    header("Location: /emergency_jamindan/user/dashboard.php");
                }
                exit;
            } else {
                $error = $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Jamindan Emergency Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --red:#e52222; --red2:#b91212;
            --dark:#0c0f1e; --dark2:#141829;
            --card:#1a1e34; --border:#252b45;
            --text:#e2e6f0; --muted:#7a82a0; --green:#34c479;
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{
            font-family:'Source Sans 3',sans-serif;
            background:var(--dark); min-height:100vh;
            display:flex; align-items:center; justify-content:center;
            position:relative; overflow:hidden;
        }
        body::before{
            content:''; position:fixed; inset:0;
            background-image:
                linear-gradient(rgba(229,34,34,0.04) 1px,transparent 1px),
                linear-gradient(90deg,rgba(229,34,34,0.04) 1px,transparent 1px);
            background-size:40px 40px; pointer-events:none;
        }
        body::after{
            content:''; position:fixed; top:-200px; left:-200px;
            width:600px; height:600px;
            background:radial-gradient(circle,rgba(229,34,34,0.08) 0%,transparent 70%);
            pointer-events:none;
        }
        .login-wrap{
            display:grid; grid-template-columns:1fr 1fr;
            width:900px; min-height:560px; border-radius:20px;
            overflow:hidden; border:1px solid var(--border);
            box-shadow:0 40px 100px rgba(0,0,0,0.6);
            position:relative; z-index:1;
        }
        .panel-left{
            background:linear-gradient(160deg,var(--red) 0%,var(--red2) 40%,#0c0f1e 100%);
            padding:50px 40px; display:flex; flex-direction:column;
            justify-content:space-between; position:relative; overflow:hidden;
        }
        .panel-left::before{
            content:''; position:absolute; bottom:-80px; right:-80px;
            width:300px; height:300px;
            border:60px solid rgba(255,255,255,0.05); border-radius:50%;
        }
        .panel-left::after{
            content:''; position:absolute; top:-40px; left:-40px;
            width:200px; height:200px;
            border:40px solid rgba(255,255,255,0.04); border-radius:50%;
        }
        .brand{position:relative;z-index:2;}
        .brand-icon{font-size:3rem;margin-bottom:16px;}
        .brand h1{
            font-family:'Oswald',sans-serif; font-size:1.8rem; font-weight:700;
            color:#fff; line-height:1.2; text-transform:uppercase; letter-spacing:1px;
        }
        .brand p{color:rgba(255,255,255,0.7);font-size:0.9rem;margin-top:8px;letter-spacing:2px;text-transform:uppercase;}
        .panel-left-footer{position:relative;z-index:2;}
        .live-dot{
            display:inline-flex; align-items:center; gap:8px;
            background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);
            padding:6px 14px; border-radius:20px;
            color:rgba(255,255,255,0.8); font-size:0.8rem; font-weight:600;
        }
        .dot{width:8px;height:8px;background:#4ade80;border-radius:50%;animation:blink 1.5s infinite;}
        @keyframes blink{0%,100%{opacity:1}50%{opacity:0.2}}
        .panel-right{
            background:var(--card); padding:50px 44px;
            display:flex; flex-direction:column; justify-content:center;
        }
        .panel-right h2{
            font-family:'Oswald',sans-serif; font-size:2rem; font-weight:600;
            color:var(--text); text-transform:uppercase; letter-spacing:1px; margin-bottom:6px;
        }
        .subtitle{color:var(--muted);font-size:0.9rem;margin-bottom:32px;}
        .error-box{
            background:rgba(229,34,34,0.1); border:1px solid rgba(229,34,34,0.4);
            border-left:4px solid var(--red); color:#ff8080;
            padding:12px 16px; border-radius:8px; font-size:0.9rem; margin-bottom:20px;
        }
        .success-box{
            background:rgba(52,196,121,0.1); border:1px solid rgba(52,196,121,0.3);
            border-left:4px solid var(--green); color:var(--green);
            padding:12px 16px; border-radius:8px; font-size:0.9rem; margin-bottom:20px;
        }
        .form-group{margin-bottom:20px;}
        .form-group label{
            display:block; font-size:0.8rem; font-weight:600;
            color:var(--muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;
        }
        .form-group input{
            width:100%; background:#0f1224; border:1px solid var(--border);
            border-radius:8px; padding:13px 16px; color:var(--text);
            font-size:1rem; font-family:inherit; transition:border-color 0.2s,box-shadow 0.2s;
        }
        .form-group input:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 3px rgba(229,34,34,0.12);}
        .btn-login{
            width:100%; background:linear-gradient(135deg,var(--red),var(--red2));
            border:none; color:#fff; padding:14px; border-radius:8px;
            font-size:1rem; font-weight:600; font-family:'Oswald',sans-serif;
            text-transform:uppercase; letter-spacing:1px; cursor:pointer;
            transition:transform 0.2s,box-shadow 0.2s;
            box-shadow:0 4px 20px rgba(229,34,34,0.3); margin-top:8px;
        }
        .btn-login:hover{transform:translateY(-2px);box-shadow:0 6px 28px rgba(229,34,34,0.45);}
        .demo-creds{
            margin-top:24px; padding:16px;
            background:rgba(255,255,255,0.03); border:1px solid var(--border);
            border-radius:8px; font-size:0.82rem; color:var(--muted);
        }
        .demo-creds strong{color:var(--text);}
        .demo-creds p{margin-bottom:4px;}
        @media(max-width:700px){
            .login-wrap{grid-template-columns:1fr;width:95%;}
            .panel-left{padding:30px;min-height:180px;}
            .panel-right{padding:30px 24px;}
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="panel-left">
        <div class="brand">
            <div class="brand-icon">🚨</div>
            <h1>Emergency Response<br>Community Platform</h1>
            <p>Municipality of Jamindan</p>
        </div>
        <div class="panel-left-footer">
            <div class="live-dot">
                <span class="dot"></span> System Active — Live Monitoring
            </div>
        </div>
    </div>
    <div class="panel-right">
        <h2>Sign In</h2>
        <p class="subtitle">Authorized personnel only</p>

        <?php if ($error): ?>
            <div class="error-box">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($_GET['msg'])): ?>
            <div class="success-box">✅ <?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <?php if (!empty($_GET['error'])): ?>
            <div class="error-box">⚠ <?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="form-group">
                <label>Email Address</label>
                <input type="text" name="email" autocomplete="off"
                       value=""
                       placeholder="you@example.com" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" autocomplete="new-password"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">🔐 Login</button>
        </form>
    </div>
</div>
</body>
</html>