<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:8','confirmed'],
            'role' => ['sometimes', Rule::in(['admin','hr','manager','employee'])],
        ]);
        $user = User::create([...$data, 'password' => Hash::make($data['password'])]);
        return response()->json(['user'=>$user, 'token'=>$user->createToken('mobile-app')->plainTextToken], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email'=>['required','email'],'password'=>['required','string']]);
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password) || !$user->is_active) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are invalid.']]);
        }
        $user->tokens()->delete();
        return response()->json(['user'=>$user, 'token'=>$user->createToken('mobile-app')->plainTextToken]);
    }

    public function me(Request $request) { return $request->user()->load('employee'); }
    public function logout(Request $request) { $request->user()->currentAccessToken()->delete(); return response()->json(['message'=>'Logged out']); }
}
