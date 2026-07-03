<x-app-layout>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<style>
.page-title { font-family:'Poppins',sans-serif; font-size:22px; font-weight:800; background:linear-gradient(135deg,#0e3a4a,#0891b2,#22d3ee); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
.gcard { background:rgba(255,255,255,0.9); backdrop-filter:blur(8px); border-radius:16px; border:1.5px solid rgba(34,211,238,0.15); overflow:hidden; margin-bottom:18px; box-shadow:0 4px 20px rgba(34,211,238,0.08); transition:all 0.3s; position:relative; animation:fadeUp 0.4s ease both; }
.gcard::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#22d3ee,#0891b2,#06b6d4,#22d3ee); background-size:200% auto; animation:gradientSlide 3s linear infinite; }
.gcard:hover { border-color:rgba(34,211,238,0.3); box-shadow:0 8px 28px rgba(34,211,238,0.18); transform:translateY(-2px); }
@keyframes gradientSlide { 0%{background-position:0% center;} 100%{background-position:200% center;} }
@keyframes fadeUp { from{opacity:0;transform:translateY(16px);} to{opacity:1;transform:translateY(0);} }
.gcard-head { padding:15px 20px; border-bottom:1px solid rgba(34,211,238,0.1); background:linear-gradient(90deg,rgba(224,253,255,0.7),rgba(255,255,255,0.5)); display:flex; align-items:center; justify-content:space-between; }
.gcard-title { font-family:'Poppins',sans-serif; font-size:14px; font-weight:700; color:#0e3a4a; display:flex; align-items:center; gap:7px; }
.badge { display:inline-flex; align-items:center; padding:3px 11px; border-radius:20px; font-size:11.5px; font-weight:600; }
.badge-green  { background:#d1fae5; color:#047857; box-shadow:0 0 7px rgba(5,150,105,0.2); }
.badge-yellow { background:#fef9c3; color:#92400e; box-shadow:0 0 7px rgba(234,179,8,0.2); }
.badge-blue   { background:#dbeafe; color:#1d4ed8; box-shadow:0 0 7px rgba(59,130,246,0.2); }
.badge-gray   { background:#f3f4f6; color:#6b7280; }
.btn { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:9px; font-size:13px; font-weight:600; cursor:pointer; border:none; font-family:inherit; text-decoration:none; transition:all 0.2s; }
.btn-cyan { background:linear-gradient(135deg,#22d3ee,#0891b2); color:#fff; box-shadow:0 3px 14px rgba(34,211,238,0.4); }
.btn-cyan:hover { box-shadow:0 5px 22px rgba(34,211,238,0.65); transform:translateY(-1px); }
.btn-outline { background:#fff; color:#0891b2; border:1.5px solid rgba(34,211,238,0.4); }
.btn-outline:hover { background:#ecfeff; border-color:#22d3ee; }
.btn-red { background:linear-gradient(135deg,#ef4444,#dc2626); color:#fff; box-shadow:0 3px 12px rgba(239,68,68,0.3); }
.btn-red:hover { box-shadow:0 5px 20px rgba(239,68,38,0.5); transform:translateY(-1px); }
.task-row { padding:13px 20px; border-bottom:1px solid rgba(34,211,238,0.08); display:flex; align-items:center; gap:10px; transition:background 0.15s; }
.task-row:last-child { border-bottom:none; }
.task-row:hover { background:rgba(224,253,255,0.4); }
.member-chip { display:flex; align-items:center; gap:9px; padding:10px 14px; border-radius:10px; background:rgba(240,253,255,0.7); border:1px solid rgba(34,211,238,0.2); transition:all 0.2s; }
.member-chip:hover { background:rgba(207,250,254,0.8); border-color:rgba(34,211,238,0.4); }
.m-avatar { width:32px; height:32px; border-radius:50%; background:linear-gradient(135deg,#22d3ee,#0891b2); color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; flex-shrink:0; box-shadow:0 0 10px rgba(34,211,238,0.4); }
.progress-bar { height:7px; background:#e0f7fa; border-radius:4px; overflow:hidden; margin-top:6px; }
.progress-fill { height:100%; border-radius:4px; background:linear-gradient(90deg,#22d3ee,#0891b2); box-shadow:0 0 8px rgba(34,211,238,0.5); animation:progressIn 1.2s ease both; }
@keyframes progressIn { from{width:0% !important;} }

/* ===== COMENTARIOS ===== */
.comment-box { padding:16px 20px; border-bottom:1px solid rgba(34,211,238,0.08); display:flex; gap:12px; animation:fadeUp 0.3s ease both; }
.comment-box:last-child { border-bottom:none; }
.comment-box:hover { background:rgba(224,253,255,0.3); }
.comment-avatar { width:34px; height:34px; border-radius:50%; background:linear-gradient(135deg,#22d3ee,#0891b2); color:#fff; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; flex-shrink:0; box-shadow:0 0 10px rgba(34,211,238,0.4); }
.comment-body { flex:1; min-width:0; }
.comment-author { font-size:13px; font-weight:700; color:#0e3a4a; }
.comment-time { font-size:11px; color:#94a3b8; margin-left:8px; }
.comment-text { font-size:13.5px; color:#374151; margin-top:5px; line-height:1.5; background:rgba(240,253,255,0.6); padding:10px 14px; border-radius:10px; border-left:3px solid #22d3ee; }

/* COMMENT FORM */
.comment-form { padding:18px 20px; background:rgba(240,253,255,0.5); border-top:1px solid rgba(34,211,238,0.12); }
.comment-input { width:100%; padding:12px 14px; border:1.5px solid rgba(34,211,238,0.25); border-radius:10px; font-size:13.5px; color:#0e3a4a; background:rgba(255,255,255,0.9); outline:none; font-family:inherit; resize:vertical; transition:all 0.2s; box-sizing:border-box; }
.comment-input:focus { border-color:#22d3ee; box-shadow:0 0 0 3px rgba(34,211,238,0.2); background:#fff; }
</style>

@php
    $project->load(['owner','members','tasks.assignee','tasks.comments.user']);
    $tasksQuery = $project->tasks()->with(['assignee','comments']);
    if(request()->filled('status'))   $tasksQuery->where('status',   request('status'));
    if(request()->filled('priority')) $tasksQuery->where('priority', request('priority'));
    $tasks = $tasksQuery->latest()->paginate(8)->withQueryString();
    $pend  = $project->tasks()->where('status','pendiente')->count();
    $prog  = $project->tasks()->where('status','en_progreso')->count();
    $done  = $project->tasks()->where('status','completada')->count();
    $total = $project->tasks()->count();
    $pct   = $total > 0 ? round($done/$total*100) : 0;
@endphp

{{-- Breadcrumb --}}
<div style="font-size:12px;color:#0891b2;margin-bottom:14px;font-weight:500;">
    <a href="{{ route('projects.index') }}" style="color:#0891b2;text-decoration:none;">Proyectos</a>
    <span style="margin:0 6px;color:#94a3b8;">›</span>
    <span style="color:#0e3a4a;">{{ $project->name }}</span>
</div>

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;gap:12px;flex-wrap:wrap;">
    <div>
        <div class="page-title">{{ $project->name }}</div>
        <div style="display:flex;align-items:center;gap:10px;margin-top:6px;flex-wrap:wrap;">
            @php $sc=['activo'=>['#d1fae5','#047857'],'pausado'=>['#fef9c3','#92400e'],'finalizado'=>['#f3f4f6','#6b7280']][$project->status]??['#f3f4f6','#6b7280']; @endphp
            <span style="display:inline-block;padding:3px 11px;border-radius:20px;font-size:12px;font-weight:600;background:{{ $sc[0] }};color:{{ $sc[1] }};">{{ ucfirst($project->status) }}</span>
            <span style="font-size:12.5px;color:#64748b;">Dueño: <strong style="color:#0891b2;">{{ $project->owner->name }}</strong></span>
            <span style="font-size:12.5px;color:#64748b;">{{ $project->members->count() }} miembros</span>
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @can('update',$project)
        <a href="{{ route('projects.edit',$project) }}" class="btn btn-outline">✏️ Editar</a>
        @endcan
        @can('create',[\App\Models\Task::class,$project])
        <a href="{{ route('projects.tasks.create',$project) }}" class="btn btn-cyan">+ Nueva Tarea</a>
        @endcan
        @can('delete',$project)
        <form action="{{ route('projects.destroy',$project) }}" method="POST" onsubmit="return confirm('¿Eliminar proyecto?');" style="display:inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-red">🗑 Eliminar</button>
        </form>
        @endcan
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 310px;gap:18px;align-items:start;">
<div>

{{-- Descripción --}}
<div class="gcard" style="animation-delay:0.05s;">
    <div style="padding:18px 22px;">
        <p style="font-size:13.5px;color:#374151;line-height:1.7;margin:0;">{{ $project->description ?: 'Sin descripción.' }}</p>
    </div>
</div>

{{-- Tareas --}}
<div class="gcard" style="animation-delay:0.1s;">
    <div class="gcard-head">
        <span class="gcard-title">📋 Tareas ({{ $total }})</span>
        <div style="display:flex;gap:6px;">
            <form method="GET" style="display:flex;gap:6px;">
                <select name="status" onchange="this.form.submit()" style="padding:5px 10px;border:1.5px solid rgba(34,211,238,0.3);border-radius:8px;font-size:12px;color:#0e3a4a;background:rgba(240,253,255,0.8);cursor:pointer;outline:none;">
                    <option value="">Todos estados</option>
                    <option value="pendiente"   @selected(request('status')==='pendiente')>Pendiente</option>
                    <option value="en_progreso" @selected(request('status')==='en_progreso')>En progreso</option>
                    <option value="completada"  @selected(request('status')==='completada')>Completada</option>
                </select>
                <select name="priority" onchange="this.form.submit()" style="padding:5px 10px;border:1.5px solid rgba(34,211,238,0.3);border-radius:8px;font-size:12px;color:#0e3a4a;background:rgba(240,253,255,0.8);cursor:pointer;outline:none;">
                    <option value="">Toda prioridad</option>
                    <option value="alta"  @selected(request('priority')==='alta')>Alta</option>
                    <option value="media" @selected(request('priority')==='media')>Media</option>
                    <option value="baja"  @selected(request('priority')==='baja')>Baja</option>
                </select>
            </form>
        </div>
    </div>

    @forelse($tasks as $task)
    @php
        $stC=['pendiente'=>'badge-yellow','en_progreso'=>'badge-blue','completada'=>'badge-green'][$task->status]??'badge-gray';
        $stL=['pendiente'=>'Pendiente','en_progreso'=>'En progreso','completada'=>'Completada'][$task->status]??$task->status;
        $prC=['alta'=>'#ef4444','media'=>'#f59e0b','baja'=>'#10b981'][$task->priority]??'#94a3b8';
    @endphp
    <div class="task-row">
        <div style="flex:1;min-width:0;">
            <div style="font-size:13.5px;font-weight:600;color:#0e3a4a;">{{ $task->title }}</div>
            <div style="display:flex;align-items:center;gap:10px;margin-top:3px;flex-wrap:wrap;">
                <span style="font-size:11.5px;color:{{ $prC }};font-weight:600;">● {{ ucfirst($task->priority) }}</span>
                @if($task->assignee)<span style="font-size:11.5px;color:#64748b;">→ {{ $task->assignee->name }}</span>@endif
                @if($task->due_date)<span style="font-size:11.5px;color:#94a3b8;">📅 {{ $task->due_date->format('d/m/Y') }}</span>@endif
                <span style="font-size:11px;color:#0891b2;">💬 {{ $task->comments->count() }} comentarios</span>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:7px;flex-shrink:0;">
            <span class="badge {{ $stC }}">{{ $stL }}</span>
            @can('changeStatus',$task)
            <form action="{{ route('tasks.status',$task) }}" method="POST" style="display:inline;">
                @csrf @method('PATCH')
                <select name="status" onchange="this.form.submit()" style="padding:4px 8px;border:1.5px solid rgba(34,211,238,0.3);border-radius:7px;font-size:12px;color:#0e3a4a;background:rgba(240,253,255,0.9);cursor:pointer;outline:none;">
                    <option value="pendiente"   @selected($task->status==='pendiente')>Pendiente</option>
                    <option value="en_progreso" @selected($task->status==='en_progreso')>En progreso</option>
                    <option value="completada"  @selected($task->status==='completada')>Completada</option>
                </select>
            </form>
            @endcan
            @can('update',$task)
            <a href="{{ route('projects.tasks.edit',[$project,$task]) }}" class="btn btn-outline" style="padding:5px 10px;font-size:12px;">✏️</a>
            @endcan
        </div>
    </div>

    {{-- ===== COMENTARIOS DE ESTA TAREA ===== --}}
    @if($task->comments->count() > 0 || $project->isMember(Auth::user()) || Auth::user()->hasRole('admin'))
    <div style="margin:0 16px 12px;background:rgba(240,253,255,0.5);border-radius:10px;border:1px solid rgba(34,211,238,0.15);overflow:hidden;">
        <div style="padding:10px 14px;font-size:12px;font-weight:700;color:#0891b2;border-bottom:1px solid rgba(34,211,238,0.12);background:rgba(224,253,255,0.5);">
            💬 Comentarios ({{ $task->comments->count() }})
        </div>

        {{-- Lista de comentarios --}}
        @foreach($task->comments as $comment)
        <div class="comment-box">
            <div class="comment-avatar">{{ strtoupper(substr($comment->user->name,0,1)) }}</div>
            <div class="comment-body">
                <span class="comment-author">{{ $comment->user->name }}</span>
                <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>
                <div class="comment-text">{{ $comment->body }}</div>
                @can('delete',$comment)
                <form action="{{ route('comments.destroy',$comment) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar comentario?');">
                    @csrf @method('DELETE')
                    <button type="submit" style="background:none;border:none;font-size:11px;color:#ef4444;cursor:pointer;margin-top:4px;padding:0;">🗑 Eliminar</button>
                </form>
                @endcan
            </div>
        </div>
        @endforeach

        {{-- Formulario para comentar --}}
        @can('create',[\App\Models\Comment::class,$task])
        <div class="comment-form">
            <form action="{{ route('comments.store',$task) }}" method="POST">
                @csrf
                <textarea name="body" class="comment-input" rows="2" placeholder="Escribe un comentario..."></textarea>
                @error('body')<p style="color:#dc2626;font-size:12px;margin:4px 0;">{{ $message }}</p>@enderror
                <div style="margin-top:8px;">
                    <button type="submit" class="btn btn-cyan" style="padding:8px 20px;font-size:12.5px;">
                        <svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                        Publicar comentario
                    </button>
                </div>
            </form>
        </div>
        @endcan
    </div>
    @endif
    {{-- FIN COMENTARIOS --}}

    @empty
    <div style="padding:32px 20px;text-align:center;">
        <div style="font-size:13px;color:#94a3b8;">No hay tareas con esos filtros.</div>
        @can('create',[\App\Models\Task::class,$project])
        <a href="{{ route('projects.tasks.create',$project) }}" class="btn btn-cyan" style="margin-top:12px;display:inline-flex;">+ Nueva tarea</a>
        @endcan
    </div>
    @endforelse

    @if($tasks->hasPages())
    <div style="padding:14px 20px;border-top:1px solid rgba(34,211,238,0.1);">{{ $tasks->withQueryString()->links() }}</div>
    @endif
</div>

</div>

{{-- COLUMNA DERECHA --}}
<div>

{{-- Miembros --}}
<div class="gcard" style="animation-delay:0.15s;">
    <div class="gcard-head">
        <span class="gcard-title">👥 Miembros ({{ $project->members->count() }})</span>
    </div>
    <div style="padding:14px 18px;display:flex;flex-direction:column;gap:8px;">
        @foreach($project->members as $member)
        @php $rc=['lider'=>['#dbeafe','#1d4ed8'],'colaborador'=>['#d1fae5','#047857'],'invitado'=>['#f3f4f6','#6b7280']][$member->pivot->project_role]??['#f3f4f6','#6b7280']; @endphp
        <div class="member-chip">
            <div class="m-avatar">{{ strtoupper(substr($member->name,0,1)) }}</div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:13px;font-weight:600;color:#0e3a4a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $member->name }}</div>
                <span style="font-size:11px;font-weight:600;background:{{ $rc[0] }};color:{{ $rc[1] }};padding:1px 8px;border-radius:10px;display:inline-block;">{{ $member->pivot->project_role }}</span>
            </div>
            @can('manageMembers',$project)
            <form action="{{ route('members.destroy',[$project,$member->id]) }}" method="POST" onsubmit="return confirm('¿Quitar miembro?');" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:16px;line-height:1;" title="Quitar">×</button>
            </form>
            @endcan
        </div>
        @endforeach

        @can('manageMembers',$project)
        <form action="{{ route('members.store',$project) }}" method="POST" style="margin-top:8px;display:flex;flex-direction:column;gap:8px;">
            @csrf
            <input type="number" name="user_id" placeholder="ID del usuario" style="padding:9px 12px;border:1.5px solid rgba(34,211,238,0.3);border-radius:9px;font-size:13px;background:rgba(240,253,255,0.8);outline:none;font-family:inherit;width:100%;box-sizing:border-box;">
            <select name="project_role" style="padding:9px 12px;border:1.5px solid rgba(34,211,238,0.3);border-radius:9px;font-size:13px;background:rgba(240,253,255,0.8);outline:none;font-family:inherit;">
                <option value="colaborador">colaborador</option>
                <option value="lider">lider</option>
                <option value="invitado">invitado</option>
            </select>
            <button type="submit" class="btn btn-cyan" style="justify-content:center;">+ Agregar miembro</button>
        </form>
        @endcan
    </div>
</div>

{{-- Progreso --}}
<div class="gcard" style="animation-delay:0.2s;">
    <div class="gcard-head"><span class="gcard-title">📊 Progreso</span></div>
    <div style="padding:20px;">
        <div style="text-align:center;margin-bottom:14px;">
            <div style="font-family:'Poppins',sans-serif;font-size:38px;font-weight:800;background:linear-gradient(135deg,#0891b2,#22d3ee);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">{{ $pct }}%</div>
            <div style="font-size:12px;color:#64748b;">{{ $done }} de {{ $total }} tareas completadas</div>
        </div>
        <div class="progress-bar"><div class="progress-fill" style="width:{{ $pct }}%;"></div></div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-top:14px;text-align:center;">
            <div style="background:#fef9c3;border-radius:10px;padding:10px 6px;">
                <div style="font-family:'Poppins',sans-serif;font-size:18px;font-weight:700;color:#92400e;">{{ $pend }}</div>
                <div style="font-size:10px;color:#92400e;font-weight:600;">Pendiente</div>
            </div>
            <div style="background:#dbeafe;border-radius:10px;padding:10px 6px;">
                <div style="font-family:'Poppins',sans-serif;font-size:18px;font-weight:700;color:#1d4ed8;">{{ $prog }}</div>
                <div style="font-size:10px;color:#1d4ed8;font-weight:600;">En progreso</div>
            </div>
            <div style="background:#d1fae5;border-radius:10px;padding:10px 6px;">
                <div style="font-family:'Poppins',sans-serif;font-size:18px;font-weight:700;color:#047857;">{{ $done }}</div>
                <div style="font-size:10px;color:#047857;font-weight:600;">Completada</div>
            </div>
        </div>
    </div>
</div>

</div>
</div>
</x-app-layout>
