<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function index(Request $request)
    {
        $query = User::query();
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('firstName', 'like', "%{$search}%")
                  ->orWhere('lastName', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        // Return JSON response for AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'users' => $users,
                'pagination' => $users->links()->render() // render pagination links
            ]);
        }
 
        return view('admin.users.index', compact('users'));
    }

    public function create(){
        return view('admin.users.create');
    }

    public function edit(User $user){
        return view('admin.users.edit', compact('user'));
    }

    public function store(CreateUserRequest $request){
        $user = User::create([
            'firstName'=>$request->firstName,
            'lastName'=>$request->lastName,
            'username'=>$request->username,
            'email'=>$request->email,
            'role'=>$request->role,
            'password'=>Hash::make($request->password)
        ]);
        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    public function update(CreateUserRequest $request, User $user){
        $updateData = [
            'firstName'=>$request->firstName,
            'lastName'=>$request->lastName,
            'username'=>$request->username,
            'email'=>$request->email,
            'role'=>$request->role,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);
        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }
}
