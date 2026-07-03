<x-app-layout>
<style>
/* ===== FONDO ANIMADO ===== */
.profile-bg {
    min-height: 100vh;
    position: relative;
}

/* ===== HEADER BANNER ===== */
.profile-banner {
    background: linear-gradient(135deg, #06b6d4 0%, #0284c7 50%, #22d3ee 100%);
    border-radius: 16px;
    padding: 28px 32px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(6,182,212,0.35);
    animation: fadeUp 0.4s ease both;
}
.profile-banner::before {
    content: '';
    position: absolute; top: -40%; right: -10%;
    width: 280px; height: 280px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
    animation: floatOrb 5s ease-in-out infinite;
}
.profile-banner::after {
    content: '';
    position: absolute; bottom: -30%; left: 20%;
    width: 160px; height: 160px;
    background: rgba(255,255,255,0.06);
    border-radius: 50%;
    animation: floatOrb 7s ease-in-out infinite reverse;
}
@keyframes floatOrb { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
@keyframes fadeUp { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }

.profile-avatar-big {
    width: 72px; height: 72px; border-radius: 50%;
    background: rgba(255,255,255,0.2);
    border: 3px solid rgba(255,255,255,0.5);
    display: flex; align-items: center; justify-content: center;
    font-size: 30px; font-weight: 800; color: #fff;
    flex-shrink: 0; position: relative; z-index: 1;
    box-shadow: 0 0 24px rgba(255,255,255,0.3);
    animation: pulseAvatar 3s ease-in-out infinite;
}
@keyframes pulseAvatar {
    0%,100% { box-shadow: 0 0 20px rgba(255,255,255,0.25); }
    50%      { box-shadow: 0 0 36px rgba(255,255,255,0.5); }
}

/* ===== CARDS ===== */
.profile-card {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 4px 24px rgba(6,182,212,0.12), 0 0 0 1px rgba(6,182,212,0.08);
    transition: box-shadow 0.3s, transform 0.3s;
    animation: fadeUp 0.4s ease both;
}
.profile-card:nth-child(2) { animation-delay: 0.05s; }
.profile-card:nth-child(3) { animation-delay: 0.10s; }
.profile-card:nth-child(4) { animation-delay: 0.15s; }
.profile-card:hover {
    box-shadow: 0 8px 36px rgba(6,182,212,0.25), 0 0 0 1px rgba(6,182,212,0.2);
    transform: translateY(-2px);
}

.card-head {
    padding: 18px 24px;
    border-bottom: 1px solid rgba(6,182,212,0.12);
    background: linear-gradient(90deg, rgba(224,253,255,0.8), rgba(255,255,255,0.8));
    display: flex; align-items: center; gap: 10px;
}
.card-head-icon {
    width: 34px; height: 34px; border-radius: 9px;
    background: linear-gradient(135deg, #22d3ee, #0891b2);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 0 14px rgba(34,211,238,0.5);
}
.card-head-title {
    font-size: 15px; font-weight: 700; color: #0e3a4a;
    font-family: 'Poppins', sans-serif;
}
.card-head-sub { font-size: 12px; color: #64748b; margin-top: 1px; }
.card-body { padding: 24px; }

/* ===== FORM ELEMENTS ===== */
.form-group { margin-bottom: 20px; }
.form-label {
    display: block; font-size: 12.5px; font-weight: 600;
    color: #0e7490; margin-bottom: 7px; text-transform: uppercase; letter-spacing: 0.5px;
}
.form-input {
    width: 100%; padding: 11px 14px;
    border: 1.5px solid #cffafe;
    border-radius: 10px; font-size: 14px; color: #0f172a;
    background: rgba(240,253,255,0.7);
    box-sizing: border-box; outline: none; font-family: inherit;
    transition: all 0.2s;
}
.form-input:focus {
    border-color: #22d3ee;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(34,211,238,0.2), 0 0 16px rgba(34,211,238,0.1);
}
.form-error { color: #dc2626; font-size: 12px; margin-top: 5px; display: block; }

/* ===== BUTTONS ===== */
.btn-save {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, #22d3ee, #0891b2);
    color: #fff; padding: 11px 28px; border-radius: 10px;
    font-size: 14px; font-weight: 600; border: none; cursor: pointer;
    font-family: inherit; transition: all 0.2s;
    box-shadow: 0 4px 16px rgba(34,211,238,0.4);
}
.btn-save:hover {
    opacity: 0.9;
    box-shadow: 0 6px 24px rgba(34,211,238,0.6);
    transform: translateY(-1px);
}
.btn-danger {
    display: inline-flex; align-items: center; gap: 8px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff; padding: 11px 28px; border-radius: 10px;
    font-size: 14px; font-weight: 600; border: none; cursor: pointer;
    font-family: inherit; transition: all 0.2s;
    box-shadow: 0 4px 16px rgba(239,68,68,0.35);
}
.btn-danger:hover {
    box-shadow: 0 6px 24px rgba(239,68,68,0.5);
    transform: translateY(-1px);
}

/* Alert de estado guardado */
.alert-success-inline {
    display: inline-flex; align-items: center; gap: 6px;
    background: #ecfdf5; border: 1px solid #6ee7b7; color: #047857;
    padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 500;
    box-shadow: 0 0 12px rgba(110,231,183,0.3);
    animation: fadeIn 0.3s ease;
}
@keyframes fadeIn { from { opacity:0; } to { opacity:1; } }

/* Role badge */
.role-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 14px; border-radius: 20px; font-size: 12.5px; font-weight: 600;
    background: linear-gradient(135deg, #cffafe, #bae6fd);
    color: #0e7490;
    box-shadow: 0 0 10px rgba(34,211,238,0.3);
}
</style>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

{{-- BANNER DE PERFIL --}}
<div class="profile-banner" style="animation-delay:0s;">
    <div class="profile-avatar-big">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
    <div style="position:relative;z-index:1;">
        <div style="font-family:'Poppins',sans-serif;font-size:22px;font-weight:800;color:#fff;line-height:1.2;">
            {{ Auth::user()->name }}
        </div>
        <div style="font-size:13px;color:rgba(255,255,255,0.8);margin-top:4px;">{{ Auth::user()->email }}</div>
        <div style="margin-top:10px;">
            <span class="role-badge">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                {{ Auth::user()->getRoleNames()->first() ?? 'usuario' }}
            </span>
        </div>
    </div>
</div>

{{-- TARJETA: Información del perfil --}}
<div class="profile-card">
    <div class="card-head">
        <div class="card-head-icon">
            <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
        </div>
        <div>
            <div class="card-head-title">Información de Perfil</div>
            <div class="card-head-sub">Actualiza tu nombre y correo electrónico</div>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('patch')

            @if (session('status') === 'profile-updated')
                <div style="margin-bottom:16px;">
                    <span class="alert-success-inline">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                        ¡Perfil actualizado correctamente!
                    </span>
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="name">Nombre completo</label>
                <input type="text" id="name" name="name" class="form-input"
                       value="{{ old('name', $user->name) }}" autocomplete="name">
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" class="form-input"
                       value="{{ old('email', $user->email) }}" autocomplete="username">
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;">
                <button type="submit" class="btn-save">
                    <svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>

{{-- TARJETA: Cambiar contraseña --}}
<div class="profile-card">
    <div class="card-head">
        <div class="card-head-icon">
            <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
        </div>
        <div>
            <div class="card-head-title">Cambiar Contraseña</div>
            <div class="card-head-sub">Usa una contraseña larga y segura</div>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf @method('put')

            @if (session('status') === 'password-updated')
                <div style="margin-bottom:16px;">
                    <span class="alert-success-inline">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                        ¡Contraseña actualizada correctamente!
                    </span>
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="current_password">Contraseña actual</label>
                <input type="password" id="current_password" name="current_password" class="form-input" autocomplete="current-password">
                @error('current_password') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Nueva contraseña</label>
                <input type="password" id="password" name="password" class="form-input" autocomplete="new-password">
                @error('password') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="password_confirmation">Confirmar nueva contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password">
                @error('password_confirmation') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:24px;">
                <button type="submit" class="btn-save">
                    <svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                    Actualizar contraseña
                </button>
            </div>
        </form>
    </div>
</div>

{{-- TARJETA: Eliminar cuenta --}}
<div class="profile-card">
    <div class="card-head">
        <div class="card-head-icon" style="background:linear-gradient(135deg,#ef4444,#dc2626);box-shadow:0 0 14px rgba(239,68,68,0.4);">
            <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6M10 11v6M14 11v6M9 6V4h6v2"/></svg>
        </div>
        <div>
            <div class="card-head-title" style="color:#dc2626;">Eliminar Cuenta</div>
            <div class="card-head-sub">Esta acción es permanente e irreversible</div>
        </div>
    </div>
    <div class="card-body">
        <p style="font-size:13.5px;color:#64748b;margin:0 0 20px;">
            Al eliminar tu cuenta, todos tus datos, proyectos y tareas asociadas serán eliminados permanentemente.
        </p>
        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('¿Estás segura de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.');">
            @csrf @method('delete')
            <div class="form-group" style="margin-bottom:20px;">
                <label class="form-label" for="del_password">Confirma tu contraseña para continuar</label>
                <input type="password" id="del_password" name="password" class="form-input"
                       style="border-color:#fca5a5;background:rgba(254,242,242,0.6);"
                       placeholder="Tu contraseña actual">
                @error('password', 'userDeletion') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn-danger">
                <svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/></svg>
                Eliminar mi cuenta
            </button>
        </form>
    </div>
</div>
</x-app-layout>
