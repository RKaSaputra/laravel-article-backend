<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Traits\ResponseAPI;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use ResponseAPI;

    public function login(Request $request)
    {
        if (Auth::check()) {
            return $this->error('You are already logged in.', 403);
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if ($user->role !== 'admin') {
            return $this->error('You are not authorized to login as admin.', 403);
        }

        $token = $user->createToken('admin login')->plainTextToken;
        
        return $this->success('Login successful', ['token' => $token], 200);
    }

    public function register(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'role' => 'in:guest,user,admin',
        ]);

        $data = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'permission' => $this->setPermissions($request->role ?? 'user'),
        ]);

        return $this->success('User Created Successfully.', $data, 200);
    }

    private function setPermissions($role)
    {
        switch ($role) {
            case 'admin':
                return [
                    'can_create_article' => true,
                    'can_approve_article' => true,
                ];
            default:
                return [
                    'can_create_article' => false,
                    'can_approve_article' => false,
                ];
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success('Successfully logged out', null, 200);
    }
}
