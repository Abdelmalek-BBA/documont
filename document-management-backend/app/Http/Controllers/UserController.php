<?php


namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{

    // public function index()
    // {

    //     return User::all();

    // }

    public function index()
    {
        $users = User::with('roles')->get(); // Fetch all users with their roles
        return response()->json($users);
    }
    
    

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:user,admin,editor',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return response()->json(['user' => $user], 201);
    }
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id); // Find the user by ID
        $role = $request->input('role'); // Get the role from the request
    
        // Validate that the role exists in the system
        if (!Role::where('name', $role)->exists()) {
            return response()->json(['message' => 'Invalid role'], 400);
        }
    
        // Detach existing roles and assign the new role
        $user->syncRoles($role); // Assign the new role
    
        return response()->json(['message' => 'Role updated successfully']);
    }
    
    


    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'User deleted'], 200);
    }
}


