<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\{StoreTaskRequest, UpdateTaskRequest};
use App\Models\{Project, Task};
use Illuminate\Http\Request;
 
class TaskController extends Controller {
    public function create(Project $project) {
        $this->authorize('create', [Task::class, $project]);
        return view('tasks.create', compact('project'));
    }
 
    public function store(StoreTaskRequest $request, Project $project) {
        $project->tasks()->create($request->validated());
        return redirect()->route('projects.show', $project)->with('success', 'Tarea creada correctamente.');
    }
 
    public function edit(Project $project, Task $task) {
        $this->authorize('update', $task);
        return view('tasks.edit', compact('project', 'task'));
    }
 
    public function update(UpdateTaskRequest $request, Project $project, Task $task) {
        $task->update($request->validated());
        return redirect()->route('projects.show', $project)->with('success', 'Tarea actualizada correctamente.');
    }
 
    public function destroy(Project $project, Task $task) {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('projects.show', $project)->with('success', 'Tarea eliminada (soft delete).');
    }
 
    public function status(Request $request, Task $task) {
        $this->authorize('changeStatus', $task);
        $request->validate(['status' => ['required', 'in:pendiente,en_progreso,completada']]);
        $task->update(['status' => $request->string('status')]);
        return back()->with('success', 'Estado de la tarea actualizado.');
    }
 
    public function assign(Request $request, Task $task) {
        $this->authorize('assign', $task);
        $request->validate(['assignee_id' => ['nullable', 'exists:users,id']]);
        $task->update(['assignee_id' => $request->input('assignee_id')]);
        return back()->with('success', 'Tarea reasignada correctamente.');
    }
}
 
