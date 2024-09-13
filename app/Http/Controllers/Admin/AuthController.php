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

        if (!in_array($user->role, ['admin-editor', 'admin-journalist'])) {
            return $this->error('The provided credentials are incorrect.', 403);
        }

        $token = $user->createToken('admin login')->plainTextToken;
        
        return $this->success('Login successful', ['token' => $token], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success('Successfully logged out', null, 200);
    }
}
