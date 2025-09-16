<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;  // import your model

class ForumController extends Controller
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
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        // ✅ save into database
        $post = new Post();
        $post->user_id = auth()->id();
        $post->title = $validated['title'];
        $post->content = $validated['content'];
        $post->save();

        // ✅ return a response (redirect back, or JSON)
        return redirect()->back()->with('success', 'Post created successfully!');
    }
}
