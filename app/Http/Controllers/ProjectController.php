<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\{StoreProjectRequest, UpdateProjectRequest};
use App\Models\Project;
use Illuminate\Http\Request;
 
class ProjectController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        $query = $user->hasRole('admin') ? Project::query() : $user->projects()->getQuery();
        if ($request->filled('status')) $query->where('status', $request->string('status'));
        if ($request->filled('search')) $query->where('name', 'like', '%'.$request->string('search').'%');
        $projects = $query->withCount('tasks')->latest()->paginate(9)->withQueryString();
        return view('projects.index', compact('projects'));
    }
 
    public function create() {
        $this->authorize('create', Project::class);
        return view('projects.create');
    }
 
    public function store(StoreProjectRequest $request) {
        $project = Project::create([...$request->validated(), 'owner_id' => $request->user()->id]);
        $project->members()->attach($request->user()->id, ['project_role' => 'lider']);
        return redirect()->route('projects.show', $project)->with('success', 'Proyecto creado correctamente.');
    }
 
    public function show(Project $project) {
        $this->authorize('view', $project);
        $project->load(['owner', 'members', 'tasks.assignee']);
        $tasksQuery = $project->tasks()->with('assignee');
        if (request()->filled('status')) $tasksQuery->where('status', request()->string('status'));
        if (request()->filled('priority')) $tasksQuery->where('priority', request()->string('priority'));
        $tasks = $tasksQuery->latest()->paginate(8)->withQueryString();
        return view('projects.show', compact('project', 'tasks'));
    }
 
    public function edit(Project $project) {
        $this->authorize('update', $project);
        return view('projects.edit', compact('project'));
    }
 
    public function update(UpdateProjectRequest $request, Project $project) {
        $project->update($request->validated());
        return redirect()->route('projects.show', $project)->with('success', 'Proyecto actualizado correctamente.');
    }
 
    public function destroy(Project $project) {
        $this->authorize('delete', $project);
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Proyecto eliminado (soft delete).');
    }
}
