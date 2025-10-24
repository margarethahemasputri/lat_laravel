<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // DEBUG: Log request data
        Log::info('Registration started');
        Log::info('Request has file: ' . ($request->hasFile('profile_photo') ? 'YES' : 'NO'));
        
        if ($request->hasFile('profile_photo')) {
            Log::info('File name: ' . $request->file('profile_photo')->getClientOriginalName());
            Log::info('File size: ' . $request->file('profile_photo')->getSize());
        }

        // Validasi
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'nim' => ['required', 'string', 'max:20', 'unique:'.User::class],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        // Handle file upload - SIMPLE VERSION
        $profilePhotoPath = null;
        if ($request->hasFile('profile_photo')) {
            try {
                $profilePhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');
                Log::info('File saved at: ' . $profilePhotoPath);
                
                // Verify file exists
                if (Storage::disk('public')->exists($profilePhotoPath)) {
                    Log::info('File verified in storage: YES');
                } else {
                    Log::error('File not found in storage after save!');
                }
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
            }
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nim' => $request->nim,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'profile_photo' => $profilePhotoPath,
        ]);

        Log::info('User created with profile_photo: ' . ($user->profile_photo ?? 'NULL'));

        event(new Registered($user));
        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}