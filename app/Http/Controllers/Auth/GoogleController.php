<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }
    public function generateUsernameTag($baseName)
{
    do {
        $tag = $baseName . rand(1000, 9999);
    } while (User::where('username_tag', $tag)->exists());

    return $tag;
}
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();
            $avatar = $googleUser->avatar;
           $noSpaces = str_replace(' ', '', $googleUser->getName());
            $baseUsername = strtolower($noSpaces);
            $filteredUsername = preg_replace('/[^a-zA-Z0-9_]/', '', $baseUsername);
            $usernameTag = $this->generateUsernameTag($filteredUsername);   
        // Check if user already exists
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt(rand(100000, 999999)), // random password
                 'profile_pic'=>$avatar,
                 'username_tag' => $usernameTag,
            ]
        );

        Auth::login($user, true);

        return redirect('/'); // or wherever you want
    }
}
