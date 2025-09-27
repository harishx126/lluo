<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    public function generateUsernameTag($baseName)
{
    do {
        $tag = $baseName . rand(1000, 9999);
    } while (User::where('username_tag', $tag)->exists());

    return $tag;
}

    public function store(Request $request)
    {
        try {
             $validated = $request->validate([
                'name1' => 'required|string|max:255',
                'name2' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ]);
// Generate random background color// Generate random dark background color
$bgColor = sprintf('%06X', mt_rand(0, 0x7F7F7F)); // Max 127 for R,G,B to keep it dark

// Text color is always white
$textColor = 'FFFFFF';


// Generate profile pic URL

            $name = $request->input('name1') . ' ' . $request->input('name2');
            $firstInitial = strtoupper(substr($request->input('name1'), 0, 1));
            $lastInitial = strtoupper(substr($request->input('name2'), 0, 1));
            $profilePic = "https://placehold.co/150x150/{$bgColor}/{$textColor}?text={$firstInitial}{$lastInitial}";

            $noSpaces = str_replace(' ', '', $name);
            $baseUsername = strtolower($noSpaces);
            $filteredUsername = preg_replace('/[^a-zA-Z0-9_]/', '', $baseUsername);
            $usernameTag = $this->generateUsernameTag($filteredUsername);   
            
            $user = User::create([
                'name' => $name,
                'username_tag' => $usernameTag,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'profile_pic' => $profilePic,
            ]);

            Log::info('User registered:', $user->toArray());

            return response()->json(['message' => 'User registered!', 'user' => $user], 201);

        } catch (ValidationException $ve) {
            // Catch validation error (like email exists)
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $ve->errors()
            ], 422);

        } catch (\Exception $e) {
            // Catch other general errors
            Log::error('Registration failed: ' . $e->getMessage());
            return response()->json(['error' => 'Registration failed.'], 500);
        }
    }
}
