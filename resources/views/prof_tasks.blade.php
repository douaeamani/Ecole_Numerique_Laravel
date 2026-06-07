<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tâches de {{ $prof->name }}</title>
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

        .content { position: relative; z-index: 1; padding: 28px; }

        .prof-header {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px; padding: 24px;
            margin-bottom: 24px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .prof-avatar {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 22px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px; margin-bottom: 24px;
        }
        .stat-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px; padding: 18px;
            text-align: center; transition: all 0.3s ease;
        }
        .stat-card:hover { background: rgba(255,255,255,0.07); transform: translateY(-2px); }
        .stat-card h3 { font-size: 26px; font-weight: 700; margin-bottom: 4px; }
        .stat-card p  { font-size: 12px; color: #6b7280; margin: 0; }

        .tasks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }
        .task-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px; padding: 20px;
            transition: all 0.3s ease;
            position: relative; overflow: hidden;
        }
        .task-card::before {
            content: ''; position: absolute;
            top: 0; left: 0; width: 4px; height: 100%;
        }
        .task-card.priority-high::before   { background: #ef4444; }
        .task-card.priority-medium::before { background: #f59e0b; }
        .task-card.priority-low::before    { background: #10b981; }
        .task-card:hover { background: rgba(255,255,255,0.07); transform: translateY(-3px); border-color: rgba(79,70,229,0.3); }

        .task-title { font-size: 15px; font-weight: 600; color: #f3f4f6; }
        .task-desc  { font-size: 13px; color: #6b7280; margin: 8px 0 14px; }

        .badge-todo        { background: rgba(79,70,229,0.2);  color: #818cf8; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-in_progress { background: rgba(245,158,11,0.2); color: #fbbf24; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-done        { background: rgba(16,185,129,0.2); color: #34d399; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-high   { background: rgba(239,68,68,0.2);  color: #f87171; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-medium { background: rgba(245,158,11,0.2); color: #fbbf24; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-low    { background: rgba(16,185,129,0.2); color: #34d399; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }

        .btn-icon {
            width: 30px; height: 30px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 8px; background: transparent;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.25s ease;
            font-size: 13px; color: #6b7280;
        }
        .btn-icon.delete:hover { background: rgba(239,68,68,0.2); color: #f87171; border-color: rgba(239,68,68,0.4); }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
            border: none !important; border-radius: 10px !important;
            font-weight: 600; transition: all 0.3s ease;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(79,70,229,0.5) !important; }

        .btn-outline-primary {
            border-color: rgba(79,70,229,0.4) !important;
            color: #818cf8 !important; border-radius: 10px !important;
        }
        .btn-outline-primary:hover { background: rgba(79,70,229,0.15) !important; }

        .btn-outline-danger {
            border-color: rgba(239,68,68,0.4) !important;
            color: #f87171 !important; border-radius: 10px !important;
        }
        .btn-outline-danger:hover { background: rgba(239,68,68,0.15) !important; }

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
        .empty-state { text-align: center; padding: 60px 20px; color: #4b5563; grid-column: 1/-1; }
        .empty-state i { font-size: 56px; margin-bottom: 16px; opacity: 0.2; display: block; }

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
        <a href="/supervision" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i>Retour
        </a>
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

    <!-- PROF HEADER -->
    <div class="prof-header">
        <div class="d-flex align-items-center gap-3">
            <div class="prof-avatar">{{ strtoupper(substr($prof->name, 0, 2)) }}</div>
            <div>
                <h4 style="color:#f3f4f6; font-weight:700; margin:0;">{{ $prof->name }}</h4>
                <small style="color:#6b7280;">{{ $prof->email }}</small>
            </div>
        </div>
        <button class="btn btn-primary" onclick="openAddTaskModal()">
            <i class="fas fa-plus me-2"></i>Assigner une tâche
        </button>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3 style="color:#818cf8;">{{ $tasks->count() }}</h3>
            <p>Total</p>
        </div>
        <div class="stat-card">
            <h3 style="color:#fbbf24;">{{ $tasks->where('status','todo')->count() }}</h3>
            <p>À faire</p>
        </div>
        <div class="stat-card">
            <h3 style="color:#f87171;">{{ $tasks->where('status','in_progress')->count() }}</h3>
            <p>En cours</p>
        </div>
        <div class="stat-card">
            <h3 style="color:#34d399;">{{ $tasks->where('status','done')->count() }}</h3>
            <p>Terminées</p>
        </div>
    </div>

    <!-- TÂCHES -->
    <div class="tasks-grid">
        @forelse($tasks as $task)
        <div class="task-card priority-{{ $task->priority }}">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="task-title">{{ $task->title }}</span>
                <form method="POST" action="/tasks/{{ $task->id }}/admin">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-icon delete"
                            onclick="return confirm('Supprimer cette tâche ?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
            @if($task->description)
                <p class="task-desc">{{ $task->description }}</p>
            @endif
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-2">
                    <span class="badge-{{ $task->status }}">
                        {{ $task->status === 'todo' ? 'À faire' : ($task->status === 'in_progress' ? 'En cours' : 'Terminée') }}
                    </span>
                    <span class="badge-{{ $task->priority }}">
                        {{ $task->priority === 'high' ? 'Haute' : ($task->priority === 'medium' ? 'Moyenne' : 'Basse') }}
                    </span>
                </div>
                @if($task->due_date)
                    <small style="color:#4b5563; font-size:12px;">
                        <i class="fas fa-calendar-alt"></i> {{ $task->due_date->format('d/m/Y') }}
                    </small>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h5 style="color:#6b7280;">Aucune tâche assignée</h5>
        </div>
        @endforelse
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>Assigner une tâche
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/profs/{{ $prof->id }}/tasks">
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Assigner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const addTaskModal = new bootstrap.Modal(document.getElementById('addTaskModal'));
function openAddTaskModal() { addTaskModal.show(); }
</script>
</body>
</html>