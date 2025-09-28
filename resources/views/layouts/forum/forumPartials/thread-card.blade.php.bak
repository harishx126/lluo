    <article class="post-card" data-thread-id="{{ $thread->id }}" data-slides='@json($slidesData[$thread->id] ?? [])'>
        <div class="post-category-header">
            <h4>
                <span class="category-dot"></span>
                {{ $thread->category ? $thread->category->name : 'Casual' }}
           
            </h4>
 <x-options-menu :thread="$thread" />
 
        </div>

        <h2>{{ $thread->title }}</h2>

        <div class="post-meta">
            <span class="tag">#design</span>
            <span class="tag">#technology</span>
            <span class="tag">#career</span>
            
        </div>

        <div class="container-lim">
   @php
    $firstPost = $thread->posts->first();  // safer than $posts[0]
@endphp
<div class="thread-post-card">
@if ($firstPost)
  <div   class="author-answer-card">
    <div data-username="{{ $firstPost->user->username_tag }}" class="answer-author">
        <img 
    src="{{ $firstPost->user->profile_pic ?? 'https://i.pravatar.cc/30?u=' . $firstPost->user_id }}" 
    alt="User {{ $firstPost->user_id }}"
>

        <div class="author-coment">
            <strong>{{ $firstPost->user->name }}</strong>
            <span class="meta-info"> • {{ $firstPost->created_at->diffForHumans() }} • </span>
        </div>
    </div>
  
    @php
    
    $mediaCount = $firstPost->media->count();
    $firstmedia=$firstPost->media->first();
@endphp
        @if($firstPost->media->isNotEmpty())
        @if($mediaCount>1)

                <div class="swiper-container" id="swiper-{{$thread->id}}-container">
        <div class="image-slider" id="image-{{$thread->id}}-slider">
            </div>

        <button class="nav-button prev" id="prev-{{$thread->id}}-btn">&#10094;</button>
        <button class="nav-button next" id="next-{{$thread->id}}-btn">&#10095;</button>

        <div class="dots-container" id="dots-{{$thread->id}}-container"></div>
    </div>
        @elseif($firstmedia)
       
              @if(Str::startsWith($firstmedia->mime_type, 'video/'))
                 <section class="media-post relative">
    <!-- Video player -->
    <div class="post-media">
     <x-loading :hidden="true"/>
        <video
      id="video-{{ $firstmedia->id }}"
     
    class="post-media-video" 
    autoplay 
    muted 
    loop 
    playsinline

    >
      <source src="https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{{ $firstmedia->path }}"  type="video/mp4" />
    </video>
    <div class="video-mute" data-audio="video-{{ $firstmedia->id }}">
    <i id="muteicon" data-feather="volume-x" class="align-middle"></i>
    </div>
       <div class="video-playpause" data-video="video-{{ $firstmedia->id }}">
    <i id="pauseicon" data-feather="play" class="pause"></i>
    </div>
    

    
    
    </div>
</section>    
    @elseif(Str::startsWith($firstmedia->mime_type, 'image/'))
    <!-- Image -->
           <section class="media-post">
<div class="post-media" onclick="openFullscreen('https://upload.wikimedia.org/wikipedia/commons/5/56/Tiger.50.jpg', 'image')">
          <img src="https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{{ $firstmedia->path }}"  alt="hrect Image">
   </div>
</section>
    @endif
    

        @endif
  

    @else
       
    
 <div class="text-p">
    @if(strlen($firstPost->content) > 150)
        <span class="short-text">{{ Str::limit($firstPost->content, 150) }}</span>
        <span class="full-text" style="display:none;">{{ $firstPost->content }}</span>
        <span class="read-more-btn">More</span>
    @else
        <span>{{ $firstPost->content }}</span>
    @endif
</div>

 

        </div>

        @if ($thread->posts->count() > 1)
            @php
                $secondPost = $thread->posts[1];
            @endphp
            <div class="top-answer">
                <h5>Top Answer</h5>
                <div class="answer-author">
                    <div>
                        <strong>User {{ $secondPost->user->name }}</strong>
                        <small>{{ $secondPost->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <div class="top-lim">
                    <p>{{ Str::limit($secondPost->content, 100) }}</p>
                </div>
                <button class="read-all-btn">View Thread</button>
            </div>
        @endif
   @endif
@else
    <div class="text-p">
        <p>No answers yet.</p>
    </div>
@endif
</div>
<div>
        <div class="thread-actions">
            <div class="post-actions">
@php
    $userVote = null;
    if(auth()->check()) {
        $userVote = $firstPost->votes->firstWhere('user_id', auth()->id());
    }
@endphp
@php
    $firstPost = $thread->posts->first();
@endphp

@if ($firstPost)
    @php
        $userVote = auth()->check() ? $firstPost->votes->firstWhere('user_id', auth()->id()) : null;
    @endphp

    <span 
        class="like-btn" 
        data-post-id="{{ $firstPost->id }}" 
        data-liked="{{ $userVote && $userVote->type == 1 ? 'true' : 'false' }}"
    >
        <i class="fas fa-thumbs-up"></i> 
        <span class="like-count">{{ $firstPost->likes }}</span>
    </span>

    <span 
        class="dislike-btn" 
        data-post-id="{{ $firstPost->id }}" 
        data-disliked="{{ $userVote && $userVote->type == 0 ? 'true' : 'false' }}"
    >
        <i class="fas fa-thumbs-down"></i> 
        <span class="dislike-count">{{ $firstPost->dislikes }}</span>
    </span>
@else
    <p class="text-muted">No posts yet</p>
@endif




   <a href="{{ route('forum.reply', $thread->id) }}" class="reply-link">
    <i class="fas fa-pen-to-square" ></i> Reply
</a>

    <i id="nonbookmark" data-feather="bookmark"class="bookmark"></i> 
       <a href="{{ route('forum.reply', $thread->id) }}" style="display:flex;gap:0.2rem; align-elements: center;align-items: center;" class="reply-link">
    <i  data-feather="message-square" class="align-middle" ></i><p style="margin:0;">{{ max(0, $thread->posts_count - 1) }}</p>
    </a>
</div>

        </div>
        </div>
    </article>
    