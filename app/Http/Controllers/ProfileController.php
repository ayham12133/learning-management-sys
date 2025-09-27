<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    
    public function edit()
    {
        return view('profile', [
            'user' => Auth::user(),
        ]);
    }

    
    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::user();
        
        
        if ($request->hasFile('profile_image')) {
            // Delete old profile image if exists
            if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }
            
            
            $image = $request->file('profile_image');
            $fileName = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $imageName = 'user_profile_img/' . $fileName;
            
            Storage::disk('public')->putFileAs('user_profile_img', $image, $fileName);
            
            $user->profile_image = $imageName;
        }

        // Update user data
        $user->update([
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'headline' => $request->headline,
            'description' => $request->description,
            'language' => $request->language,
            'website' => $request->website,
            'twitter' => $request->twitter,
            'linkedin' => $request->linkedin,
            'youtube' => $request->youtube,
            'facebook' => $request->facebook,
        ]);

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
    
    public function deleteImage()
    {
        $user = Auth::user();
        
        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            Storage::disk('public')->delete($user->profile_image);
            $user->update(['profile_image' => null]);
            
            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Profile image deleted successfully!']);
            }
            
            return redirect()->route('profile')->with('success', 'Profile image deleted successfully!');
        }
        
        if (request()->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'No profile image to delete.']);
        }
        
        return redirect()->route('profile')->with('error', 'No profile image to delete.');
    }
}
