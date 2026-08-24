<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        $d = $r->validate(
            ['name' => 'required|string|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:8']
        );
        $u = User::create(
            [
                'name' => $d['name'],
                'email' => $d['email'],
                'password' => Hash::make($d['password'])
            ]
        );



        return $this->respond($u);
    }
    public function login(Request $r)
    {    
        Log::info("this is laravel role");
        $d = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $u = User::where('email', $d['email'])->first();
        if (!$u || !Hash::check($d['password'], $u->password)) throw ValidationException::withMessages(['email' => 'Invalid credentials']);
        return $this->respond($u);
    }

    public function me(Request $r)
    {
        return $r->user()->load('roles.permissions');
    }
    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Logged out']);
    }
    private function respond($u)
    {
        return response()->json([
            'user' => $u->load('roles.permissions'),
            'token' => $u->createToken('web')->plainTextToken
        ]);
    }
}
