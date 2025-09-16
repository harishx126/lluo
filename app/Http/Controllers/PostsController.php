<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;  // import your model

class PostsController extends Controller
{
    public function store(Request $request)
    {
         $user = auth()->user();

        if (!$user) {
        // User not logged in
            return redirect()->route('sign-in')->with('error', 'You must be logged in to post.');
    }
        // ✅ validate the input
        $validated = $request->validate([
            
            'content' => 'required|string'
        ]);

        // ✅ save into database
        $post = new Post();
        $post->user_id = auth()->id();
        
        $post->content = $validated['content'];
        $post->save();

        // ✅ return a response (redirect back, or JSON)
        return redirect()->back()->with('success', 'Post created successfully!');
    }
}
