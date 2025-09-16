<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Post;

class ProfileController extends Controller
{
public function show(Request $request, $username_tag)
{
  $user = User::select('id', 'name', 'username_tag', 'created_at', 'profile_pic')
            ->where('username_tag', $username_tag)
            ->firstOrFail();
            
    

    // If user not found → show custom page
    if (!$user) {
        return response()->view('profile.partials.profileNotFound', [], 404);
    }

    if ($request->ajax()) {
        return view('partials.profile', compact('user'));
    }

    return view('profile.partials.profile', compact('user'));
}


}
