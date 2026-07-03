<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
 
class AdminUserController extends Controller {
    public function index() {
        $users = User::with('roles')->paginate(10);
        $roles = Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }
 
    public function assignRole(Request $request, User $user) {
        $data = $request->validate(['role' => ['required', 'exists:roles,name']]);
        $user->syncRoles([$data['role']]);
        return back()->with('success', 'Rol actualizado para '.$user->name.'.');
    }
}
 
