<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostVote;
use Illuminate\Http\Request;

class PostVoteController extends Controller
{
    public function vote(Request $request, Post $post)
{
    $request->validate(['type' => 'nullable|in:0,1']); // allow null

    $user = auth()->user();
    if (!$user) return response()->json(['error' => 'Unauthenticated'], 401);

    if ($request->type === null) {
        // Remove existing vote
        $post->votes()->where('user_id', $user->id)->delete();
    } else {
        // Create or update vote
        $post->votes()->updateOrCreate(
            ['user_id' => $user->id],
            ['type' => $request->type]
        );
    }

    // Recount
    $likes = $post->votes()->where('type', 1)->count();
    $dislikes = $post->votes()->where('type', 0)->count();

    // Update post table
    $post->likes = $likes;
    $post->dislikes = $dislikes;
    $post->save();

    return response()->json(['likes' => $likes, 'dislikes' => $dislikes]);
}


}
