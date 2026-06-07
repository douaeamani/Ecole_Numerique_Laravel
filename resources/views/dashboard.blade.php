<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>École Numérique — Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #0d0d1f; color: #e5e7eb; min-height: 100vh; }

        /* Background */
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
            background-size: 40px 40px;
            pointer-events: none;
        }

        /* NAVBAR */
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
        .user-name { font-size: 14px; font-weight: 500; color: #e5e7eb; }

        /* CONTENT */
        .content { position: relative; z-index: 1; padding: 28px; }

        /* STATS */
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
        .stat-card:hover {
            background: rgba(255,255,255,0.07);
            transform: translateY(-3px);
            border-color: rgba(79,70,229,0.3);
        }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .stat-icon.blue   { background: rgba(79,70,229,0.2);  color: #818cf8; }
        .stat-icon.orange { background: rgba(245,158,11,0.2); color: #fbbf24; }
        .stat-icon.red    { background: rgba(239,68,68,0.2);  color: #f87171; }
        .stat-icon.green  { background: rgba(16,185,129,0.2); color: #34d399; }
        .stat-info h3 { font-size: 28px; font-weight: 700; color: #ffffff; line-height: 1; margin-bottom: 4px; }
        .stat-info p  { font-size: 13px; color: #6b7280; margin: 0; }

        /* TOOLBAR */
        .toolbar {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px; padding: 16px 20px;
            display: flex; align-items: center; gap: 12px;
            flex-wrap: wrap; margin-bottom: 20px;
        }
        .toolbar input, .toolbar select {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: #e5e7eb !important;
            border-radius: 10px; padding: 9px 14px;
            font-size: 14px; outline: none;
            transition: all 0.3s ease;
        }
        .toolbar input { flex: 1; min-width: 200px; }
        .toolbar input::placeholder { color: #4b5563 !important; }
        .toolbar input:focus, .toolbar select:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.2) !important;
        }
        .toolbar select option { background: #1a1a2e; color: #e5e7eb; }

        /* BTN */
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
            border: none !important; border-radius: 10px !important;
            font-weight: 600; transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79,70,229,0.35);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(79,70,229,0.5) !important; }
        .btn-outline-danger {
            border-color: rgba(239,68,68,0.4) !important;
            color: #f87171 !important;
            border-radius: 10px !important;
        }
        .btn-outline-danger:hover { background: rgba(239,68,68,0.15) !important; }

        /* TASK CARDS */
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
            border-radius: 4px 0 0 4px;
        }
        .task-card.priority-high::before   { background: #ef4444; }
        .task-card.priority-medium::before { background: #f59e0b; }
        .task-card.priority-low::before    { background: #10b981; }
        .task-card:hover {
            background: rgba(255,255,255,0.07);
            transform: translateY(-4px);
            border-color: rgba(79,70,229,0.3);
        }
        .task-title { font-size: 15px; font-weight: 600; color: #f3f4f6; }
        .task-title.done { text-decoration: line-through; color: #4b5563; }
        .task-desc { font-size: 13px; color: #6b7280; margin: 8px 0 14px; line-height: 1.5; }

        /* BADGES */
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
        .btn-icon:hover        { background: rgba(255,255,255,0.08); color: #e5e7eb; }
        .btn-icon.delete:hover { background: rgba(239,68,68,0.2); color: #f87171; border-color: rgba(239,68,68,0.4); }
        .btn-icon.edit:hover   { background: rgba(79,70,229,0.2); color: #818cf8; border-color: rgba(79,70,229,0.4); }

        .task-due { font-size: 12px; color: #4b5563; display: flex; align-items: center; gap: 4px; }
        .task-due.overdue { color: #f87171; font-weight: 600; }

        /* EMPTY STATE */
        .empty-state { text-align: center; padding: 60px 20px; color: #4b5563; grid-column: 1/-1; }
        .empty-state i { font-size: 56px; margin-bottom: 16px; opacity: 0.3; display: block; }
        .empty-state h4 { color: #6b7280; font-size: 18px; margin-bottom: 8px; }

        /* MODAL */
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

        /* ALERT */
        .alert-success {
            background: rgba(16,185,129,0.12) !important;
            border: 1px solid rgba(16,185,129,0.25) !important;
            color: #34d399 !important; border-radius: 10px !important;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0d0d1f; }
        ::-webkit-scrollbar-thumb { background: #2d2d50; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #4f46e5; }

        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2,1fr); }
            .tasks-grid { grid-template-columns: 1fr; }
            .toolbar { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>

<div class="grid-bg"></div>

<!-- NAVBAR -->
<nav class="navbar-dashboard">
    <div class="navbar-brand-text">
        <i class="fas fa-graduation-cap"></i> École Numérique
    </div>
    <div class="d-flex align-items-center gap-3">
        <div class="user-badge">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <span class="user-name">{{ Auth::user()->name }}</span>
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
            <div class="stat-icon blue"><i class="fas fa-tasks"></i></div>
            <div class="stat-info"><h3>{{ $tasks->count() }}</h3><p>Total tâches</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
            <div class="stat-info"><h3>{{ $tasks->where('status','todo')->count() }}</h3><p>À faire</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-spinner"></i></div>
            <div class="stat-info"><h3>{{ $tasks->where('status','in_progress')->count() }}</h3><p>En cours</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info"><h3>{{ $tasks->where('status','done')->count() }}</h3><p>Terminées</p></div>
        </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
        <input type="text" id="searchInput" placeholder="🔍 Rechercher une tâche..." oninput="filterTasks()">
        <select id="filterStatus" onchange="filterTasks()">
            <option value="">Tous les statuts</option>
            <option value="todo">À faire</option>
            <option value="in_progress">En cours</option>
            <option value="done">Terminée</option>
        </select>
        <select id="filterPriority" onchange="filterTasks()">
            <option value="">Toutes priorités</option>
            <option value="high">Haute</option>
            <option value="medium">Moyenne</option>
            <option value="low">Basse</option>
        </select>
        <button class="btn btn-primary ms-auto" onclick="openModal()">
            <i class="fas fa-plus me-2"></i>Nouvelle tâche
        </button>
    </div>

    <!-- TÂCHES -->
    <div class="tasks-grid" id="tasksGrid">
        @forelse($tasks as $task)
        <div class="task-card priority-{{ $task->priority }}"
             data-status="{{ $task->status }}"
             data-priority="{{ $task->priority }}"
             data-title="{{ strtolower($task->title) }}">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="task-title {{ $task->status === 'done' ? 'done' : '' }}">{{ $task->title }}</span>
                <div class="d-flex gap-1">
                    <button class="btn-icon edit" onclick="openEditModal(
                        {{ $task->id }},
                        '{{ addslashes($task->title) }}',
                        '{{ addslashes($task->description) }}',
                        '{{ $task->status }}',
                        '{{ $task->priority }}',
                        '{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}'
                    )"><i class="fas fa-edit"></i></button>
                    <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-icon delete"
                                onclick="return confirm('Supprimer cette tâche ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @if($task->description)
                <p class="task-desc">{{ $task->description }}</p>
            @endif
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex gap-2 align-items-center">
                    <form method="POST" action="/tasks/{{ $task->id }}/status">
                        @csrf @method('PATCH')
                        <select name="status" class="badge-{{ $task->status }}"
                                onchange="this.form.submit()"
                                style="border:none; cursor:pointer; font-size:11px; font-weight:600; outline:none; background:transparent;">
                            <option value="todo"        {{ $task->status==='todo'        ? 'selected':'' }}>À faire</option>
                            <option value="in_progress" {{ $task->status==='in_progress' ? 'selected':'' }}>En cours</option>
                            <option value="done"        {{ $task->status==='done'        ? 'selected':'' }}>Terminée</option>
                        </select>
                    </form>
                    <span class="badge-{{ $task->priority }}">
                        {{ $task->priority === 'high' ? 'Haute' : ($task->priority === 'medium' ? 'Moyenne' : 'Basse') }}
                    </span>
                </div>
                @if($task->due_date)
                    <span class="task-due {{ $task->due_date < now() && $task->status !== 'done' ? 'overdue' : '' }}">
                        <i class="fas fa-calendar-alt"></i> {{ $task->due_date->format('d/m/Y') }}
                    </span>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h4>Aucune tâche pour l'instant</h4>
            <p style="color:#4b5563;">Cliquez sur "Nouvelle tâche" pour commencer !</p>
        </div>
        @endforelse
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="taskModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-plus-circle me-2 text-primary"></i>Nouvelle tâche
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="taskForm" action="/tasks">
                @csrf
                <span id="methodField"></span>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Titre *</label>
                        <input type="text" name="title" id="taskTitle" class="form-control" placeholder="Titre de la tâche">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="taskDesc" class="form-control" rows="3" placeholder="Description optionnelle..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select name="status" id="taskStatus" class="form-select">
                                <option value="todo">À faire</option>
                                <option value="in_progress">En cours</option>
                                <option value="done">Terminée</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priorité</label>
                            <select name="priority" id="taskPriority" class="form-select">
                                <option value="medium">Moyenne</option>
                                <option value="high">Haute</option>
                                <option value="low">Basse</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date limite</label>
                        <input type="date" name="due_date" id="taskDue" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const taskModal = new bootstrap.Modal(document.getElementById('taskModal'));

function openModal() {
    document.getElementById('taskForm').action = '/tasks';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle me-2 text-primary"></i>Nouvelle tâche';
    document.getElementById('taskTitle').value    = '';
    document.getElementById('taskDesc').value     = '';
    document.getElementById('taskStatus').value   = 'todo';
    document.getElementById('taskPriority').value = 'medium';
    document.getElementById('taskDue').value      = '';
    taskModal.show();
}

function openEditModal(id, title, desc, status, priority, due) {
    document.getElementById('taskForm').action = '/tasks/' + id;
    document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2 text-primary"></i>Modifier la tâche';
    document.getElementById('taskTitle').value    = title;
    document.getElementById('taskDesc').value     = desc;
    document.getElementById('taskStatus').value   = status;
    document.getElementById('taskPriority').value = priority;
    document.getElementById('taskDue').value      = due;
    taskModal.show();
}

function filterTasks() {
    const search   = document.getElementById('searchInput').value.toLowerCase();
    const status   = document.getElementById('filterStatus').value;
    const priority = document.getElementById('filterPriority').value;
    document.querySelectorAll('.task-card').forEach(card => {
        const matchSearch   = card.dataset.title.includes(search);
        const matchStatus   = !status   || card.dataset.status   === status;
        const matchPriority = !priority || card.dataset.priority === priority;
        card.style.display  = matchSearch && matchStatus && matchPriority ? 'block' : 'none';
    });
}
</script>
</body>
</html>