<?php
 
namespace App\Http\Controllers;
 
use App\Models\Project;
use Illuminate\Http\Request;
 
class MemberController extends Controller {
    public function store(Request $request, Project $project) {
        $this->authorize('manageMembers', $project);
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'project_role' => ['required', 'in:lider,colaborador,invitado'],
        ]);
        $project->members()->syncWithoutDetaching([
            $data['user_id'] => ['project_role' => $data['project_role']],
        ]);
        return back()->with('success', 'Miembro agregado correctamente.');
    }
 
    public function destroy(Project $project, $userId) {
        $this->authorize('manageMembers', $project);
        $project->members()->detach($userId);
        return back()->with('success', 'Miembro eliminado del proyecto.');
    }
}
 
