<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use function response;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        if (Auth::check()) {
            return response()->json([
                'message' => 'You are already logged in.',
            ], 403);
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

        return $user->createToken('user login')->plainTextToken;        
    }

    public function register(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'unique:users|required|email',
            'password' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'permission' => $this->setPermissions($request->role ?? 'user'),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User Created Successfully',
            'token' => $user->createToken('token-name', ['server:update'])->plainTextToken
            ], 200);    
    }

    private function setPermissions($role)
    {
        switch ($role) {
            case 'admin':
                return [
                    'can_create_article' => true,
                    'can_approve_article' => true,
                ];
            default :
                return [
                    'can_create_article' => false,
                    'can_approve_article' => false,
                ];
        }
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json(['message' => 'Successfully logged out']);
    }
}