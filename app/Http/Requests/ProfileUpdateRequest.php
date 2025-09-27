<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = auth()->id();
        
        return [
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'headline' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'language' => 'nullable|string|max:10',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'website' => 'nullable|url|max:255',
            'twitter' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'firstName.required' => 'First name is required.',
            'firstName.max' => 'First name may not be greater than 100 characters.',
            'lastName.required' => 'Last name is required.',
            'lastName.max' => 'Last name may not be greater than 100 characters.',
            'headline.max' => 'Headline may not be greater than 255 characters.',
            'description.max' => 'Description may not be greater than 1000 characters.',
            'language.max' => 'Language may not be greater than 10 characters.',
            'profile_image.image' => 'Profile image must be an image.',
            'profile_image.mimes' => 'Profile image must be a file of type: jpeg, png, jpg, gif.',
            'profile_image.max' => 'Profile image may not be greater than 2MB.',
            'website.url' => 'Website must be a valid URL.',
            'website.max' => 'Website may not be greater than 255 characters.',
            'twitter.max' => 'Twitter may not be greater than 255 characters.',
            'linkedin.max' => 'LinkedIn may not be greater than 255 characters.',
            'youtube.max' => 'YouTube may not be greater than 255 characters.',
            'facebook.max' => 'Facebook may not be greater than 255 characters.',
        ];
    }
}
