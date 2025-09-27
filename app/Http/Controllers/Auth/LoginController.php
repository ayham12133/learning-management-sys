<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    
    public function login(LoginRequest $request){

        if (Auth::attempt($request->only('email', 'password'))) {

            $user = Auth::user();
            return redirect()->intended(route('welcome'))->with('success', 'You are In');
                    
        } else {
            return redirect()->route('login')->with('error', 'email or password is wrong');
        }
    }
}
