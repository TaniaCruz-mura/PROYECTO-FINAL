<x-app-layout>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<style>
.page-title { font-family:'Poppins',sans-serif; font-size:24px; font-weight:800; background:linear-gradient(135deg,#0e3a4a,#0891b2,#22d3ee); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

.admin-card {
    background: rgba(255,255,255,0.92); backdrop-filter:blur(8px);
    border-radius:16px; border:1.5px solid rgba(34,211,238,0.15);
    overflow:hidden; margin-bottom:20px;
    box-shadow: 0 4px 20px rgba(34,211,238,0.1);
    animation: fadeUp 0.4s ease both;
    position: relative;
}
.admin-card::before {
    content:''; position:absolute; top:0; left:0; right:0; height:3px;
    background:linear-gradient(90deg,#22d3ee,#0891b2,#06b6d4,#22d3ee);
    background-size:200% auto; animation:gradientSlide 3s linear infinite;
}
@keyframes gradientSlide { 0%{background-position:0% center;} 100%{background-position:200% center;} }
@keyframes fadeUp { from{opacity:0;transform:translateY(16px);} to{opacity:1;transform:translateY(0);} }

.card-head {
    padding:18px 24px; border-bottom:1px solid rgba(34,211,238,0.12);
    background:linear-gradient(90deg,rgba(224,253,255,0.8),rgba(255,255,255,0.6));
    display:flex; align-items:center; justify-content:space-between;
}
.card-head-title { font-family:'Poppins',sans-serif; font-size:15px; font-weight:700; color:#0e3a4a; display:flex; align-items:center; gap:8px; }

/* USER TABLE */
.user-table { width:100%; border-collapse:collapse; font-size:13px; }
.user-table th { text-align:left; padding:11px 18px; font-size:11px; font-weight:700; color:#0e7490; text-transform:uppercase; letter-spacing:0.5px; border-bottom:1px solid rgba(34,211,238,0.15); background:rgba(224,253,255,0.4); }
.user-table td { padding:13px 18px; color:#374151; border-bottom:1px solid rgba(34,211,238,0.07); vertical-align:middle; }
.user-table tr:hover td { background:rgba(224,253,255,0.35); }
.user-table tr:last-child td { border-bottom:none; }
.user-table tr { transition:background 0.15s; animation:fadeUp 0.4s ease both; }

.user-avatar {
    width:36px; height:36px; border-radius:50%;
    background:linear-gradient(135deg,#22d3ee,#0891b2);
    color:#fff; display:flex; align-items:center; justify-content:center;
    font-size:14px; font-weight:700; flex-shrink:0;
    box-shadow:0 0 12px rgba(34,211,238,0.45);
    transition:transform 0.2s, box-shadow 0.2s;
}
.user-avatar:hover { transform:scale(1.12); box-shadow:0 0 20px rgba(34,211,238,0.7); }

.badge { display:inline-flex; align-items:center; gap:4px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }
.badge-admin  { background:linear-gradient(135deg,#fee2e2,#fecaca); color:#dc2626; box-shadow:0 0 8px rgba(220,38,38,0.2); }
.badge-lider  { background:linear-gradient(135deg,#dbeafe,#bfdbfe); color:#1d4ed8; box-shadow:0 0 8px rgba(59,130,246,0.2); }
.badge-colab  { background:linear-gradient(135deg,#d1fae5,#a7f3d0); color:#047857; box-shadow:0 0 8px rgba(5,150,105,0.2); }
.badge-invit  { background:linear-gradient(135deg,#f3f4f6,#e5e7eb); color:#6b7280; }
.badge-none   { background:#f9fafb; color:#9ca3af; border:1px dashed #d1d5db; }

/* ROLE SELECT FORM */
.role-form { display:flex; align-items:center; gap:8px; }
.role-select {
    padding:7px 12px; border:1.5px solid rgba(34,211,238,0.3); border-radius:9px;
    font-size:12.5px; color:#0e3a4a; background:rgba(240,253,255,0.8);
    outline:none; cursor:pointer; font-family:inherit; transition:all 0.2s;
}
.role-select:focus { border-color:#22d3ee; box-shadow:0 0 0 3px rgba(34,211,238,0.2); }
.btn-assign {
    display:inline-flex; align-items:center; gap:5px;
    background:linear-gradient(135deg,#22d3ee,#0891b2);
    color:#fff; padding:7px 16px; border-radius:9px;
    font-size:12.5px; font-weight:600; border:none; cursor:pointer;
    font-family:inherit; transition:all 0.2s;
    box-shadow:0 3px 12px rgba(34,211,238,0.35);
}
.btn-assign:hover { box-shadow:0 5px 20px rgba(34,211,238,0.6); transform:translateY(-1px); }

/* STATS ROW */
.stats-mini { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:22px; }
.stat-mini {
    background:rgba(255,255,255,0.88); backdrop-filter:blur(6px);
    border-radius:14px; padding:16px 18px;
    border:1.5px solid rgba(34,211,238,0.15);
    display:flex; align-items:center; gap:12px;
    transition:all 0.3s; animation:fadeUp 0.4s ease both;
    box-shadow:0 2px 12px rgba(34,211,238,0.08);
}
.stat-mini:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(34,211,238,0.2); border-color:rgba(34,211,238,0.35); }
.stat-mini-icon { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.stat-mini-val { font-family:'Poppins',sans-serif; font-size:22px; font-weight:800; color:#0e3a4a; line-height:1; }
.stat-mini-label { font-size:11.5px; color:#64748b; font-weight:500; margin-top:2px; }
</style>

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;">
    <div>
        <div class="page-title">👥 Administración de Usuarios</div>
        <p style="font-size:13px;color:#0891b2;margin:5px 0 0;font-weight:500;">Gestiona roles y permisos de todos los usuarios</p>
    </div>
    <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:6px;color:#0891b2;font-size:13px;font-weight:600;text-decoration:none;padding:8px 16px;border-radius:9px;border:1.5px solid rgba(34,211,238,0.3);background:rgba(240,253,255,0.8);">
        ← Dashboard
    </a>
</div>

{{-- Stats mini --}}
@php
    $totalUsers  = \App\Models\User::count();
    $admins      = \App\Models\User::role('admin')->count();
    $lideres     = \App\Models\User::role('lider')->count();
    $colabs      = \App\Models\User::role('colaborador')->count();
@endphp
<div class="stats-mini">
    <div class="stat-mini" style="animation-delay:0.05s;">
        <div class="stat-mini-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);">
            <svg width="20" height="20" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        </div>
        <div><div class="stat-mini-val">{{ $totalUsers }}</div><div class="stat-mini-label">Total usuarios</div></div>
    </div>
    <div class="stat-mini" style="animation-delay:0.10s;">
        <div class="stat-mini-icon" style="background:linear-gradient(135deg,#fee2e2,#fecaca);">
            <svg width="20" height="20" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
        </div>
        <div><div class="stat-mini-val">{{ $admins }}</div><div class="stat-mini-label">Administradores</div></div>
    </div>
    <div class="stat-mini" style="animation-delay:0.15s;">
        <div class="stat-mini-icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);">
            <svg width="20" height="20" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2l2.2 6.6L21 11l-6.8 2.4L12 20l-2.2-6.6L3 11z"/></svg>
        </div>
        <div><div class="stat-mini-val">{{ $lideres }}</div><div class="stat-mini-label">Líderes</div></div>
    </div>
    <div class="stat-mini" style="animation-delay:0.20s;">
        <div class="stat-mini-icon" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);">
            <svg width="20" height="20" fill="none" stroke="#047857" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
        </div>
        <div><div class="stat-mini-val">{{ $colabs }}</div><div class="stat-mini-label">Colaboradores</div></div>
    </div>
</div>

{{-- Tabla de usuarios --}}
<div class="admin-card">
    <div class="card-head">
        <div class="card-head-title">
            <svg width="18" height="18" fill="none" stroke="#0891b2" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            Lista de usuarios
        </div>
        <span style="font-size:12.5px;color:#64748b;font-weight:500;">{{ $users->total() }} usuarios registrados</span>
    </div>

    <table class="user-table">
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Email</th>
                <th>Rol actual</th>
                <th>Proyectos</th>
                <th>Registrado</th>
                <th>Cambiar rol</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            @php
                $rol = $u->getRoleNames()->first() ?? null;
                $badgeClass = match($rol) {
                    'admin'        => 'badge-admin',
                    'lider'        => 'badge-lider',
                    'colaborador'  => 'badge-colab',
                    'invitado'     => 'badge-invit',
                    default        => 'badge-none',
                };
                $rolIcon = match($rol) {
                    'admin'       => '🔴',
                    'lider'       => '🔵',
                    'colaborador' => '🟢',
                    'invitado'    => '⚪',
                    default       => '➕',
                };
            @endphp
            <tr style="animation-delay:{{ $loop->index * 0.04 }}s;">
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="user-avatar">{{ strtoupper(substr($u->name,0,1)) }}</div>
                        <div>
                            <div style="font-weight:600;color:#0e3a4a;">{{ $u->name }}</div>
                            <div style="font-size:11px;color:#94a3b8;">#{{ $u->id }}</div>
                        </div>
                    </div>
                </td>
                <td style="color:#64748b;">{{ $u->email }}</td>
                <td>
                    @if($rol)
                        <span class="badge {{ $badgeClass }}">{{ $rolIcon }} {{ $rol }}</span>
                    @else
                        <span class="badge badge-none">sin rol</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:6px;">
                        <span style="font-family:'Poppins',sans-serif;font-size:16px;font-weight:700;color:#0891b2;">{{ $u->projects()->count() }}</span>
                        <span style="font-size:11px;color:#94a3b8;">proyectos</span>
                    </div>
                </td>
                <td style="color:#94a3b8;font-size:12px;">{{ $u->created_at->format('d/m/Y') }}</td>
                <td>
                    <form action="{{ route('admin.users.assignRole', $u) }}" method="POST" class="role-form">
                        @csrf
                        <select name="role" class="role-select">
                            @foreach($roles as $role)
                            <option value="{{ $role->name }}" @selected($u->hasRole($role->name))>
                                {{ ucfirst($role->name) }}
                            </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-assign">
                            <svg width="12" height="12" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                            Asignar
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="padding:16px 20px;border-top:1px solid rgba(34,211,238,0.1);background:rgba(224,253,255,0.3);">
        {{ $users->links() }}
    </div>
</div>

{{-- Leyenda de roles --}}
<div class="admin-card" style="animation-delay:0.3s;">
    <div class="card-head">
        <div class="card-head-title">📋 Descripción de roles</div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:0;">
        @foreach([
            ['admin','🔴','Administrador','Ver, editar y eliminar cualquier proyecto y tarea del sistema. Gestionar usuarios y roles.','#fee2e2','#dc2626'],
            ['lider','🔵','Líder de Proyecto','Crear proyectos, gestionar miembros, crear y asignar tareas de sus proyectos.','#dbeafe','#1d4ed8'],
            ['colaborador','🟢','Colaborador','Ver proyectos asignados, crear tareas propias y comentar.','#d1fae5','#047857'],
            ['invitado','⚪','Invitado','Solo lectura de proyectos asignados. Puede comentar pero no editar.','#f3f4f6','#6b7280'],
        ] as [$r,$emoji,$nombre,$desc,$bg,$color])
        <div style="padding:20px;border-right:1px solid rgba(34,211,238,0.1);last:border-right:none;">
            <div style="font-size:22px;margin-bottom:8px;">{{ $emoji }}</div>
            <div style="font-weight:700;color:{{ $color }};font-size:13.5px;margin-bottom:6px;">{{ $nombre }}</div>
            <div style="font-size:12px;color:#64748b;line-height:1.5;">{{ $desc }}</div>
        </div>
        @endforeach
    </div>
</div>
</x-app-layout>
