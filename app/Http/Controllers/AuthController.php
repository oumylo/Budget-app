<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function register(Request $request) {

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return response()->json(['message' => 'Inscription réussie'], 201);
    }

     public function login(Request $request) {
         $credentials = $request->only('email', 'password');

         if (Auth::attempt($credentials)) {

             return response()->json(['message' => 'Connexion réussie']);
         }

         return response()->json(['error' => 'Identifiants incorrects'], 401);
     }


    public function logout(Request $request) {
        Auth::logout();
       
        return response()->json(['message' => 'Déconnexion réussie']);
    }
}
