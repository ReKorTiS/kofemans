<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function register(Request $request){
        $validator = Validator::make($request->all(),[
            'firstname' => 'required|string|regex:/^[А-ЯЁ][а-яё]+$/u',
            'lastname' => 'required|string|regex:/^[А-ЯЁ][а-яё]+$/u',
            'patronymic' => 'required|string|regex:/^[А-ЯЁ][а-яё]+$/u',
            'login' => 'required|string|unique:users,login',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4',
        ]);
        if($validator->fails()){
            return redirect('register')->withErrors($validator);
        }
        $validated = $validator->validated();
        $user = User::create($validated);
        Auth::login($user);
            return redirect()->route('home');
    }
    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'login' => 'required|string',
            'password' => 'required|min:4',
        ]);
        if($validator->fails()){
            return redirect('login')->withErrors($validator);
        };
        $validated = $validator->validated();
        $user = User::where('login', $validated['login'])->first();
        Auth::login($user);
            return redirect()->route('home');
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
            return redirect()->route('home');
    }
}
