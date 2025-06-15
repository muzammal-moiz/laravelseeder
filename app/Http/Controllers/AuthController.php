<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(){
        return view('login');
    }

    public function authuser(Request $request)
{

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6',
    ], [
        'name.equirred' => 'Name is required.',
        'email.required' => 'Email is required.',
        'email.email' => 'Please provide a valid email address.',
        'password.required' => 'Password is required.',
        'password.min' => 'Password must be at least 6 characters',
    ]);
    dd($request->all());
}

    
}