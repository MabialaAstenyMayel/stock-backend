<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
//Inscription
    public function register(Request $request){
    
        //Validation des données
        $data =$request->validate([
            'name'=>['required','string','max:255'],
            'email'=>['required','string','max:255','unique:users'],
            'password'=>['required','string','max:8','confirmed'],
        ]);

        //Création de l'utilisateur
        $user=User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>bcrypt($data['password']),
        ]); 

        //Token de l'utilisateur
        $token =$user->createToken('auth_token')->plainTextToken;


        return response()->json([
            'user' => $user,
            'token' => $token, 
        ],201);
    }  

//Connexion
    public function login(Request $request){

        //Validation des identifiants
        $request->validate([
            'email'=>['required','string','max:255','unique:users,email'],
            'password'=>['required','string','max:8','confirmed'],
        ]);

        //Test d'authentification de l'utilisateur
        if (!Auth::attempt($request->only('email', 'password'))){
            return response(['message'=>'Email address or password is incorrect'],401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        $token  = $user->createToken('auth_token')->plainTextToken;
        return response([
            'token' => $token,
            'token_type'=>'Bearer',
        ]);
    }

//Deconnexion
    public function logout(Request $request){ 
        $user = $request->user();
        $user->currentAccessToken()->delete();
        return response()->json(['message'=> 'Successfully logged out']);
    }   
}
   
