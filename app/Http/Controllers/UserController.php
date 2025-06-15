<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAllUsers();
        return view('index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $this->userService->createUser($request->all());
        return response()->json(['success' => 'User created successfully.']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $this->userService->updateUser($id, $request->all());
        return response()->json(['success' => 'User updated successfully.']);
    }

    public function destroy($id)
    {
        $user = $this->userService->deleteUser($id);
        
        if ($user) {
            return response()->json(['success' => 'User deleted successfully.']);
        }
    
        return response()->json(['error' => 'User not found.'], 404);
    }
    
}