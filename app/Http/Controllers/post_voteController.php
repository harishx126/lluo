use App\Models\Post;
use App\Models\post_votes;
use Illuminate\Http\Request;

public function vote(Request $request, Post $post)
{
    $request->validate([
        'type' => 'required|in:1,0',
    ]);

    $user = auth()->user();
    if (!$user) {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }

    $existing = post_votes::where('user_id', $user->id)
                        ->where('post_id', $post->id)
                        ->first();

    if ($existing) {
        if ($existing->type == $request->type) {
            // Same vote: remove it (toggle off)
            $existing->delete();
        } else {
            // Change vote type
            $existing->update(['type' => $request->type]);
        }
    } else {
        // New vote
        post_votes::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
            'type' => $request->type,
        ]);
    }

    // Return updated counts
    $likeCount = $post->post_votes()->where('type', 1)->count();
    $dislikeCount = $post->post_votes()->where('type', 0)->count();

    return response()->json([
        'like_count' => $likeCount,
        'dislike_count' => $dislikeCount,
    ]);
}
