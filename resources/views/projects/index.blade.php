<x-app-layout>
<style>
.proj-card {
    background:#fff; border-radius:12px; padding:20px 22px;
    box-shadow:0 1px 3px rgba(0,0,0,0.07); border:1px solid #f1f1f1;
    text-decoration:none; display:block; transition:box-shadow 0.15s, transform 0.15s;
}
.proj-card:hover { box-shadow:0 6px 20px rgba(0,0,0,0.1); transform:translateY(-2px); }
.status-badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11.5px; font-weight:600; }
.s-activo    { background:#dcfce7; color:#15803d; }
.s-pausado   { background:#fef9c3; color:#92400e; }
.s-finalizado{ background:#f3f4f6; color:#6b7280; }
.filter-btn  { padding:7px 14px; border-radius:7px; font-size:13px; font-weight:500; border:1px solid #e5e7eb; background:#fff; color:#374151; cursor:pointer; text-decoration:none; }
.filter-btn.active, .filter-btn:hover { background:#c8102e; color:#fff; border-color:#c8102e; }
.search-input {
    padding:8px 14px 8px 36px; border:1px solid #e5e7eb; border-radius:8px;
    font-size:13px; color:#111827; background:#fff; outline:none; width:220px;
}
.search-input:focus { border-color:#c8102e; box-shadow:0 0 0 3px rgba(200,16,46,0.1); }
</style>

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
    <div>
        <h1 style="font-size:20px;font-weight:700;color:#111827;margin:0;">Proyectos</h1>
        <p style="font-size:13px;color:#6b7280;margin:4px 0 0;">
            {{ $projects->total() }} proyecto{{ $projects->total() !== 1 ? 's' : '' }} encontrado{{ $projects->total() !== 1 ? 's' : '' }}
        </p>
    </div>
    @can('create', App\Models\Project::class)
    <a href="{{ route('projects.create') }}"
       style="display:flex;align-items:center;gap:6px;background:#c8102e;color:#fff;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;">
        <svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo Proyecto
    </a>
    @endcan
</div>

{{-- Filters --}}
<div style="display:flex;align-items:center;gap:10px;margin-bottom:22px;flex-wrap:wrap;">
    <div style="position:relative;">
        <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);pointer-events:none;" width="14" height="14" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
        <form method="GET" style="display:inline;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar proyecto..." class="search-input"
                   onchange="this.form.submit()">
            @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
        </form>
    </div>
    <a href="{{ route('projects.index') }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">Todos</a>
    <a href="{{ route('projects.index', ['status'=>'activo','search'=>request('search')]) }}" class="filter-btn {{ request('status')==='activo' ? 'active' : '' }}">Activos</a>
    <a href="{{ route('projects.index', ['status'=>'pausado','search'=>request('search')]) }}" class="filter-btn {{ request('status')==='pausado' ? 'active' : '' }}">Pausados</a>
    <a href="{{ route('projects.index', ['status'=>'finalizado','search'=>request('search')]) }}" class="filter-btn {{ request('status')==='finalizado' ? 'active' : '' }}">Finalizados</a>
</div>

{{-- Grid --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
    @forelse($projects as $project)
    @php
        $pct = $project->tasks_count > 0
            ? round(($project->tasks()->where('status','completada')->count() / $project->tasks_count) * 100)
            : 0;
        $sc = ['activo'=>'s-activo','pausado'=>'s-pausado','finalizado'=>'s-finalizado'][$project->status] ?? 's-finalizado';
    @endphp
    <a href="{{ route('projects.show', $project) }}" class="proj-card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;">
            <div style="width:38px;height:38px;border-radius:9px;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="18" height="18" fill="none" stroke="#c8102e" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
            </div>
            <span class="status-badge {{ $sc }}">{{ ucfirst($project->status) }}</span>
        </div>

        <div style="font-size:15px;font-weight:700;color:#111827;margin-bottom:4px;line-height:1.3;">
            {{ $project->name }}
        </div>
        <div style="font-size:12.5px;color:#6b7280;margin-bottom:14px;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
            {{ $project->description ?: 'Sin descripción' }}
        </div>

        <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:8px;overflow:hidden;">
            <div style="height:100%;width:{{ $pct }}%;background:#c8102e;border-radius:3px;"></div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;">
            <span style="font-size:12px;color:#9ca3af;">{{ $pct }}% completado</span>
            <div style="display:flex;align-items:center;gap:4px;">
                <svg width="12" height="12" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span style="font-size:12px;color:#9ca3af;">{{ $project->tasks_count }} tareas</span>
            </div>
        </div>

        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f3f4f6;display:flex;align-items:center;gap:6px;">
            <div style="width:20px;height:20px;border-radius:50%;background:#c8102e;color:#fff;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;flex-shrink:0;">
                {{ strtoupper(substr($project->owner->name ?? '?', 0, 1)) }}
            </div>
            <span style="font-size:12px;color:#6b7280;">{{ $project->owner->name ?? 'Sin dueño' }}</span>
        </div>
    </a>
    @empty
    <div style="grid-column:span 3;text-align:center;padding:60px 20px;">
        <div style="width:56px;height:56px;border-radius:14px;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <svg width="24" height="24" fill="none" stroke="#c8102e" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
        </div>
        <div style="font-size:15px;font-weight:600;color:#374151;margin-bottom:6px;">No hay proyectos</div>
        <div style="font-size:13px;color:#9ca3af;margin-bottom:20px;">
            @can('create', App\Models\Project::class)
                Crea tu primer proyecto para comenzar.
            @else
                No tienes proyectos asignados aún.
            @endcan
        </div>
        @can('create', App\Models\Project::class)
        <a href="{{ route('projects.create') }}"
           style="display:inline-flex;align-items:center;gap:6px;background:#c8102e;color:#fff;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;">
            <svg width="13" height="13" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            Crear primer proyecto
        </a>
        @endcan
    </div>
    @endforelse
</div>

{{-- Pagination --}}
<div>{{ $projects->withQueryString()->links() }}</div>
</x-app-layout>
