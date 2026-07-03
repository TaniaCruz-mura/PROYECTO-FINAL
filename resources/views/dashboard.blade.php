<x-app-layout>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<style>
/* ===== GLOW CARDS ===== */
.stat-card {
    background: rgba(255,255,255,0.88);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 22px;
    display: flex; align-items: center; gap: 16px;
    position: relative; overflow: hidden;
    border: 1.5px solid rgba(34,211,238,0.2);
    transition: all 0.35s ease;
    animation: fadeUp 0.5s ease both;
    cursor: default;
}
.stat-card::before {
    content: '';
    position: absolute; inset: -1.5px;
    border-radius: 16px;
    background: linear-gradient(135deg, #22d3ee, #06b6d4, #0ea5e9, #22d3ee);
    background-size: 300% 300%;
    z-index: -1;
    opacity: 0;
    animation: borderRotate 4s linear infinite;
    transition: opacity 0.35s;
}
.stat-card:hover::before { opacity: 1; }
.stat-card:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 12px 40px rgba(34,211,238,0.3), 0 0 0 1.5px rgba(34,211,238,0.5);
}
@keyframes borderRotate {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Shimmer effect on cards */
.stat-card::after {
    content: '';
    position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transform: skewX(-20deg);
    transition: none;
}
.stat-card:hover::after {
    animation: shimmer 0.6s ease;
}
@keyframes shimmer { to { left: 150%; } }

.stat-card:nth-child(1) { animation-delay: 0.05s; }
.stat-card:nth-child(2) { animation-delay: 0.10s; }
.stat-card:nth-child(3) { animation-delay: 0.15s; }
.stat-card:nth-child(4) { animation-delay: 0.20s; }

@keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }

.stat-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    position: relative; z-index: 1;
    transition: transform 0.3s;
}
.stat-card:hover .stat-icon { transform: scale(1.12) rotate(-5deg); }

.stat-label { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; position: relative; z-index:1; }
.stat-value { font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 800; color: #0e3a4a; line-height: 1; position: relative; z-index:1; }
.stat-delta { font-size: 12px; margin-top: 5px; font-weight: 600; position: relative; z-index:1; }
.stat-delta.up { color: #059669; }
.stat-delta.down { color: #dc2626; }

/* ===== GLOW SECTION CARDS ===== */
.section-card {
    background: rgba(255,255,255,0.88);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    border: 1.5px solid rgba(34,211,238,0.15);
    overflow: hidden;
    transition: all 0.3s ease;
    animation: fadeUp 0.5s ease both;
    position: relative;
}
.section-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, #22d3ee, #0891b2, #06b6d4, #22d3ee);
    background-size: 200% auto;
    animation: gradientSlide 3s linear infinite;
}
@keyframes gradientSlide { 0% { background-position: 0% center; } 100% { background-position: 200% center; } }

.section-card:hover {
    border-color: rgba(34,211,238,0.35);
    box-shadow: 0 8px 30px rgba(34,211,238,0.18), 0 0 0 1px rgba(34,211,238,0.15);
    transform: translateY(-2px);
}

.card-header {
    padding: 16px 20px;
    border-bottom: 1px solid rgba(34,211,238,0.1);
    background: linear-gradient(90deg, rgba(224,253,255,0.7), rgba(255,255,255,0.5));
    display: flex; align-items: center; justify-content: space-between;
}
.card-title { font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 700; color: #0e3a4a; }
.card-body { padding: 20px; }

/* ===== BADGE ===== */
.badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 600; }
.badge-green  { background: #d1fae5; color: #047857; box-shadow: 0 0 8px rgba(5,150,105,0.2); }
.badge-yellow { background: #fef9c3; color: #92400e; box-shadow: 0 0 8px rgba(234,179,8,0.2); }
.badge-blue   { background: #dbeafe; color: #1d4ed8; box-shadow: 0 0 8px rgba(59,130,246,0.2); }
.badge-gray   { background: #f3f4f6; color: #6b7280; }
.badge-red    { background: #fee2e2; color: #dc2626; box-shadow: 0 0 8px rgba(220,38,38,0.2); }

/* Progress bar animated */
.progress-bar { height: 7px; background: #e0f7fa; border-radius: 4px; overflow: hidden; margin-top: 6px; }
.progress-fill {
    height: 100%; border-radius: 4px;
    background: linear-gradient(90deg, #22d3ee, #0891b2);
    box-shadow: 0 0 8px rgba(34,211,238,0.6);
    animation: progressIn 1.2s ease both;
}
@keyframes progressIn { from { width: 0% !important; } }

/* Task rows */
.task-row { padding: 12px 20px; border-bottom: 1px solid rgba(34,211,238,0.08); display: flex; align-items: center; justify-content: space-between; gap: 10px; transition: background 0.15s; }
.task-row:last-child { border-bottom: none; }
.task-row:hover { background: rgba(224,253,255,0.5); }

/* Counter animation */
.counter { display: inline-block; animation: countUp 1s ease both; }
@keyframes countUp { from { opacity: 0; transform: scale(0.7); } to { opacity: 1; transform: scale(1); } }

/* data table */
.data-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.data-table th { text-align:left; padding:10px 14px; font-size:11px; font-weight:700; color:#0e7490; text-transform:uppercase; letter-spacing:0.5px; border-bottom:1px solid rgba(34,211,238,0.15); background:rgba(224,253,255,0.4); }
.data-table td { padding:11px 14px; color:#374151; border-bottom:1px solid rgba(34,211,238,0.07); }
.data-table tr:hover td { background: rgba(224,253,255,0.4); }
.data-table tr:last-child td { border-bottom:none; }

/* Floating page title */
.page-title {
    font-family: 'Poppins', sans-serif;
    font-size: 26px; font-weight: 800; color: #0e3a4a;
    background: linear-gradient(135deg, #0e3a4a, #0891b2, #22d3ee);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    animation: fadeUp 0.4s ease both;
}
</style>

@php
    $user = Auth::user();
    $isAdmin = $user->hasRole('admin');
    $myProjectIds = $isAdmin
        ? \App\Models\Project::pluck('id')
        : $user->projects()->pluck('projects.id');

    $totalProjects  = $isAdmin ? \App\Models\Project::count() : $user->projects()->count();
    $totalTasks     = \App\Models\Task::whereIn('project_id', $myProjectIds)->count();
    $pendingTasks   = \App\Models\Task::whereIn('project_id', $myProjectIds)->where('status','pendiente')->count();
    $completedTasks = \App\Models\Task::whereIn('project_id', $myProjectIds)->where('status','completada')->count();
    $inProgress     = \App\Models\Task::whereIn('project_id', $myProjectIds)->where('status','en_progreso')->count();

    $tasksByStatus   = ['Pendiente' => $pendingTasks, 'En Progreso' => $inProgress, 'Completada' => $completedTasks];
    $tasksByPriority = [
        'Alta'  => \App\Models\Task::whereIn('project_id',$myProjectIds)->where('priority','alta')->count(),
        'Media' => \App\Models\Task::whereIn('project_id',$myProjectIds)->where('priority','media')->count(),
        'Baja'  => \App\Models\Task::whereIn('project_id',$myProjectIds)->where('priority','baja')->count(),
    ];
    $projects    = $isAdmin
        ? \App\Models\Project::withCount('tasks')->latest()->take(6)->get()
        : $user->projects()->withCount('tasks')->latest()->take(6)->get();
    $latestTasks = \App\Models\Task::with(['project','assignee'])
        ->whereIn('project_id',$myProjectIds)->latest()->take(6)->get();

    $months = []; $taskCounts = [];
    for ($i=5; $i>=0; $i--) {
        $d = now()->subMonths($i);
        $months[]     = $d->locale('es')->isoFormat('MMM');
        $taskCounts[] = \App\Models\Task::whereIn('project_id',$myProjectIds)
            ->whereYear('created_at',$d->year)->whereMonth('created_at',$d->month)->count();
    }
@endphp

{{-- PAGE HEADER --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <div class="page-title">Dashboard</div>
        <p style="font-size:13px;color:#0891b2;margin:5px 0 0;font-weight:500;">
            ✦ Bienvenida, {{ $user->name }} &nbsp;·&nbsp; {{ now()->locale('es')->isoFormat('dddd D [de] MMMM, YYYY') }}
        </p>
    </div>
    @can('crear proyecto')
    <a href="{{ route('projects.create') }}"
       style="display:flex;align-items:center;gap:7px;background:linear-gradient(135deg,#22d3ee,#0891b2);color:#fff;padding:10px 20px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none;box-shadow:0 4px 18px rgba(34,211,238,0.45);transition:all 0.2s;"
       onmouseover="this.style.boxShadow='0 6px 28px rgba(34,211,238,0.7)'"
       onmouseout="this.style.boxShadow='0 4px 18px rgba(34,211,238,0.45)'">
        <svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo Proyecto
    </a>
    @endcan
</div>

{{-- STAT CARDS --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px;">
    <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#fee2e2,#fecaca);">
            <svg width="24" height="24" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
        </div>
        <div>
            <div class="stat-label">Proyectos</div>
            <div class="stat-value counter">{{ $totalProjects }}</div>
            <div class="stat-delta up">↑ en total</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);">
            <svg width="24" height="24" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <div class="stat-label">Tareas</div>
            <div class="stat-value counter">{{ $totalTasks }}</div>
            <div class="stat-delta up">↑ registradas</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#fef9c3,#fde68a);">
            <svg width="24" height="24" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
        </div>
        <div>
            <div class="stat-label">Pendientes</div>
            <div class="stat-value counter">{{ $pendingTasks }}</div>
            <div class="stat-delta down">⚠ por completar</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);">
            <svg width="24" height="24" fill="none" stroke="#047857" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
        </div>
        <div>
            <div class="stat-label">Completadas</div>
            <div class="stat-value counter">{{ $completedTasks }}</div>
            <div class="stat-delta up">✓ listas</div>
        </div>
    </div>
</div>

{{-- CHARTS ROW --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px;">
    <div class="section-card" style="animation-delay:0.2s;">
        <div class="card-header">
            <span class="card-title">📊 Tareas por mes</span>
            <span style="font-size:12px;color:#0891b2;font-weight:500;">últimos 6 meses</span>
        </div>
        <div class="card-body"><canvas id="chartBar" height="100"></canvas></div>
    </div>
    <div class="section-card" style="animation-delay:0.25s;">
        <div class="card-header"><span class="card-title">🎯 Por estado</span></div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:14px;">
            <canvas id="chartDonut" width="150" height="150"></canvas>
            <div style="width:100%;">
                @foreach(['Pendiente'=>['#f59e0b','badge-yellow'],'En Progreso'=>['#3b82f6','badge-blue'],'Completada'=>['#10b981','badge-green']] as $l=>[$c,$b])
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <div style="display:flex;align-items:center;gap:7px;">
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $c }};display:inline-block;box-shadow:0 0 6px {{ $c }};"></span>
                        <span style="font-size:12.5px;color:#374151;">{{ $l }}</span>
                    </div>
                    <span class="badge {{ $b }}">{{ $tasksByStatus[$l] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- BOTTOM ROW --}}
<div style="display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:16px;margin-bottom:16px;">

    {{-- Últimas tareas --}}
    <div class="section-card" style="animation-delay:0.3s;">
        <div class="card-header">
            <span class="card-title">⚡ Últimas tareas</span>
            <a href="{{ route('projects.index') }}" style="font-size:12px;color:#0891b2;text-decoration:none;font-weight:600;">Ver todas →</a>
        </div>
        @forelse($latestTasks as $task)
        @php $sc=['pendiente'=>'badge-yellow','en_progreso'=>'badge-blue','completada'=>'badge-green'][$task->status]??'badge-gray'; $sl=['pendiente'=>'Pendiente','en_progreso'=>'En progreso','completada'=>'Completada'][$task->status]??$task->status; @endphp
        <div class="task-row">
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:500;color:#0e3a4a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $task->title }}</div>
                <div style="font-size:11.5px;color:#0891b2;margin-top:2px;font-weight:500;">{{ $task->project?->name }}</div>
            </div>
            <span class="badge {{ $sc }}" style="flex-shrink:0;">{{ $sl }}</span>
        </div>
        @empty
        <div style="padding:28px 20px;text-align:center;color:#94a3b8;font-size:13px;">Sin tareas aún</div>
        @endforelse
    </div>

    {{-- Proyectos activos --}}
    <div class="section-card" style="animation-delay:0.35s;">
        <div class="card-header">
            <span class="card-title">🚀 Proyectos</span>
            <a href="{{ route('projects.index') }}" style="font-size:12px;color:#0891b2;text-decoration:none;font-weight:600;">Ver →</a>
        </div>
        <div style="padding:10px 18px;">
            @forelse($projects as $p)
            @php $pct = $p->tasks_count>0 ? round($p->tasks()->where('status','completada')->count()/$p->tasks_count*100) : 0; @endphp
            <div style="padding:10px 0;border-bottom:1px solid rgba(34,211,238,0.08);">
                <div style="font-size:13px;font-weight:600;color:#0e3a4a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    <a href="{{ route('projects.show',$p) }}" style="text-decoration:none;color:inherit;">{{ $p->name }}</a>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:{{ $pct }}%;"></div>
                </div>
                <div style="font-size:11px;color:#0891b2;margin-top:3px;font-weight:500;">{{ $pct }}% · {{ $p->tasks_count }} tareas</div>
            </div>
            @empty
            <div style="padding:24px 0;text-align:center;color:#94a3b8;font-size:13px;">Sin proyectos</div>
            @endforelse
        </div>
    </div>

    {{-- Prioridades --}}
    <div class="section-card" style="animation-delay:0.4s;">
        <div class="card-header"><span class="card-title">🔥 Prioridades</span></div>
        <div class="card-body">
            <canvas id="chartPriority" height="160"></canvas>
            <div style="margin-top:14px;">
                @foreach([['Alta','#ef4444'],['Media','#f59e0b'],['Baja','#10b981']] as [$p,$c])
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:9px;">
                    <div style="display:flex;align-items:center;gap:7px;">
                        <span style="width:10px;height:10px;border-radius:50%;background:{{ $c }};display:inline-block;box-shadow:0 0 7px {{ $c }};"></span>
                        <span style="font-size:12.5px;color:#374151;">{{ $p }}</span>
                    </div>
                    <span style="font-size:13px;font-weight:700;color:#0e3a4a;">{{ $tasksByPriority[$p] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ADMIN: tabla usuarios --}}
@role('admin')
@php $recentUsers = \App\Models\User::with('roles')->latest()->take(6)->get(); @endphp
<div class="section-card" style="animation-delay:0.45s;margin-bottom:16px;">
    <div class="card-header">
        <span class="card-title">👥 Usuarios del sistema</span>
        <a href="{{ route('admin.users.index') }}" style="font-size:12px;color:#0891b2;text-decoration:none;font-weight:600;">Gestionar →</a>
    </div>
    <table class="data-table">
        <thead><tr><th>Usuario</th><th>Email</th><th>Rol</th><th>Proyectos</th><th>Registrado</th></tr></thead>
        <tbody>
            @foreach($recentUsers as $u)
            @php $rol=$u->getRoleNames()->first()??'sin rol'; $rc=['admin'=>'badge-red','lider'=>'badge-blue','colaborador'=>'badge-green','invitado'=>'badge-gray'][$rol]??'badge-gray'; @endphp
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#22d3ee,#0891b2);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;box-shadow:0 0 8px rgba(34,211,238,0.4);">{{ strtoupper(substr($u->name,0,1)) }}</div>
                        <span style="font-weight:600;color:#0e3a4a;">{{ $u->name }}</span>
                    </div>
                </td>
                <td style="color:#64748b;">{{ $u->email }}</td>
                <td><span class="badge {{ $rc }}">{{ $rol }}</span></td>
                <td style="font-weight:700;color:#0891b2;">{{ $u->projects()->count() }}</td>
                <td style="color:#94a3b8;">{{ $u->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endrole

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const cyan = '#22d3ee', blue = '#0891b2';
Chart.defaults.font.family = 'Inter, sans-serif';

new Chart(document.getElementById('chartBar'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($months) !!},
        datasets: [{
            label: 'Tareas',
            data: {!! json_encode($taskCounts) !!},
            backgroundColor: 'rgba(34,211,238,0.18)',
            borderColor: cyan, borderWidth: 2, borderRadius: 8, borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(34,211,238,0.1)' }, ticks: { color: '#64748b', font:{size:11} } },
            x: { grid: { display: false }, ticks: { color: '#64748b', font:{size:11} } }
        }
    }
});

new Chart(document.getElementById('chartDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Pendiente','En Progreso','Completada'],
        datasets: [{ data: [{{ $tasksByStatus['Pendiente'] }},{{ $tasksByStatus['En Progreso'] }},{{ $tasksByStatus['Completada'] }}], backgroundColor:['#f59e0b','#3b82f6','#10b981'], borderWidth:0, hoverOffset:8 }]
    },
    options: { cutout:'68%', plugins:{ legend:{ display:false } } }
});

new Chart(document.getElementById('chartPriority'), {
    type: 'doughnut',
    data: {
        labels: ['Alta','Media','Baja'],
        datasets: [{ data: [{{ $tasksByPriority['Alta'] }},{{ $tasksByPriority['Media'] }},{{ $tasksByPriority['Baja'] }}], backgroundColor:['#ef4444','#f59e0b','#10b981'], borderWidth:0, hoverOffset:6 }]
    },
    options: { cutout:'62%', plugins:{ legend:{ display:false } } }
});
</script>
</x-app-layout>
