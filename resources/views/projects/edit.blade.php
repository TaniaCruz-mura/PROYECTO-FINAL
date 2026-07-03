<x-app-layout>
<style>
.form-card { background:#fff; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.08); border:1px solid #e5e7eb; max-width:680px; margin:0 auto; overflow:hidden; }
.form-card-header { background:linear-gradient(135deg,#06b6d4,#0284c7); padding:18px 28px; display:flex; align-items:center; gap:10px; }
.form-card-header h2 { color:#fff; font-size:16px; font-weight:700; margin:0; }
.form-card-body { padding:28px; }
.form-group { margin-bottom:20px; }
.form-label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.form-control { width:100%; padding:10px 14px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; color:#111827; background:#fff; box-sizing:border-box; outline:none; transition:border-color 0.15s,box-shadow 0.15s; font-family:inherit; }
.form-control:focus { border-color:#06b6d4; box-shadow:0 0 0 3px rgba(6,182,212,0.15); }
.form-error { color:#dc2626; font-size:12px; margin-top:4px; display:block; }
.form-footer { display:flex; align-items:center; justify-content:space-between; padding:18px 28px; border-top:1px solid #f3f4f6; background:#f9fafb; }
.btn-submit { display:inline-flex; align-items:center; gap:7px; background:linear-gradient(135deg,#06b6d4,#0284c7); color:#fff; padding:10px 24px; border-radius:8px; font-size:14px; font-weight:600; border:none; cursor:pointer; transition:opacity 0.15s; font-family:inherit; }
.btn-submit:hover { opacity:0.9; }
.btn-cancel { display:inline-flex; align-items:center; gap:6px; color:#6b7280; font-size:13px; font-weight:500; text-decoration:none; padding:8px 14px; border-radius:7px; border:1px solid #e5e7eb; background:#fff; }
.btn-cancel:hover { border-color:#9ca3af; color:#374151; }
.btn-delete { display:inline-flex; align-items:center; gap:6px; color:#dc2626; font-size:13px; font-weight:500; padding:8px 14px; border-radius:7px; border:1px solid #fca5a5; background:#fff; cursor:pointer; font-family:inherit; }
.btn-delete:hover { background:#fee2e2; }
</style>

{{-- Breadcrumb --}}
<div style="margin-bottom:20px;">
    <div style="font-size:12px;color:#9ca3af;">
        <a href="{{ route('projects.index') }}" style="color:#9ca3af;text-decoration:none;">Proyectos</a>
        <span> / </span>
        <a href="{{ route('projects.show',$project) }}" style="color:#9ca3af;text-decoration:none;">{{ $project->name }}</a>
        <span> / </span>
        <span style="color:#374151;font-weight:500;">Editar</span>
    </div>
</div>

<div class="form-card">
    {{-- Header turquesa --}}
    <div class="form-card-header">
        <div style="width:32px;height:32px;background:rgba(255,255,255,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;">
            <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </div>
        <h2>Editar proyecto</h2>
    </div>

    {{-- Formulario --}}
    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PUT')
        <div class="form-card-body">

            <div class="form-group">
                <label class="form-label" for="name">Nombre del proyecto <span style="color:#06b6d4;">*</span></label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $project->name) }}"
                       class="form-control"
                       placeholder="Nombre del proyecto"
                       autocomplete="off">
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Descripción</label>
                <textarea id="description" name="description" rows="4" class="form-control"
                          placeholder="Describe el objetivo del proyecto...">{{ old('description', $project->description) }}</textarea>
                @error('description') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="status">Estado</label>
                <select id="status" name="status" class="form-control">
                    <option value="activo"     @selected(old('status',$project->status) === 'activo')>🟢 Activo</option>
                    <option value="pausado"    @selected(old('status',$project->status) === 'pausado')>🟡 Pausado</option>
                    <option value="finalizado" @selected(old('status',$project->status) === 'finalizado')>⚫ Finalizado</option>
                </select>
                @error('status') <span class="form-error">{{ $message }}</span> @enderror
            </div>

        </div>

        {{-- Footer --}}
        <div class="form-footer">
            <div style="display:flex;gap:8px;">
                <a href="{{ route('projects.show', $project) }}" class="btn-cancel">← Cancelar</a>
                @can('delete', $project)
                <form action="{{ route('projects.destroy',$project) }}" method="POST"
                      onsubmit="return confirm('¿Eliminar este proyecto permanentemente?');" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-delete">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg>
                        Eliminar
                    </button>
                </form>
                @endcan
            </div>
            <button type="submit" class="btn-submit">
                <svg width="14" height="14" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Guardar cambios
            </button>
        </div>
    </form>
</div>
</x-app-layout>
