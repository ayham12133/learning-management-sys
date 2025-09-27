<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class CreateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        $user = $this->route('user');
        $userId = $user ? $user->id : null;
        
        return [
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'username' => 'required|string|max:100|unique:users,username,' . $userId,
            'email' => 'required|string|email|max:100|unique:users,email,' . $userId,
            'role' => 'required|in:0,1,2',
            'password' => $userId ? 'nullable|string|confirmed' : [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()    
                    ->mixedCase()   
                    ->numbers()   
                    ->symbols()  
                    ->uncompromised() 
            ],
        ];
    }
}
