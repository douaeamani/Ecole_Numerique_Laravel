<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>École Numérique — Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #0d0d1f;
        }

        /* Background animé moderne */
        .bg-animated {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            background: #0d0d1f;
            overflow: hidden;
        }

        .bg-animated::before {
            content: '';
            position: absolute;
            width: 800px; height: 800px;
            background: radial-gradient(circle, rgba(79,70,229,0.25) 0%, transparent 65%);
            top: -200px; left: -200px;
            animation: pulse1 8s ease-in-out infinite;
        }

        .bg-animated::after {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(124,58,237,0.2) 0%, transparent 65%);
            bottom: -100px; right: -100px;
            animation: pulse2 10s ease-in-out infinite;
        }

        @keyframes pulse1 {
            0%, 100% { transform: scale(1) translate(0, 0); }
            50%       { transform: scale(1.2) translate(30px, 30px); }
        }
        @keyframes pulse2 {
            0%, 100% { transform: scale(1) translate(0, 0); }
            50%       { transform: scale(1.15) translate(-20px, -20px); }
        }

        /* Grille de points */
        .grid-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 1;
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Lignes décoratives */
        .lines {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 1;
            overflow: hidden;
        }
        .line {
            position: absolute;
            width: 1px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, rgba(79,70,229,0.15), transparent);
            animation: lineAnim linear infinite;
        }
        @keyframes lineAnim {
            0%   { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }

        /* Layout principal */
        .main-layout {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: 1100px;
            padding: 40px;
            position: relative;
            z-index: 10;
            gap: 60px;
        }

        /* Côté gauche */
        .left-side {
            flex: 1;
            color: white;
        }
        .left-side .tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(79,70,229,0.2);
            border: 1px solid rgba(79,70,229,0.3);
            color: #818cf8;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 24px;
        }
        .left-side h1 {
            font-size: 52px;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .left-side p {
            font-size: 17px;
            color: rgba(255,255,255,0.5);
            line-height: 1.7;
            max-width: 400px;
        }

        /* Card login */
        .login-card {
            background: rgba(20,20,40,0.85);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 44px;
            width: 420px;
            flex-shrink: 0;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            animation: slideUp 0.6s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .logo-icon {
            width: 68px; height: 68px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
            color: white; font-size: 30px;
            box-shadow: 0 8px 24px rgba(79,70,229,0.5);
        }
        .card-title { color: #ffffff; font-weight: 700; font-size: 22px; }
        .card-sub   { color: #6b7280; font-size: 13px; }
        .divider    { border-top: 1px solid rgba(255,255,255,0.06); margin: 18px 0; }

        .form-label { color: #d1d5db; font-weight: 500; font-size: 13px; margin-bottom: 6px; }
        .form-control {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: #ffffff !important;
            border-radius: 10px !important;
            padding: 11px 14px !important;
            font-size: 14px !important;
        }
        .form-control::placeholder { color: #374151 !important; }
        .form-control:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.2) !important;
            background: rgba(79,70,229,0.06) !important;
        }
        .input-group-text {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-right: none !important;
            color: #4b5563 !important;
        }
        .input-group .form-control { border-left: none !important; }
        .btn-outline-secondary {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-left: none !important;
            color: #4b5563 !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
            border: none !important;
            border-radius: 12px !important;
            font-weight: 600; font-size: 15px !important;
            padding: 13px !important;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(79,70,229,0.45);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(79,70,229,0.6) !important;
        }

        .role-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px; border-radius: 12px;
            font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease;
            user-select: none;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .role-badge:hover { transform: translateY(-2px); }
        .role-directeur { background: rgba(79,70,229,0.15); color: #818cf8; }
        .role-prof      { background: rgba(16,185,129,0.15); color: #34d399; }
        .role-badge.selected-directeur {
            border: 1px solid #4f46e5;
            background: rgba(79,70,229,0.3);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.2);
        }
        .role-badge.selected-prof {
            border: 1px solid #10b981;
            background: rgba(16,185,129,0.3);
            box-shadow: 0 0 0 3px rgba(16,185,129,0.2);
        }
        .role-error { color: #f87171; font-size: 12px; text-align: center; display: none; margin-top: 8px; }
        .alert-danger {
            background: rgba(239,68,68,0.12) !important;
            border: 1px solid rgba(239,68,68,0.25) !important;
            color: #f87171 !important; border-radius: 10px !important;
        }

        @media (max-width: 860px) {
            .left-side { display: none; }
            .main-layout { justify-content: center; padding: 20px; }
            .login-card { width: 100%; max-width: 420px; }
        }
    </style>
</head>
<body>

<div class="bg-animated"></div>
<div class="grid-bg"></div>

<!-- Lignes animées -->
<div class="lines">
    <div class="line" style="left:10%; animation-duration:8s;  animation-delay:0s;"></div>
    <div class="line" style="left:25%; animation-duration:12s; animation-delay:3s;"></div>
    <div class="line" style="left:40%; animation-duration:9s;  animation-delay:1s;"></div>
    <div class="line" style="left:60%; animation-duration:11s; animation-delay:4s;"></div>
    <div class="line" style="left:75%; animation-duration:7s;  animation-delay:2s;"></div>
    <div class="line" style="left:90%; animation-duration:13s; animation-delay:5s;"></div>
</div>

<div class="main-layout">

    <!-- Côté gauche -->
    <div class="left-side">
        <div class="tag"><i class="fas fa-graduation-cap"></i> Plateforme éducative</div>
        <h1>École<br>Numérique</h1>
        <p>Plateforme de gestion des projets et tâches pédagogiques</p>
    </div>

    <!-- Card Login -->
    <div class="login-card">
        <div class="text-center mb-3">
            <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
            <p class="card-title">Connexion</p>
            <p class="card-sub mt-1">Accédez à votre espace</p>
        </div>

        <div class="divider"></div>

        <p style="color:#9ca3af; font-size:12px; text-align:center; margin-bottom:10px;">Sélectionnez votre rôle</p>
        <div class="d-flex justify-content-center gap-3 mb-2">
            <span class="role-badge role-directeur" id="badge-directeur" onclick="selectRole('directeur')">
                <i class="fas fa-user-tie"></i> Directeur
            </span>
            <span class="role-badge role-prof" id="badge-prof" onclick="selectRole('prof')">
                <i class="fas fa-chalkboard-teacher"></i> Professeur
            </span>
        </div>
        <p class="role-error" id="roleError">
            <i class="fas fa-exclamation-circle me-1"></i>Veuillez sélectionner votre rôle !
        </p>

        <div class="divider"></div>

        @if($errors->any())
            <div class="alert alert-danger py-2 mb-3">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login" autocomplete="off" id="loginForm">
            @csrf
            <input type="hidden" name="selected_role" id="selectedRole" value="">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                           placeholder="votre@email.com" autocomplete="off">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="pwd"
                           class="form-control" placeholder="••••••••" autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <button type="button" class="btn btn-primary w-100" onclick="submitForm()">
                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
            </button>
        </form>
    </div>
</div>

<script>
let selectedRole = '';
function selectRole(role) {
    selectedRole = role;
    document.getElementById('selectedRole').value = role;
    document.getElementById('roleError').style.display = 'none';
    document.getElementById('badge-directeur').className = 'role-badge role-directeur';
    document.getElementById('badge-prof').className      = 'role-badge role-prof';
    if (role === 'directeur') {
        document.getElementById('badge-directeur').classList.add('selected-directeur');
    } else {
        document.getElementById('badge-prof').classList.add('selected-prof');
    }
}
function submitForm() {
    if (!selectedRole) {
        document.getElementById('roleError').style.display = 'block';
        return;
    }
    document.getElementById('loginForm').submit();
}
function togglePassword() {
    const pwd = document.getElementById('pwd');
    pwd.type = pwd.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>