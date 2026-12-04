<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view("auth.register");
    }
    public function regPost(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'login' => 'required|string|min:6|regex:/^[a-zA-z0-9]+$/|unique:users,login',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string',
            'password' => 'required|string|min:8',
        ],[
            'login.min'=> 'Логин должен быть длиной больше 6 символов',
            'login.regex'=> 'Логин должен содержать только латинские буквы и цифры',
            'login.unique'=> 'Данный логин уже занят',
            'email.unique'=> 'Данный емайл уже занят',
            'password.min' => 'Пароль должен быть минимум 8 символов'
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('auth');
    }
    public function showAuth()
    {
        return view("auth.auth");
    }
    public function authPost(Request $request)
    {
        $data = $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);
        if (Auth::attempt(['login' => $data['login'], 'password' => $data['password']])){
            $request->session()->regenerate();
                if(Auth::user()->is_admin){
                    return redirect()->route('admin.index');
                }
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['login' => 'Неверный логин или пароль'])->withInput();;
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect()->route('auth');
    }

    
}
