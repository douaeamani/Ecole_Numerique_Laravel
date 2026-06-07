<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>École Numérique — Supervision</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #0d0d1f; color: #e5e7eb; min-height: 100vh; }

        body::before {
            content: '';
            position: fixed;
            width: 800px; height: 800px;
            background: radial-gradient(circle, rgba(79,70,229,0.12) 0%, transparent 65%);
            top: -200px; left: -200px;
            z-index: 0; pointer-events: none;
        }

        .grid-bg {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%; z-index: 0;
            background-image: radial-gradient(rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 40px 40px; pointer-events: none;
        }

        .navbar-dashboard {
            background: rgba(20,20,40,0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 0 28px; height: 66px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .navbar-brand-text {
            font-size: 20px; font-weight: 700;
            background: linear-gradient(135deg, #818cf8, #a78bfa);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            display: flex; align-items: center; gap: 10px;
        }
        .navbar-brand-text i { -webkit-text-fill-color: #818cf8; }
        .user-badge {
            display: flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50px; padding: 6px 16px 6px 6px;
        }
        .user-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 13px;
        }

        .content { position: relative; z-index: 1; padding: 28px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px; margin-bottom: 24px;
        }
        .stat-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px; padding: 20px 24px;
            display: flex; align-items: center; gap: 16px;
            transition: all 0.3s ease;
        }
        .stat-card:hover { background: rgba(255,255,255,0.07); transform: translateY(-3px); border-color: rgba(79,70,229,0.3); }
        .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .stat-icon.blue   { background: rgba(79,70,229,0.2);  color: #818cf8; }
        .stat-icon.orange { background: rgba(245,158,11,0.2); color: #fbbf24; }
        .stat-icon.red    { background: rgba(239,68,68,0.2);  color: #f87171; }
        .stat-icon.green  { background: rgba(16,185,129,0.2); color: #34d399; }
        .stat-info h3 { font-size: 28px; font-weight: 700; color: #ffffff; line-height: 1; margin-bottom: 4px; }
        .stat-info p  { font-size: 13px; color: #6b7280; margin: 0; }

        .prof-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px; padding: 22px;
            transition: all 0.3s ease;
        }
        .prof-card:hover { background: rgba(255,255,255,0.07); transform: translateY(-3px); border-color: rgba(79,70,229,0.3); }

        .prof-avatar {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 18px;
        }
        .prof-name  { font-size: 15px; font-weight: 600; color: #f3f4f6; }
        .prof-email { font-size: 12px; color: #6b7280; }

        .progress { height: 6px; border-radius: 3px; background: rgba(255,255,255,0.08); }
        .progress-bar { border-radius: 3px; }

        .badge-todo        { background: rgba(79,70,229,0.2);  color: #818cf8; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-in_progress { background: rgba(245,158,11,0.2); color: #fbbf24; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-done        { background: rgba(16,185,129,0.2); color: #34d399; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
            border: none !important; border-radius: 10px !important;
            font-weight: 600; transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79,70,229,0.35);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(79,70,229,0.5) !important; }

        .btn-outline-primary {
            border-color: rgba(79,70,229,0.4) !important;
            color: #818cf8 !important; border-radius: 10px !important;
        }
        .btn-outline-primary:hover { background: rgba(79,70,229,0.15) !important; }

        .btn-outline-danger {
            border-color: rgba(239,68,68,0.4) !important;
            color: #f87171 !important; border-radius: 8px !important;
        }
        .btn-outline-danger:hover { background: rgba(239,68,68,0.15) !important; }

        .section-title { color: #f3f4f6; font-weight: 700; font-size: 18px; }

        .modal-content {
            background: #1a1a2e !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            border-radius: 20px !important;
        }
        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.06) !important; }
        .modal-footer { border-top: 1px solid rgba(255,255,255,0.06) !important; }
        .modal-title { color: #ffffff !important; }
        .form-label { color: #d1d5db !important; font-size: 13px; }
        .form-control, .form-select {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: #ffffff !important; border-radius: 10px !important;
        }
        .form-control::placeholder { color: #374151 !important; }
        .form-control:focus, .form-select:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.2) !important;
        }
        .form-select option { background: #1a1a2e; }
        .btn-light {
            background: rgba(255,255,255,0.08) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: #e5e7eb !important; border-radius: 10px !important;
        }

        .alert-success {
            background: rgba(16,185,129,0.12) !important;
            border: 1px solid rgba(16,185,129,0.25) !important;
            color: #34d399 !important; border-radius: 10px !important;
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0d0d1f; }
        ::-webkit-scrollbar-thumb { background: #2d2d50; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #4f46e5; }
    </style>
</head>
<body>

<div class="grid-bg"></div>

<!-- NAVBAR -->
<nav class="navbar-dashboard">
    <div class="navbar-brand-text">
        <i class="fas fa-graduation-cap"></i> École Numérique — Directeur
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="user-badge">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <span style="font-size:14px; font-weight:500; color:#e5e7eb;">{{ Auth::user()->name }}</span>
        </div>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</nav>

<div class="content">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 mb-4" id="successAlert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        <script>
            setTimeout(() => {
                const a = document.getElementById('successAlert');
                if(a) { a.classList.remove('show'); setTimeout(() => a.remove(), 300); }
            }, 3000);
        </script>
    @endif

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-info"><h3>{{ $profs->count() }}</h3><p>Professeurs</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-tasks"></i></div>
            <div class="stat-info"><h3>{{ $totalTasks }}</h3><p>Total tâches</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-spinner"></i></div>
            <div class="stat-info"><h3>{{ $totalProgress }}</h3><p>En cours</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info"><h3>{{ $totalDone }}</h3><p>Terminées</p></div>
        </div>
    </div>

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="section-title"><i class="fas fa-users me-2" style="color:#818cf8;"></i>Liste des Professeurs</h5>
        <button class="btn btn-primary" onclick="openAddProfModal()">
            <i class="fas fa-user-plus me-2"></i>Ajouter un professeur
        </button>
    </div>

    <!-- PROFS -->
    <div class="row g-3">
        @forelse($profs as $prof)
        <div class="col-md-6 col-lg-4">
            <div class="prof-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="prof-avatar">{{ strtoupper(substr($prof->name, 0, 2)) }}</div>
                        <div>
                            <p class="prof-name mb-0">{{ $prof->name }}</p>
                            <p class="prof-email mb-0">{{ $prof->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="/profs/{{ $prof->id }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Supprimer ce professeur ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>

                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <span class="badge-todo">{{ $prof->tasks_todo }} À faire</span>
                    <span class="badge-in_progress">{{ $prof->tasks_inprogress }} En cours</span>
                    <span class="badge-done">{{ $prof->tasks_done }} Terminées</span>
                </div>

                @if($prof->tasks_count > 0)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small style="color:#6b7280; font-size:12px;">Avancement</small>
                        <small style="color:#34d399; font-weight:600; font-size:12px;">
                            {{ round(($prof->tasks_done / $prof->tasks_count) * 100) }}%
                        </small>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success"
                             style="width: {{ round(($prof->tasks_done / $prof->tasks_count) * 100) }}%">
                        </div>
                    </div>
                </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="/supervision/prof/{{ $prof->id }}" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="fas fa-eye me-1"></i>Voir tâches
                    </a>
                    <button class="btn btn-sm btn-primary flex-fill"
                            onclick="openAddTaskModal({{ $prof->id }}, '{{ $prof->name }}')">
                        <i class="fas fa-plus me-1"></i>Assigner
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5" style="color:#4b5563;">
            <i class="fas fa-users fa-3x mb-3 d-block" style="opacity:0.2;"></i>
            <h5 style="color:#6b7280;">Aucun professeur</h5>
        </div>
        @endforelse
    </div>
</div>

<!-- MODAL AJOUTER PROF -->
<div class="modal fade" id="addProfModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2 text-primary"></i>Ajouter un professeur</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/profs">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="name" class="form-control" placeholder="Nom du professeur">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@ecole.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL ASSIGNER TÂCHE -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>
                    Assigner à <span id="profNameModal"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="addTaskForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Titre *</label>
                        <input type="text" name="title" class="form-control" placeholder="Titre de la tâche">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Description..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                <option value="todo">À faire</option>
                                <option value="in_progress">En cours</option>
                                <option value="done">Terminée</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priorité</label>
                            <select name="priority" class="form-select">
                                <option value="medium">Moyenne</option>
                                <option value="high">Haute</option>
                                <option value="low">Basse</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date limite</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Assigner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const addProfModal = new bootstrap.Modal(document.getElementById('addProfModal'));
const addTaskModal = new bootstrap.Modal(document.getElementById('addTaskModal'));
function openAddProfModal() { addProfModal.show(); }
function openAddTaskModal(profId, profName) {
    document.getElementById('profNameModal').textContent = profName;
    document.getElementById('addTaskForm').action = '/profs/' + profId + '/tasks';
    addTaskModal.show();
}
</script>
</body>
</html>