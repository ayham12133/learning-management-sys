<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function register(RegisterRequest $request){
        $user = User::create([
            'firstName'=>$request->firstName,
            'lastName'=>$request->lastName,
            'username'=>$request->username,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
 
        ]);
        
        Auth::login($user);

        return redirect()->intended(route('welcome'))->with('success','Account has been created successfully!');
    }
}