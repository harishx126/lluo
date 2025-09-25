@extends('layouts.forum.app')

@section('title', 'Reply to:' . $thread->title)
@section('description', Str::limit(strip_tags($authorPost->content), 150))


@section('og_image')
{{ 
    (
        $authorPost->media->first() 
        ? 'https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/' . $authorPost->media->first()->path 
        : asset('img/default-preview.png')
    ) 
}}
@endsection


@section('twitter_image')
{{ 
    (
        $authorPost->media->first() 
        ? 'https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/' . $authorPost->media->first()->path 
        : asset('img/default-preview.png')
    ) 
}}
@endsection

@section('content')



<link rel="stylesheet" href="{{ asset('css/reply-style.css') }}?v={{ time() }}">

<link rel="stylesheet" href="{{ asset('css/upload-card.css') }}">
<link rel="stylesheet" href="{{ asset('css/codes-card.css') }}">
<link rel="stylesheet" href="{{ asset('css/reply-attachment-list.css') }}?v={{ time() }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.6/lottie.min.js"></script>
    <link id="hljs-dark-theme" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
    <link id="hljs-light-theme" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-light.min.css" disabled>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    
      
 <div class="container">
        <header>
                            
    <!-- Breadcrumb Navigation -->
    <nav aria-label="breadcrumb">
      <ol class="bx12q-nav">
        <!-- Home Link -->
        <li class="bx12q-item">
          <a href="#">
            <svg class="bx12q-home-icon" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 11h-1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-6H3a1 1 0 01-.707-1.707l7-7z" clip-rule="evenodd"/>
            </svg>
            <span>Home</span>
          </a>
        </li>

        <!-- Separator -->
        <li class="bx12q-separator">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
          </svg>
        </li>

        <!-- Job Link -->
        <!-- Job Link -->
        <li class="bx12q-item">
          <a href="{{ url()->previous() }}">Forum</a>
        </li>

        <!-- Separator -->
        <li class="bx12q-separator">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
          </svg>
        </li>

        <!-- Current Page -->
        <li class="bx12q-item bx12q-active" aria-current="page">Thread</li>
      </ol>
    </nav>
        </header>

        <div class="container-rl">
            <main class="main-content">
<div class="fixed-container">
                <article class="post-card original-post">
                    <div class="post-category-header">
                        <h4><span class="category-dot"></span> {{$thread->category ? $thread->category->name : 'Casual'}}</h4>
                        <i class="fas fa-ellipsis-h"></i>
                    </div>
                    <h2 class="thread-tittle">{{$thread->title}}</h2>
                    <div class="answer-author">
                              <img 
    src="{{ $thread->user->profile_pic ?? 'https://i.pravatar.cc/30?u=' . $authorPost->user_id }}" 
    alt="User {{ $thread->user_id }}"
>

                        <div class="author-coment">
                            <strong id="replySection" data-author-post-id="{{ $authorPost->id }}">{{$thread->user->name}}</strong>
                            <span class="meta-info"> • Posted {{$thread->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                      @php
    $mediaCount = $authorPost->media->count();
    $firstmedia=$authorPost->media->first();
@endphp
        @if($authorPost->media->isNotEmpty())
        @if($mediaCount>1)

                <div class="swiper-container" id="swiper-{{$authorPost->id}}-container">
        <div class="image-slider" id="image-{{$authorPost->id}}-slider"> </div>

        <button class="nav-button prev" id="prev-{{$authorPost->id}}-btn">&#10094;</button>
        <button class="nav-button next" id="next-{{$authorPost->id}}-btn">&#10095;</button>

        <div class="dots-container" id="dots-{{$authorPost->id}}-container"></div>
    </div>
        @elseif($firstmedia)
       
              @if(Str::startsWith($firstmedia->mime_type, 'video/'))
                 <section class="media-post relative">
    <!-- Video player -->
    <div class="post-media">
        <video
      id="video-{{ $firstmedia->id }}"
     
    class="post-media-video" 
    autoplay 
    muted 
    loop 
    playsinline

    >
      <source src="https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{{ $firstmedia->path }}" type="video/mp4" />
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
          <img src="https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{{ $firstmedia->path }}" alt="hrect Image">
   </div>
</section>
    @endif
    

        @endif
        @endif
                    <p class="original-post-body">
                        {{$authorPost->content}}
                   
                    </p>
         @foreach($PostCodes[$authorPost->id] ?? [] as $authorcode)            
    <div class="rce-container-a8b3">
  
        <!-- Code Container Component -->
        <div id="code-container" class="rce-wrapper-9d4e">
            <!-- Header -->
            <div class="rce-header-b5a7">
                <div class="rce-dots-3e6f">
                    <div class="rce-dot-1a9b rce-dot-red-5g4h"></div>
                    <div class="rce-dot-1a9b rce-dot-yellow-8j6k"></div>
                    <div class="rce-dot-1a9b rce-dot-green-2l3m"></div>
                </div>
                <p id="language-name" style="margin:0;" class="rce-lang-display-e7f0">Program</p>
                <div class="rce-actions-c1d8">
                    <button id="theme-toggle-button" class="rce-button-base-g6h5 rce-btn-outline-i7j4">
                        <!-- Icon will be injected by JS -->
                    </button>
                    <button id="edit-button" title="Edit Code" class="rce-button-base-g6h5 rce-btn-outline-i7j4">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                    </button>
                    <button id="copy-button" class="rce-button-base-g6h5 rce-btn-outline-i7j4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1" /><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" /></svg>
                        <span id="copy-text">Copy</span>
                    </button>
                </div>
            </div>
            
            <!-- Code Area -->
            <div class="rce-code-block-area-4b9c">
                <pre><code id="code-block" contenteditable="false" spellcheck="false">
{{$authorcode}}
                </code></pre>
            </div>
        </div>
    </div>

    <!-- Custom Context Menu -->
    <div id="context-menu" class="rce-context-popup-q2r9">
        <div class="rce-context-actions-u4v7">
            <button id="menu-copy" class="rce-button-base-g6h5 rce-btn-outline-i7j4" title="Copy"><svg class="rce-context-icon-w5x6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg></button>
            <button id="menu-cut" class="rce-button-base-g6h5 rce-btn-outline-i7j4" title="Cut"><svg class="rce-context-icon-w5x6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.74 9l.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"></path></svg></button>
            <button id="menu-paste" class="rce-button-base-g6h5 rce-btn-outline-i7j4" title="Paste"><svg class="rce-context-icon-w5x6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg></button>
        </div>
        <hr>
        <button id="menu-replace-all" class="rce-button-base-g6h5 rce-btn-dark-m9n2">Replace All...</button>
        <button id="menu-search" class="rce-button-base-g6h5 rce-btn-dark-m9n2">Search</button>
    </div>

    <!-- Replace All Modal -->
    <div class="rce-modal-overlay-y6z5" id="replace-modal">
      <div class="rce-modal-content-a7b4">
          <div class="rce-modal-header-c8d3">
            <h2 class="rce-modal-title-e9f2">Replace All</h2>
            <button type="button" class="rce-close-button-g1h0" data-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="rce-modal-body-i2j9">
            <p>Replace all instances of:</p>
            <p id="text-to-replace" class="rce-replace-target-k3l8"></p>
            <label for="replacement-text" class="rce-input-label-m4n7">With:</label>
            <input type="text" id="replacement-text" class="rce-text-input-o5p6" placeholder="Enter replacement text...">
          </div>
          <div class="rce-modal-footer-q6r5">
            <button type="button" class="rce-button-base-g6h5 rce-btn-secondary-o1p0" data-dismiss="modal">Cancel</button>
            <button type="button" class="rce-button-base-g6h5 rce-btn-primary-k8l3" id="confirm-replace">Replace All</button>
          </div>
      </div>
    </div>
    @endforeach
                    @php
     $authorattachment=$authorPost->attachments;    
     @endphp
      @if($authorattachment->isNotEmpty())       
                         <div class="attachments-minimal-container" id="download-{{$authorPost->id}}-Container">
            <div class="attachments-header" id="container-{{$authorPost->id}}-Header" role="button" aria-expanded="false" aria-controls="attachmentList">
                 <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="attachment-count" id="file-{{$authorPost->id}}-Count"></span>
            </div>
            <ul class="file-list-attachment" id="file-{{$authorPost->id}}-List">
                </ul>
        </div>
        
        @endif                              
 

                    <div class="thread-actions">
                        <div class="post-actions">
                            @php
        $userVote = auth()->check() ? $authorPost->votes->firstWhere('user_id', auth()->id()) : null;
    @endphp
    <div class="vote-card">
                          <span 
        class="like-btn" 
        data-post-id="{{ $authorPost->id }}" 
        data-liked="{{ $userVote && $userVote->type == 1 ? 'true' : 'false' }}"
    >
        <i class="fas fa-thumbs-up"></i> 
        <span class="like-count">{{ $authorPost->likes }}</span>
    </span>

    <span 
        class="dislike-btn" 
        data-post-id="{{ $authorPost->id }}" 
        data-disliked="{{ $userVote && $userVote->type == 0 ? 'true' : 'false' }}"
    >
        <i class="fas fa-thumbs-down"></i> 
        <span class="dislike-count">{{ $authorPost->dislikes }}</span>
    </span>
    </div>
                         <i id="shareThread"  class="share-btn" data-share-id="{{ $thread->id }}" data-feather="share-2"class="bookmark"></i> 
                              <i id="nonbookmark" data-feather="bookmark"class="bookmark"></i> 

                                   <a href="{{ route('forum.reply', $thread->id) }}" style="display:flex;gap:0.2rem; align-elements: center;align-items: center;" class="reply-link">
    <i  data-feather="message-square" class="align-middle" ></i><p style="margin:0;">{{ $replies->count()}}</p>
    </a>
                        </div>
                    </div>
    @if ($replies->count()>0)
                    <section class="replies-section">
                    <div class="reply-section-header">
                    <span class="comments-right-actions"><i id="reply-settings" data-feather="users" class="align-middle"></i><i id="reply-settings" data-feather="chevron-down" class="align-middle"></i></span>
                        <span class="header-text-comments"><h2>Responses </h2>  <p>• {{$replies->count()}}</p></span>
                      <span class="comments-options"><i id="muteicon" data-feather="more-horizontal" class="align-middle"></i></span>
                        </div>
                        <div class="all-replies-section">
@foreach($replies as $replypost)

    {{-- This condition renders only the direct replies to the main post --}}
    @if ($replypost->reply_id === $authorPost->id)
    <div class="each-reply-card">
        <div class="reply-card" data-post-id="{{ $replypost->id }}" data-parent-id="{{ $replypost->id }}" data-username="{{ $replypost->user->name }}">
            <div class="reply-author">
       <img 
    src="{{ $replypost->user->profile_pic ?? 'https://i.pravatar.cc/30?u=' . $replypost->user_id }}" 
    alt="{{ $replypost->user->name }}">

            </div>
            <div class="reply-content">
                <div class="reply-header">
                    <strong class="username">{{ $replypost->user->name }}</strong>
                    <span class="meta-info"> • {{ $replypost->created_at->diffForHumans() }}</span>
   <x-options-menu :post="$replypost" />
                    
                </div>
                
                
                
  @php
    $mediaCount = $replypost->media->count();
    $replymedia=$replypost->media;
    $replyattachment=$replypost->attachments;
@endphp
     
        @if($replypost->media->isNotEmpty())
     
        @if($mediaCount>1)

                <div class="swiper-container" style="margin-left:0px;"id="swiper-{{$replypost->id}}-container">
                
        <div class="image-slider" id="image-{{$replypost->id}}-slider">
            </div>

        <button class="nav-button prev" id="prev-{{$replypost->id}}-btn">&#10094;</button>
        <button class="nav-button next" id="next-{{$replypost->id}}-btn">&#10095;</button>

        <div class="dots-container" id="dots-{{$replypost->id}}-container"></div>
       
    </div>
        @elseif($replymedia)
       
              @if(Str::startsWith($replymedia->first()->mime_type, 'video/'))
                 <section class="media-post relative">
    <!-- Video player -->
    <div class="post-media">
        <video
      id="video-{{ $replymedia->first()->id }}"
     
    class="post-media-video" 
    autoplay 
    muted 
    loop 
    playsinline

    >
      <source  src="https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{{$replymedia->first()->path }}"  type="video/mp4" />
    </video>
    <div class="video-mute" data-audio="video-{{ $replymedia->first()->id }}">
    <i id="muteicon" data-feather="volume-x" class="align-middle"></i>
    </div>
       <div class="video-playpause" data-video="video-{{ $replymedia->first()->id }}">
    <i id="pauseicon" data-feather="play" class="pause"></i>
    </div>
    

    
    
    
    </div>
</section>    
    @elseif(Str::startsWith($replymedia->first()->mime_type, 'image/'))
    <!-- Image -->
           <section class="media-post">
<div class="post-media" onclick="openFullscreen('https://upload.wikimedia.org/wikipedia/commons/5/56/Tiger.50.jpg', 'image')">
          <img  src="https://muwfdqjiwkcxbyprkqel.supabase.co/storage/v1/object/public/Genxd-medias/{{$replymedia->first()->path}}" alt="hrect Image">
   </div>
</section>
    @endif
    

        @endif
        @endif
 
        
                
                
    
    
       
     <p>{{ $replypost->content }}</p>
 @if($replyattachment->isNotEmpty())       
        <div class="attachments-minimal-container" id="download-{{$replypost->id}}-Container">
            <div class="attachments-header" id="container-{{$replypost->id}}-Header" role="button" aria-expanded="false" aria-controls="attachmentList">
                 <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="attachment-count" id="file-{{$replypost->id}}-Count"></span>
            </div>
            <ul class="file-list-attachment" id="file-{{$replypost->id}}-List">
                </ul>
        </div>
        
    @endif
    
                <div class="reply-actions">
                    <div class="comment-actions">
                    @php
        $ReplyVote = auth()->check() ? $replypost->votes->firstWhere('user_id', auth()->id()) : null;
    @endphp
    <div class="vote-card">
                   <span 
        class="like-btn" 
        data-post-id="{{ $replypost->id }}" 
        data-liked="{{ $ReplyVote && $ReplyVote->type == 1 ? 'true' : 'false' }}"
    >
        <i class="fas fa-thumbs-up"></i> 
        <span class="like-count">{{ $replypost->likes }}</span>
    </span>

    <span 
        class="dislike-btn" 
        data-post-id="{{ $replypost->id }}" 
        data-disliked="{{ $ReplyVote && $ReplyVote->type == 0 ? 'true' : 'false' }}"
    >
        <i class="fas fa-thumbs-down"></i> 
        <span class="dislike-count">{{ $replypost->dislikes }}</span>
    </span>
    </div>
                    </div>
                    {{-- The important reply button --}}
                    <a class="reply-btn">Reply</a>
                    
                    @php
                        $replyCount = $replies->where('parent_post_id', $replypost->id)->count();
                    @endphp

                    @if($replyCount > 0)
                        <div class="load-replies-btn" data-post-id="{{ $replypost->id }}" data-total="{{ $replyCount }}" data-loaded="0">
                            view replies ({{ $replyCount }})
                        </div>
                        
                    @endif
                </div>
            </div>
        </div>

        {{-- This is the crucial container where JS will inject the nested replies --}}
        <div class="replies-container nested" style="border-color:none;"id="replies-for-{{ $replypost->id }}">
        
            </div>
</div>             
    @endif

@endforeach

                    </section>
                    @else
                    <div class="no-response-container"> 



                    </div>
                    @endif
                    
                </article>
   </template>
<div class="attachment-overlay">
    <div id="attachment" class="upload-attachment">
        <div class="uploader-card">
            <header class="card-header">
                <div class="header-icons">
                    <!-- Minimize Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M5 11V13H19V11H5Z"></path>
                    </svg>
                    <!-- Expand Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M5 5H9V7H7V9H5V5ZM15 5H19V9H17V7H15V5ZM5 15H7V17H9V19H5V15ZM17 15H19V19H15V17H17V15Z"></path>
                    </svg>
                </div>
                <div id="Close-Attachment-Div" id="close-upload" class="close-upload">
                    <!-- More Options Icon -->
                    <i id="themeIcon" data-feather="x" class="align-middle"></i>
                </div>
            </header>

            <main class="card-content">
                <h1>Upload your files</h1>
                <p>to attach to a project</p>

                <input type="file" id="fileInput" multiple hidden>

                <div class="drag-area">
                    <div class="drag-area-icon">
                        <i data-feather="upload-cloud"></i>
                    </div>
                    <p class="drag-area-text">Drag & drop your files here or <span id="browseBtn">choose file</span></p>
                    <p class="file-size-limit">50 MB max file size</p>
                </div>
            </main>

            <section class="file-list">
            </section>
            <section class="media-list">
            </section>
        </div>
    </div>
    <div id="file-cache">
    </div>
    <template id="fileItemTemplate">
        <div class="file-item" data-status="uploading">
            <div class="file-icon"> <i data-feather="file"></i>
            </div>
            <div class="file-details">
                <div class="file-name">filename.ext</div>
                <div class="file-info">0 KB / 0 MB</div>
                <div class="progress-bar">
                    <div class="progress" style="width: 0%;"></div>
                </div>
            </div>
            <div class="file-status">
                <span class="status-percent">0%</span>
                <div class="status-icon">
                    <svg class="spinner" style="color: #4b89e8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3a9 9 0 1 0 9 9"></path>
                    </svg>
                </div>
                <button class="remove-file" aria-label="Remove file">
                    <i data-feather="trash-2"></i>
                </button>
            </div>
        </div>
    </template>
    </div>

        
                
                <form id="replyForm" method="POST">
    @csrf
    

                    <div class="ai-container">

<div class="tags" id="tags"  >

<p class="reply-to" style="display: none;" id="reply-to">Reply To</p>
<div class="tag-container">

                        <div class="tag-user" id="tag-user" style="display:none;">@hello</div>
  <div class="tag-user-close" id="tag-user-close" style="display:none;"> <i id="themeIcon" data-feather="x" class="align-middle"></i></div>
</div>
        <div class="upload-container-xyz">
    <div class="controls-xyz">
    <div class="uploads-area-xyz">
        <div class="upload-card-xyz" id="attachmentCard" data-site="reply">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
            <span class="card-label-xyz">Attachments• 1</span>
            <button type="button" id="remove-card-file-btn-xyz" class="remove-card-btn-xyz">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <div class="upload-card-xyz" id="mediaCard" data-site="reply">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            <span class="card-label-xyz">Media• 2</span>
            <button type="button" id="remove-card-media-btn-xyz" class="remove-card-btn-xyz">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
    </div>
</div>
  </div>
</div>
                        <div class="chat-wrapper collapsed" id="inputWrapper">
                            <textarea name="content" class="chat-textarea" id="inputField" placeholder="Type here ..."></textarea>
                            <input type="hidden" name="reply_id" id="reply_id" value="{{ $authorPost->id }}">
                            <input type="hidden" name="parent_post_id" id="parent_post_id" >

                            
                            <button type="submit" class="send-btn">
                            <x-loading id="post-reply-spinner" size="sm" color="gray" />
                                Send
<svg width="16px" height="16px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0.048"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M19.2111 2.06722L3.70001 5.94499C1.63843 6.46039 1.38108 9.28612 3.31563 10.1655L8.09467 12.3378C9.07447 12.7831 10.1351 12.944 11.1658 12.8342C11.056 13.8649 11.2168 14.9255 11.6622 15.9053L13.8345 20.6843C14.7139 22.6189 17.5396 22.3615 18.055 20.3L21.9327 4.78886C22.3437 3.14517 20.8548 1.6563 19.2111 2.06722ZM8.92228 10.517C9.85936 10.943 10.9082 10.9755 11.8474 10.6424C12.2024 10.5165 12.5417 10.3383 12.8534 10.1094C12.8968 10.0775 12.9397 10.0446 12.982 10.0108L15.2708 8.17974C15.6351 7.88831 16.1117 8.36491 15.8202 8.7292L13.9892 11.018C13.9553 11.0603 13.9225 11.1032 13.8906 11.1466C13.6617 11.4583 13.4835 11.7976 13.3576 12.1526C13.0244 13.0918 13.057 14.1406 13.4829 15.0777L15.6552 19.8567C15.751 20.0673 16.0586 20.0393 16.1147 19.8149L19.9925 4.30379C20.0372 4.12485 19.8751 3.96277 19.6962 4.00751L4.18509 7.88528C3.96065 7.94138 3.93264 8.249 4.14324 8.34473L8.92228 10.517Z" fill="#0F1729"></path> </g></svg>
                            </button>
                        </div>

                        <footer class="ai-footer">
                            <div class="thread-actions">
                                <div class="post-actions">
                                    <span id="attachfiles" onclick=" document.getElementById('attachment').style.display = 'flex';"><i id="themeIcon" data-feather="paperclip" class="align-middle" style="margin-bottom:2px;margin-right:-2px;"></i> Attachments</span>
                                    
                                   <span id="attachmedias" onclick=" document.getElementById('attachment').style.display = 'flex';"><i id="themeIcon" data-feather="image" class="align-middle" style="margin-bottom:2px;margin-right:-2px;"></i> Media</span>
                             
                                </div>
                            </div>

                        </footer>
                    </div>
                    </form>
                    
</div>
                <aside class="sidebar-column">
                    <div class="sidebar-widget">
                        <h3>Top Contributors</h3>
                        <ul class="contributor-list">
                            <li>
                                <span class="rank">#1</span>
                                <img src="https://i.pravatar.cc/40?u=johan" alt="User">
                                <div class="contributor-info">
                                    <strong>Johan Pritchel</strong>
                                    <small>124 answers</small>
                                </div>
                                <span class="status-dot online"></span>
                            </li>
                            <li>
                                <span class="rank">#2</span>
                                <img src="https://i.pravatar.cc/40?u=howard" alt="User">
                                <div class="contributor-info">
                                    <strong>Howard Hogan</strong>
                                    <small>124 answers</small>
                                </div>
                                <span class="status-dot offline"></span>
                            </li>
                        </ul>
                    </div>

                    <div class="sidebar-widget">
                        <h3>Top Questions</h3>
                        <ol class="question-list">
                            <li>
                                <a href="#">How can I start my career as a Product Designer?</a>
                                <small>1253 answers</small>
                            </li>
                            <li>
                                <a href="#">Guys please give me a suggestion for a book to read from!</a>
                                <small>1102 answers</small>
                            </li>
                        </ol>
                    </div>
               
                </aside>
            </main>


        </div>
    </div>
@endsection
@push('scripts')
<script>
    window.winthreadId = {{ $thread->id }};
</script>
<script>
    window.userId = @json(Auth::id());
</script>
<script>
    window.slidesData = @json($PostMedia);
    window.slidesDataAttachments = @json($PostAttachments);
    console.log("windowmedia",window.slidesData);
    console.log("window attachment",window.slidesDataAttachments);
</script>
<script>
    const uploadUrl = "{{ route('file.upload') }}";
    
</script>
<script>
    
document.addEventListener('DOMContentLoaded', function () {
 
document.querySelectorAll('.menu-container').forEach(container => {
  const menuButton = container.querySelector('.menu-button');
  const optionsMenu = container.querySelector('.options-menu');

  // Toggle menu on button click
  menuButton.addEventListener('click', (event) => {
    event.stopPropagation();

    const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', !isExpanded);

    // Close all other menus first
    document.querySelectorAll('.options-menu.show').forEach(openMenu => {
      if (openMenu !== optionsMenu) {
        openMenu.classList.remove('show');
        openMenu.previousElementSibling.setAttribute('aria-expanded', 'false');
      }
    });

    // Toggle this one
    optionsMenu.classList.toggle('show');
  });
});
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function applyVoteStyles(container) {
        // Clear existing styles first to prevent duplicates if called multiple times
        container.querySelectorAll('.like-btn i, .dislike-btn i').forEach(icon => icon.classList.remove('active'));

        container.querySelectorAll('.like-btn[data-liked="true"] i').forEach(icon => icon.classList.add('active'));
        container.querySelectorAll('.dislike-btn[data-disliked="true"] i').forEach(icon => icon.classList.add('active'));
    }

    // On load: set .active class if user already liked/disliked
    // This part is fine as it is.
    

    // --- SOLUTION: Use Event Delegation for Clicks ---
    // We attach ONE listener to the whole document.
  applyVoteStyles(document.body);

    // Main delegated click listener for all vote buttons (current and future)
    document.addEventListener('click', async function (e) {
        const likeBtn = e.target.closest('.like-btn');
        const dislikeBtn = e.target.closest('.dislike-btn');

        if (likeBtn) {
            e.preventDefault();
            const postId = likeBtn.dataset.postId;
            const liked = likeBtn.dataset.liked === 'true';
            const card = likeBtn.closest('.vote-card');
            const newVoteType = liked ? null : 1;

            likeBtn.dataset.liked = liked ? 'false' : 'true';
            if (!liked) {
                const dislikeBtnInCard = card.querySelector('.dislike-btn');
                dislikeBtnInCard.dataset.disliked = 'false';
            }
            applyVoteStyles(card); // Re-apply styles within this specific vote card
            await sendVote(postId, newVoteType, card);
        }

        if (dislikeBtn) {
            e.preventDefault();
            const postId = dislikeBtn.dataset.postId;
            const disliked = dislikeBtn.dataset.disliked === 'true';
            const card = dislikeBtn.closest('.vote-card');
            const newVoteType = disliked ? null : 0;
            
            dislikeBtn.dataset.disliked = disliked ? 'false' : 'true';
            if (!disliked) {
                const likeBtnInCard = card.querySelector('.like-btn');
                likeBtnInCard.dataset.liked = 'false';
            }
            applyVoteStyles(card); // Re-apply styles within this specific vote card
            await sendVote(postId, newVoteType, card);
        }
    });

    // Renamed your vote() function to sendVote() for clarity
    async function sendVote(postId, type, card) {
        try {
            const response = await fetch(`/posts/${postId}/vote`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ type: type }) // 'type' can be 1, 0, or null
            });

            if (!response.ok) {
                // If the server fails, you might want to revert the UI change here
                console.error('Vote failed with status:', response.status);
                return;
            }

            const data = await response.json();
            
            // Update counts in the UI from the server's response
            card.querySelector('.like-count').textContent = data.likes;
            card.querySelector('.dislike-count').textContent = data.dislikes;

        } catch (error) {
            console.error('Request error:', error);
            // Revert UI changes on network error too
        }
    }


    const mainContent = document.querySelector('.main-content'); // Our stable parent for event delegation
    const replyForm = document.getElementById('replyForm');
    const sendButton = document.querySelector('.send-btn');
    const inputField = document.getElementById('inputField');
    const inputWrapper = document.getElementById('inputWrapper');
    const hiddenReplyIdInput = document.getElementById('reply_id');
    const parentIdInput = document.getElementById('parent_post_id');
    const authorPostId = '{{ $authorPost->id }}';
    const threadId =window.winthreadId;

    // UI elements for the "@" tag
    const tagUser = document.getElementById('tag-user');
    const tagUserClose = document.getElementById('tag-user-close');




    /**
     * Creates the HTML for a single reply card.
     * @param {object} reply - The reply data object from the server.
     * @returns {string} - The HTML string for the reply card.
     */
function createReplyHtml(reply) {
    const userHasLiked = reply.user_vote === 1;
    const userHasDisliked = reply.user_vote === 0;

    const userName = reply.user ? reply.user.name : 'Guest';
    const userId = reply.user ? reply.user.id : 'guest';

    // Attach media if present
  // Attach media if present
 
const mediaHtml = reply.media_files && reply.media_files.length > 0
    ? (() => {
    
        if (reply.media_files.length > 1) {
            // Multiple media → build all slides inside ONE swiper
 

            return `
                <div class="swiper-container" style="margin-left:0px;" id="swiper-${reply.id}-container">
                    <div class="image-slider" id="image-${reply.id}-slider">
                        
                    </div>
                    <button class="nav-button prev" id="prev-${reply.id}-btn">&#10094;</button>
                    <button class="nav-button next" id="next-${reply.id}-btn">&#10095;</button>
                    <div class="dots-container" id="dots-${reply.id}-container"></div>
                </div>
            `;
        } else {
            // Single media
            const media = reply.media_files[0];
            if (media.type.startsWith("video")) {
                return `
                    <section class="media-post relative">
                        <div class="post-media">
                            <video id="video-${media.id}" class="post-media-video"
                                autoplay muted loop playsinline>
                                <source src="${media.src}" type="video/mp4" />
                            </video>
                            <div class="video-mute" data-audio="video-${media.id}">
                                <i id="muteicon" data-feather="volume-x" class="align-middle"></i>
                            </div>
                            <div class="video-playpause" data-video="video-${media.id}">
                                <i id="pauseicon" data-feather="play" class="pause"></i>
                            </div>
                        </div>
                    </section>
                `;
            } else if (media.type.startsWith("image")) {
                return `
                    <section class="media-post">
                        <div class="post-media" onclick="openFullscreen('/storage/${media.file_path}', 'image')">
                            <img src="${media.src}" alt="${media.id}">
                        </div>
                    </section>
                `;
            }
        }
    })()
    : "";


    return `
    <div class="reply-card nested" 
         data-post-id="${reply.id}" 
         data-parent-id="${reply.parent_post_id}" 
         data-username="${userName}" style="margin-top:20px;">
         
        <div class="reply">
            <img src="https://i.pravatar.cc/40?u=${userId}" alt="${userName}">
            
        </div>
        
        <div class="reply-content">
        
            <div class="reply-header">
                <strong class="username">${userName}</strong>
                <span class="meta-info"> • just now</span>
                
            </div>
            <div class="reply-to-container">
            <i id="reply-to-icon" data-feather="corner-down-right" class="align-middle"></i>
                   <div class="tag-reply-container">
<i id="tag-icon" data-feather="at-sign" class="tag-icon"></i>
                        <span class="tag-user-reply" id="tag-user-reply" style="display:block;">${reply.reply_to}</span>
 
</div>
</div>
            ${mediaHtml}
            <span class="reply-content-nested">${reply.content}</span>

            

            <div class="reply-actions">
                <div class="comment-actions">
                    <div class="vote-card">
                        <span class="like-btn" 
                              data-post-id="${reply.id}" 
                              data-liked="${userHasLiked}">
                            <i class="fas fa-thumbs-up ${userHasLiked ? 'active' : ''}"></i> 
                            <span class="like-count">${reply.likes}</span>
                        </span>
                        <span class="dislike-btn" 
                              data-post-id="${reply.id}" 
                              data-disliked="${userHasDisliked}">
                            <i class="fas fa-thumbs-down ${userHasDisliked ? 'active' : ''}"></i> 
                            <span class="dislike-count">${reply.dislikes}</span>
                        </span>
                    </div>
                </div>
                <a class="reply-btn">Reply</a>
            </div>
        </div>
        
    </div>`;
    
}


    /**
     * This function handles a click on ANY reply button by updating the form.
     * It's called by our main event delegate.
     * @param {HTMLElement} buttonElement - The <a class="reply-btn"> that was clicked.
     */
    mainContent.addEventListener('click', function (event) {
        const replyButton = event.target.closest('.reply-btn');
        if (replyButton) {
            const postElement = replyButton.closest('.reply-card, .original-post');
            hiddenReplyIdInput.value = postElement.dataset.postId;
            parentIdInput.value = postElement.dataset.parentId ;
            
            tagUser.textContent = '@' + postElement.dataset.username;
            tagUser.style.display = 'flex';
            tagUserClose.style.display = 'flex';
            inputField.focus();
            return;
        }

 const loadRepliesButton = event.target.closest('.load-replies-btn');
if (loadRepliesButton) {
    const postId = loadRepliesButton.dataset.postId;
    let loaded = parseInt(loadRepliesButton.dataset.loaded || "0"); // fixed

    const container = document.getElementById(`replies-for-${postId}`);
    loadRepliesButton.textContent = 'Loading...';
    loadRepliesButton.disabled = true;

    fetch(`/load-replies/${postId}?loaded=${loaded}`)
        .then(res => res.ok ? res.json() : Promise.reject('Failed to load'))
        .then(replies => {
        console.log(replies);
            if (replies.replywithstatus.length > 0) {
                let newHtml = replies.replywithstatus.map(createReplyHtml).join('');
                container.insertAdjacentHTML('beforeend', newHtml);

                // update loaded count
                loadRepliesButton.dataset.loaded = replies.loaded;

                const remaining = replies.total - replies.loaded;

                if (remaining > 0) {
                    loadRepliesButton.textContent = `View replies (${remaining})`;
                    loadRepliesButton.disabled = false;
                } else {
                    loadRepliesButton.remove();
                }

                feather.replace();
                window.initSwiper(replies.PostMedia);
                applyVoteStyles(container);
            }
        })
        .catch(error => {
            console.error('Failed to load replies:', error);
            loadRepliesButton.innerText = 'Error loading';
            loadRepliesButton.disabled = false;
        });
}

    });

    // Handle closing the "@username" tag
    tagUserClose.addEventListener('click', () => {
        hiddenReplyIdInput.value = authorPostId;
        parentIdInput.value = ''; // Reset parent_post_id when replying to the main post
        tagUser.style.display = 'none';
        tagUserClose.style.display = 'none';
    });

    // Handle AJAX form submission (your existing logic is good)
    replyForm.addEventListener('submit', async function (e) {
 
        e.preventDefault();
        sendButton.disabled = true;
        
        const content = inputField.value;
        const replyId = hiddenReplyIdInput.value;
        
        const parentPostId = parentIdInput.value || replyId; // If parent_post_id is empty, it's a first-level reply

        if (!content.trim()) {
            alert('Reply cannot be empty.');
            sendButton.disabled = false;
            return;
        }

        try {
           document.getElementById('post-reply-spinner').classList.remove('hidden');
            const response = await fetch(`/threads/${threadId}/reply`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ content, reply_id: replyId, thread_id: threadId, parent_post_id: parentPostId })
            });

            if (response.ok) {
            document.getElementById('post-reply-spinner').classList.add('hidden');
                // Instead of reloading, you could dynamically add the new comment to the DOM
                // But for simplicity, reloading is a reliable way to ensure a fresh state.
                location.reload(); 
                
            } else {
                const result = await response.json();
                alert("Failed to post reply: " + (result.message || 'Unknown server error'));
                console.error(result);
            }
        } catch (error) {
            alert('An error occurred while sending your request.');
            console.error(error);
        } finally {
            sendButton.disabled = false;
        }
    });


    // --- UI ENHANCEMENT LISTENERS (No changes needed here) ---
            inputField.addEventListener('focus', () => {
            inputWrapper.classList.remove('collapsed');
            inputWrapper.classList.add('expanded');
        });


        inputField.addEventListener('blur', () => {
            // Delay collapse so user can click icons
            setTimeout(() => {
                if (!inputField.matches(':focus')) {
                    inputWrapper.classList.remove('expanded');
                    inputWrapper.classList.add('collapsed');
                }
            }, 200);
        });
        const textarea = document.querySelector('.chat-textarea');

        // Function to adjust height
        const adjustHeight = () => {
            textarea.style.height = 'auto'; // Reset height to recalculate
            textarea.style.height = `${textarea.scrollHeight}px`; // Set to content height
        };

        // Adjust height on input
        textarea.addEventListener('input', adjustHeight);

        // Initial adjustment in case there's pre-filled text
        adjustHeight();


    
        
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

            const observerw = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        const video = entry.target;

        if (entry.intersectionRatio > 0.75) {
            // Play this video and unmute
            video.play().catch(() => {
                video.muted = false;
                video.play();
            });
            video.muted = false; // enable audio

            // Mute all other videos
            document.querySelectorAll('video').forEach(v => {
                if (v !== video) {
                    v.muted = true;
                }
            });
        } else {
            // Pause when less than 75% visible
            video.pause();
        }
    });
}, { threshold: Array.from({ length: 101 }, (_, i) => i / 100) });

/**
 * Attach observer to all videos inside a given container (like a new card).
 */
function observeVideos(container = document) {
    container.querySelectorAll('video').forEach(v => observerw.observe(v));
}

// Run once for initial page load
observeVideos(document);

// ========== Video Play/Pause Overlay ==========
function initVideoPlayPause(container = document) {

    container.querySelectorAll("video").forEach(video => {
        const overlay = video.closest(".post-media")?.querySelector(".video-playpause");
        if (!overlay) return;

        // Prevent duplicate bindings
        if (video.dataset.initPlayPause) return;
        video.dataset.initPlayPause = "true";

        // Initial state
        if (video.paused) overlay.classList.add("visible");

        function togglePlayPause() {
            if (video.paused) {
                video.play();
            } else {
                video.pause();
            }
        }

        // Click on video
        video.addEventListener("click", togglePlayPause);

        // Click on overlay SVG
        overlay.addEventListener("click", togglePlayPause);

        // Show/hide overlay automatically
        video.addEventListener("pause", () => overlay.classList.add("visible"));
        video.addEventListener("play", () => overlay.classList.remove("visible"));
    });
}

// ========== Mute Buttons ==========
function initVideoMuteButtons(container = document) {

    container.querySelectorAll(".video-mute").forEach(button => {
        const videoId = button.dataset.audio;
        const video = container.querySelector(`#${videoId}`) || document.getElementById(videoId);
        if (!video) return;

        // Prevent duplicate bindings
        if (button.dataset.initMute) return;
        button.dataset.initMute = "true";

        // Initial icon
        updateButtonIcon(video, button);

        // Update on volume change
        video.addEventListener("volumechange", () => {
            updateButtonIcon(video, button);
        });

        // Toggle mute on click
        button.addEventListener("click", () => {
            video.muted = !video.muted;
            updateButtonIcon(video, button);
        });
    });
}
   function updateButtonIcon(video, button) {
        const svg = button.querySelector("svg");
        if (!svg) return;
        const iconName = video.muted ? "volume-x" : "volume-2";
        svg.outerHTML = feather.icons[iconName].toSvg({ class: "feather align-middle" });
    }
// ========== Init on DOM Ready ==========
window.addEventListener("DOMContentLoaded", () => {
    feather.replace();
    initVideoPlayPause();
    initVideoMuteButtons();
});
    document.querySelectorAll(".delete-post").forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();
            let postId = this.dataset.deleteid;
            let threadElement = this.closest(".each-reply-card");


            fetch(`/posts/${postId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json",
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Smooth fade out
                    threadElement.style.transition = "opacity 0.3s ease, transform 0.3s ease";
                    threadElement.style.opacity = "0";
                    threadElement.style.transform = "scale(0.95)";
                    setTimeout(() => threadElement.remove(), 300);
                }
            })
            .catch(err => console.error(err));
        });
    });
  const lottieURL = "https://lottie.host/a65f38cd-1467-4284-b357-873a51cb33e0/0cOGIBY92T.lottie";
const preloadLottie = new Image();
preloadLottie.src = lottieURL;


function initBookmarkAnimations(container = document) {
    container.addEventListener("click", (e) => {
        const bookmark = e.target.closest(".bookmark");
        if (!bookmark) return;

        bookmark.outerHTML = `
            <dotlottie-wc
                src="${lottieURL}"
                speed="1"
                autoplay>
            </dotlottie-wc>
        `;
    });
}

// Initialize
initBookmarkAnimations();

    function initThreadSharing(container = document) {
    container.addEventListener("click", (e) => {
        const shareBtn = e.target.closest(".share-btn");
        if (!shareBtn) return;

        const threadId = shareBtn.dataset.shareId;
        const threadURL = `${window.location.origin}/thread/${threadId}`; // adjust URL format
alert(threadURL);
        // Modern way: use Web Share API if available
        if (navigator.share) {
            navigator.share({
                title: "Check out this thread!",
                url: threadURL
            }).catch(err => console.error("Share failed:", err));
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(threadURL).then(() => {
                alert("Thread link copied to clipboard!");
            }).catch(err => console.error("Clipboard copy failed:", err));
        }
    });
}

// Initialize
initThreadSharing();
});
</script>

</script>
  <script src="{{ asset('js/Thread_Attachment.js') }}?v={{ time() }}"></script>

<script src="{{ asset('js/codes-card.js') }}"></script>
<script src="{{ asset('js/forum.js') }}"></script>
<script src="{{ asset('js/MediaSlider.js') }}"></script>

@endpush




