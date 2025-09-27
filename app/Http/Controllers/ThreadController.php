<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File; // Add this at the top if not already
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\Attachment;
use App\Models\Media;
use App\Models\Category;
use App\Models\CodeBase;

class ThreadController extends Controller
{
    public function store(Request $request)
{
    $user = auth()->user();
    $userId = auth()->id();
    if (!$user) {
        //return redirect()->route('sign-in')->with('error', 'You must be logged in to post.');
        return response()->json(['error' => 'Unauthenticated'], 401);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'category' => 'required|integer'
    ]);

    // Create thread
    $thread = Thread::create([
        'user_id' => $user->id,
        'title' => $validated['title'],
        'category_id' => $validated['category']
    ]);

    // Create first post
    $post = Post::create([
        'thread_id' => $thread->id,
        'user_id' => $user->id,
        'content' => $validated['content'],
        'attachments_count' => 2,
        'medias_count' => 0    
    ]);
$this->storePostFiles($userId, 'null', $post->id);

    return response()->json([
        'username' => $user->name,
        'thread' => $thread,
        'post' => $post
    ]);
}



public function index(Request $request)
{
    $sort = $request->query('sort', 'likes');       // default: likes
    $categoryId = $request->query('category');      // optional category filter
    $timeFilter = $request->query('time');          // optional time filter

    $threads = Thread::select('threads.*')
        ->withCount('posts')
        ->join('posts as p', 'p.thread_id', '=', 'threads.id')
        ->whereRaw('p.id = (select id from posts where thread_id = threads.id order by created_at asc limit 1)')
        ->with(['posts.media', 'category']);

    // ✅ Category filter
    if ($categoryId) {
        $threads->where('threads.category_id', $categoryId);
    }

    // ✅ Time filter
    if ($timeFilter) {
        switch ($timeFilter) {
            case '1h':
                $threads->where('threads.created_at', '>=', now()->subHour());
                break;
            case '10h':
                $threads->where('threads.created_at', '>=', now()->subHours(10));
                break;
            case '24h':
                $threads->where('threads.created_at', '>=', now()->subDay());
                break;
            case '7d':
                $threads->where('threads.created_at', '>=', now()->subDays(7));
                break;
            case '1m':
                $threads->where('threads.created_at', '>=', now()->subMonth());
                break;
            case '1y':
                $threads->where('threads.created_at', '>=', now()->subYear());
                break;
        }
    }

    // ✅ Sorting
    switch ($sort) {
        case 'latest':
            $threads->orderByDesc('p.created_at');
            break;

        case 'oldest':
            $threads->orderBy('p.created_at');
            break;

        case 'replies': 
            $threads = Thread::withCount('posts')
                ->with(['posts.media', 'category']);
            
            if ($categoryId) {
                $threads->where('threads.category_id', $categoryId);
            }
            if ($timeFilter) {
                // apply again for replies
                $threads = self::applyTimeFilter($threads, $timeFilter);
            }

            $threads->orderByDesc('posts_count');
            break;

        case 'liked':
        default:
            $threads->orderByDesc('p.likes')
                    ->orderBy('p.created_at');
            break;
    }
$categoryName = null;
if ($categoryId) {
    $categoryModel = Category::find($categoryId);
    $categoryName = $categoryModel?->name;
}
    $threads = $threads->paginate(5)->appends([
        'sort'     => $sort,
        'category' => $categoryId,
        'time'     => $timeFilter,
    ]);

    // collect media for first post
    $firstPostMedia = $threads->mapWithKeys(function ($thread) {
        $firstPost = $thread->posts->first();

        if ($firstPost) {
            $media = $firstPost->media->map(function ($media) {
                return [
                    'type'  => str_starts_with($media->mime_type, 'video/') ? 'video' : 'image',
                    'src' => "https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{$media->path}",

                    'title' => $media->file_name ?? 'Untitled',
                ];
            });

            return [$thread->id => $media];
        }

        return [$thread->id => collect([])];
    });

    if ($request->expectsJson()) {
        
        // 1. Use the Paginator's official method to generate the full next page URL.
        $nextUrl = $threads->nextPageUrl();
        
        // 2. ONLY if a URL exists AND the request came over HTTPS (as reported by the proxy)
        // do we force the protocol to HTTPS.
        if ($nextUrl && $request->secure()) {
            $nextUrl = str_replace('http://', 'https://', $nextUrl);
        }
        
        return response()->json([
            'html'     => view('layouts.forum.forumPartials.thread-cards', [
                'threads'    => $threads,
                'slidesData' => $firstPostMedia,
            ])->render(),
            // 3. Pass the corrected URL to the frontend.
            'nextPage' => $nextUrl, 
        ]);
    }


    return view('layouts.forum.forum', [
        'threads'    => $threads,
        'slidesData' => $firstPostMedia,
        'sort'       => $sort,
        'category'   => $categoryName,
        'time'       => $timeFilter,
    ]);
}

/**
 * Helper to apply time filter in multiple places (latest/replies/etc.)
 */
private static function applyTimeFilter($query, $timeFilter)
{
    switch ($timeFilter) {
        case '1h': return $query->where('threads.created_at', '>=', now()->subHour());
        case '10h': return $query->where('threads.created_at', '>=', now()->subHours(10));
        case '24h': return $query->where('threads.created_at', '>=', now()->subDay());
        case '7d': return $query->where('threads.created_at', '>=', now()->subDays(7));
        case '1m': return $query->where('threads.created_at', '>=', now()->subMonth());
        case '1y': return $query->where('threads.created_at', '>=', now()->subYear());
        default: return $query;
    }
}





public function destroyThread(Thread $thread)
{
    if ($thread->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $s3 = Storage::disk('s3');
    $prefix = "uploads/posts/{$thread->posts->first()->id}/"; // ✅ thread-specific root

    // Get all files inside the thread's folder
    $files = $s3->allFiles($prefix);

    if (!empty($files)) {
        $s3->delete($files); // ✅ delete all files
    }

    // Optionally: clean up "directories" (not required in S3, but keeps things neat)
    $directories = $s3->allDirectories($prefix);
    foreach ($directories as $dir) {
        $s3->deleteDirectory($dir);
    }

    // Finally delete the thread record (cascade handles relations)
    $thread->delete();

    return response()->json(['success' => true]);
}



public function destroyPost(Post $post)
{
    // ✅ Ensure only owner can delete
    if ($post->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    // ✅ Cascade takes care of votes, medias etc.
    $post->delete();

    return response()->json(['success' => true]);
}



public function showReply(Thread $thread, $slug = null)
{
    // Eager load posts with their media + attachments + codes
    $thread->load('posts.media','posts.attachments','posts.CodeBase');

    if ($slug !== $thread->slug) {
        return redirect()->route('forum.reply', [
            'thread' => $thread->id,
            'slug'   => $thread->slug
        ]);
    }

    $authorPost = $thread->posts->where('reply_id', null)->first();
    $replies = $thread->posts->whereNotNull('reply_id')->sortBy('created_at');

    // Media
    $PostMedia = $thread->posts->mapWithKeys(function ($post) {
        $media = $post->media->map(function ($media) {
            return [
                'type'  => str_starts_with($media->mime_type, 'video/') ? 'video' : 'image',
                 'src' => "https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{$media->path}",
                'title' => $media->file_name ?? 'Untitled',
            ];
        });
        return [$post->id => $media];
    });

    // Attachments
    $PostAttachments = $thread->posts->mapWithKeys(function ($post) {
        $attachments = $post->attachments->map(function ($attachment) {
            return [
                'type'  => $attachment->file_type ?? 'file',
                'src'   => asset('storage/' . $attachment->file_path),
                'title' => $attachment->file_name ?? 'Untitled',
                'size'  => $attachment->size ?? 'undefined'
            ];
        });
        return [$post->id => $attachments];
    });

    // Codes
    $PostCodes = $thread->posts->mapWithKeys(function ($post) {
        $codes = $post->CodeBase->map(function ($code) {
            return $this->get_codes($code->file_path);
        });
        return [$post->id => $codes];
    });

    $allPostsEA = $thread->posts
        ->whereNotNull('reply_id')
        ->where('reply_id', '!=', $authorPost->id);

    return view('layouts.forum.reply', compact(
        'thread',
        'authorPost',
        'replies',
        'allPostsEA',
        'PostMedia',
        'PostAttachments',
        'PostCodes' // 👈 don't forget this
    ));
}

private function get_codes($path)
{
    // Check if file exists in S3
    if (!\Storage::disk('s3')->exists($path)) {
        return null;
    }

    // Get file contents
    return \Storage::disk('s3')->get($path);
}

public function loadReplies(Request $request, Post $post)
{
    $loadedCount = $request->query('loaded', 0);
    $limit = 10; // How many replies to load per request

    // Eager load the relationships we need to avoid N+1 query problems.
    $replies = Post::where('parent_post_id', $post->id)
    ->with(['user', 'votes', 'media']) // add media here
    ->orderBy('created_at')
    ->skip($loadedCount)
    ->take($limit)
    ->get();
$totalReplies = Post::where('parent_post_id', $post->id)->count();


    $userId = auth()->id();
   $PostMedia = $replies->mapWithKeys(function ($post) {
        $media = $post->media->map(function ($media) {
            return [
                'type'  => str_starts_with($media->mime_type, 'video/') ? 'video' : 'image',
                 'src' => "https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{$media->path}",
                'title' => $media->file_name ?? 'Untitled',
            ];
        });

        return [$post->id => $media];
    });
    // *** THIS IS THE CRUCIAL PART THAT WAS MISSING ***
    // We must process the collection to add the current user's vote status.
$repliesWithVoteStatus = $replies->map(function ($reply) use ($userId) {
    if ($userId) {
        $vote = $reply->votes->firstWhere('user_id', $userId);
        $reply->user_vote = $vote ? $vote->type : null;
    } else {
        $reply->user_vote = null;
    }
   $parentUserName = $reply->parent?->user?->name;

    
    return [
        'id' => $reply->id,
        'content' => $reply->content,
        'likes'=>$reply->likes,
        'dislikes'=>$reply->dislikes,
        'created_at' => $reply->created_at,
        'reply_to'=>$parentUserName,
        'user_vote' => $reply->user_vote,
       'reply_id'=>$reply->reply_id,
       'attachment_count'=>$reply->attachment_count,
       'media_count'=>$reply->media_count,
       'parent_post_id'=>$reply->parent_post_id,
      
        
        'media_files' => $reply->media->map(function ($media) {
            return [
                'type'  => str_starts_with($media->mime_type, 'video/') ? 'video' : 'image',
                 'src' => "https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{$media->path}",
                'title' => $media->file_name ?? 'Untitled',
            ];
        }),
        // You can decide how much of the user to expose
        'user' => [
            'id' => $reply->user->id,
            'name' => $reply->user->name,
            // ⚠️ Don't send email, password, etc.
        ],
    ];
});



    return response()->json(['replywithstatus' => $repliesWithVoteStatus,'PostMedia'=>$PostMedia,'total'   => $totalReplies,
    'loaded'  => $loadedCount + $replies->count()]);
}



public function storeReply(Request $request, Thread $thread)
{
try {
$validated = $request->validate([
    'content' => 'required|string',
    'thread_id' => 'required|exists:threads,id',
    'reply_id' => 'nullable|exists:posts,id',
    'parent_post_id'=>'nullable|exists:posts,id',
]);


$user = auth()->user();
if (!$user) {
return redirect()->route('sign-in')->with('error', 'You must be logged in to reply.');
}
$userId = auth()->id();
$post =Post::create([
    'user_id' => $userId,
    'content' => $validated['content'],
    'thread_id' => $validated['thread_id'],
    'reply_id' => $validated['reply_id'] ?? null,
    'parent_post_id' => $validated['parent_post_id'] ?? null,
    'attachments_count' => 0,
    'medias_count' => 0    
]);
$this->storePostFiles($userId, $validated['thread_id'], $post->id);

return response()->json(['success' => true, 'message' => 'Reply added successfully']);

} catch (\Exception $e) {
Log::error('Reply store error: ' . $e->getMessage());
return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
}
}


private function storePostFiles($userId, $threadId, $postId)
{
    // File types: 1 = media, 2 = attachments
    $mediaKey = "1|{$threadId}|{$userId}";
    $docsKey  = "2|{$threadId}|{$userId}";
    $codeKey="3|{$threadId}|{$userId}";
    $mediaFiles = Cache::get($mediaKey, []);
    $docFiles   = Cache::get($docsKey, []);
    $codeFiles = Cache::get($codeKey, []);
    // Insert medias
if (!empty($mediaFiles)) {
    foreach ($mediaFiles as $file) {
        $extension   = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFileName = Str::random(30) . '.' . $extension;
        $newPath     = "uploads/posts/{$postId}/medias/{$newFileName}";

        $cachePath = "cache/{$userId}/{$threadId}/1/{$file['name']}";

        // Get file contents from cache
        if (!\Storage::disk('s3')->exists($cachePath)) {
            continue; // skip if not found
        }

        $contents = \Storage::disk('s3')->get($cachePath);

        // Put into new path
        \Storage::disk('s3')->put($newPath, $contents);

        // Delete old cache
        \Storage::disk('s3')->delete($cachePath);

        Media::create([
            'post_id'   => $postId,
            'file_name' => $file['name'],
            'format'    => $extension,
            'mime_type' => $file['mime_type'] ?? null,
            'size'      => $file['size'],
            'path'      => $newPath
        ]);
    }

    Post::where('id', $postId)->update(['medias_count' => count($mediaFiles)]);
    Cache::forget($mediaKey);
}


    // Insert attachments
    if (!empty($docFiles)) {
    $fileIndex = 1;
        foreach ($docFiles as $file) {
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = Str::random(40) . '.' . $extension; // New actual filename
    $newPath = "uploads/posts/{$postId}/attachments/{$newFileName}";
            // Move from cache to uploads
            \Storage::disk('public')->move(
                "cache/{$userId}/{$threadId}/2/{$file['name']}",
                $newPath
            );
            Attachment::create([
                'post_id'   => $postId,
                'user_id'   => $userId,
                'file_name' => $file['name'],
                'size'      => $file['size'],
                'file_path'      => $newPath,
                'file_type'     => $extension
            ]);
             $fileIndex++;
        }

        Post::where('id', $postId)->update(['attachments_count' => count($docFiles)]);
        Cache::forget($docsKey);
    }
        // Insert attachments
    if (!empty($codeFiles)) {
    $codeIndex = 1;
        foreach ($codeFiles as $file) {
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = Str::random(40) . '.' . $extension; // New actual filename
    $newPath = "uploads/posts/{$postId}/codes/{$newFileName}";
           $cachePath = "cache/{$userId}/{$threadId}/3/{$file['name']}";

        // Get file contents from cache
        if (!\Storage::disk('s3')->exists($cachePath)) {
            continue; // skip if not found
        }

        $contents = \Storage::disk('s3')->get($cachePath);

        // Put into new path
        \Storage::disk('s3')->put($newPath, $contents);

        // Delete old cache
        \Storage::disk('s3')->delete($cachePath);
   
            CodeBase::create([
                'post_id'   => $postId,
                'user_id'   => $userId,
                'file_name' => $file['name'],
                'size'      => $file['size'],
                'file_path'      => $newPath,
                'language'     => $extension
            ]);
             $codeIndex++;
        }

        Post::where('id', $postId)->update(['codes_count' => count($codeFiles)]);
        Cache::forget($codeKey);
    }
}

    }



