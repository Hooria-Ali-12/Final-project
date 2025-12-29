<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(){ return view('auth.login'); }
    public function login(Request $request){
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)){ return redirect('/lost-items'); }
        return redirect()->back()->withErrors(['Invalid credentials']);
    }

    public function registerForm(){ return view('auth.register'); }
    public function register(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password)
        ]);
        Auth::login($user);
        return redirect('/lost-items');
    }

    public function logout(){ Auth::logout(); return redirect('/'); }
}
