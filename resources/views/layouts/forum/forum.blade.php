@extends('layouts.forum.app')

@section('title', 'forum')

@section('content')
    <div id="category-modal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3>Choose a Category</h3>
                <button id="close-cat-btn" class="close-cat-btn">&times;</button>
            </div>
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="search-input" placeholder="Search categories...">
            </div>
            <div id="category-list" class="category-list">
            </div>
        </div>
    </div>
    <div class="container">
        <header>
            <div class="logo">Geek Forum</div>
 
        </header>

        <main class="main-content">

            <div class="feed-column">
                <div class="head-container">

                    <div class="thread-search-container">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search for a topic or a question">
                    </div>
<nav class="feed-nav" id="sort-tabs">
<ul>
    <li class="{{ $sort === 'latest' ? 'active' : '' }}" data-sort="latest">
        <i class="fa-solid fa-bolt"></i> Latest Questions
    </li>
    <li class="{{ $sort === 'liked' ? 'active' : '' }}" data-sort="liked">
        <i class="fa-solid fa-fire"></i> Trending Topics
    </li>
    <li class="{{ $sort === 'replies' ? 'active' : '' }}" data-sort="replies">
        <i class="fa-solid fa-award"></i> Most Answered
    </li>
</ul>

    <div class="active-line"></div>
</nav>

                </div>
                <div class="posts-container">
                    <div class="cat-div">
                        <button id="category-filter" class="category-btn">
                         <i id="themeIcon" data-feather="sliders" class="align-middle"></i>
                            <h5>{{ $category ?? 'Category' }}</h5>
                        </button>
                        
                        
                        
                            <div class="sort-by-container">
        <button class="category-btn" id="sortButton">
                       <i id="themeIcon" data-feather="filter" class="align-middle"></i>
                            <h5 id="sortButtonText">Sort</h5>
 <i id="sortIcon" data-feather="chevron-down" class="align-middle"></i>
        </button>

        <ul class="sort-by-menu" id="sortMenu">
            <li class="sort-by-option" data-value="1h">
 <i id="sort1h" data-feather="clock" class="align-middle"></i>
                <span>Last 1h</span>
            </li>
            <li class="sort-by-option" data-value="10h">
   <i id="sort10h" data-feather="clock" class="align-middle"></i>
                <span>Past 10h</span>
            </li>
            <li class="sort-by-option" data-value="24h">
 <i id="sort24hr" data-feather="clock" class="align-middle"></i>
                <span>Past 24h</span>
            </li>
             <li class="sort-by-option" data-value="7d">
 <i id="sort7d" data-feather="clock" class="align-middle"></i>
                <span>past 7d</span>
            </li>

        </ul>
    </div>
                        
                        

                    </div>
                    <div id="thread-container" class="posts-feed">
                  @include('layouts.forum.forumPartials.thread-cards', ['threads' => $threads])




                    </div>
                    <div id="loading" style="display:none;text-align:center;">
    <p>Loading...</p>
</div>

@if ($threads->hasMorePages())
    <button id="load-more" data-next-page="{{ $threads->nextPageUrl() }}">
        Load More
    </button>
    
@endif
<div id="loading-spinner" class="position-relative d-none mt-3" style="height: 80px;">
  <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" role="status">
                
            <svg aria-hidden="true" class="animate-spin" style="width: 1.5rem; height: 1.5rem;" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#e5e7eb"/>
                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="#3B82F6"/>
            </svg>
            <span class="visually-hidden">Loading...</span>

    </div>
  </div>
</div>

        
        <div id="end-of-feed" class="text-center text-gray-500 py-8 hidden">
            <p>Youve reached the end! </p>
        </div>
                </div>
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

    <button id="show-post-modal-btn" class="fab">
        <i class="fas fa-plus"></i>
    </button>
        <template x-if="showAuth">
        @include('components.AuthCard')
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
    <div id="post-modal-overlay">
        <div class="post-modal-content">
            <button id="close-modal-btn" class="close-btn">&times;</button>
            <h2>Create a New Post</h2>
 <form id="new-post-form" method="POST">
  @csrf
  <div class="form-group">
                    <button id="category-btn" class="category-btn" type="button">
                    <h5>Category</h5>
                </button>
    <label for="post-title">Title</label>
    <input type="text" class="form-group-title" id="post-title" name="title" placeholder="Enter a descriptive title" required>
    
  </div>
  <div class="form-group">
    <label for="post-content">Content</label>
        <div class="upload-container-xyz">
    <div class="controls-xyz">
    <div class="uploads-area-xyz">
        <div class="upload-card-xyz" id="attachmentCard" data-site="thread">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
            <span class="card-label-xyz">Attachments• 1</span>
            <button type="button" id="remove-card-file-btn-xyz" class="remove-card-btn-xyz">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <div class="upload-card-xyz" id="mediaCard" data-site="thread">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
            <span class="card-label-xyz">Media• 2</span>
            <button type="button" id="remove-card-media-btn-xyz" class="remove-card-btn-xyz">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
    </div>
</div>
  </div>
    <textarea id="post-content" class="form-group-content" name="content" rows="6" placeholder="What's on your mind?" required></textarea>
   <!-- Card Component Container (hidden initially) -->
  <div class="cardx-container w-100"  id="cardx">
    <div class="cardx" >
      <div class="cardx-header">
        <!-- Left Icon -->
        <div class="cardx-icon" id="cardx-svg-delete">
<i id="themeIcon" data-feather="trash-2" class="cardx-svg-delete"></i>  
        </div>

        <!-- Title & Subtitle -->
        <div class ="cardx-codeeditor">
                <div class="cardx-icon">
          <svg class="cardx-svg" xmlns="http://www.w3.org/2000/svg" fill="none" 
               viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
          </svg>
        </div>
        <div class="cardx-center">
          <h3 class="cardx-title">CodeBase</h3>
          <p class="cardx-subtitle">undefined</p>
        </div>
        </div>
        <!-- Right Icon -->
        <a class="cardx-icon" href="/forum/codebase">
<i id="themeIcon" data-feather="chevron-right" class="cardx-svg"></i>  
        </a>
      </div>
    </div>
  </div>
  

     <div class="thread-attach">

                <div class="options-container" id="options-container">
                    <button class="toggle-btn" id="toggle-btn" type="button" aria-label="Toggle options">
                        <span class="icon-line vertical"></span>
                        <span class="icon-line horizontal"></span>
                             <span class="main-indicator"></span>
                    </button>
                    
                    <div class="options-drawer">
                        <a class="option-icon" id="attachmedias" type="button" onclick=" document.getElementById('attachment').style.display = 'flex';" data-tooltip="Image"><i  data-feather="image" class="align-middle"></i>
                          <span class="item-indicator">1</span>
                          </a>
  
                        <a class="option-icon" id="attachfiles" onclick=" document.getElementById('attachment').style.display = 'flex';" data-tooltip="Attachment"><i  data-feather="paperclip" class="align-middle"></i>
                          <span class="item-indicator">1</span>
                          </a>
                        <a class="option-icon" data-tooltip="Audio"><i id="themeIcon" data-feather="music" class="align-middle"></i>  <span class="item-indicator">1</span>
                        </a>
                       <a class="option-icon" href="/forum/codebase" data-tooltip="code"><i id="themeIcon" data-feather="code" class="align-middle"></i>  
                        </a>
                    </div>
                </div>
  
                </div>
    </div>
    

 
<input type="hidden" name="category" id="post-category">

  <button type="submit" class="submit-btn">Post</button>
</form>


        </div>
    </div>


@endsection		
@push('scripts')
<script>
    // Store the current page in localStorage every time user visits a page
    window.addEventListener('DOMContentLoaded', () => {
        localStorage.setItem('last_url', window.location.href);
    });
</script>
</script>
      <script src="{{ asset('js/codebase.js') }}"></script>
<script>
<script>
    // Pass threads data from Laravel to JS
    const threads = @json($threads);
</script>
<script>
    window.userId = @json(Auth::id());
</script>
<script>
const uploadUrl = "{{ route('file.upload') }}";
    window.winthreadId = null;
</script>

<script>
    window.slidesData = @json($slidesData);
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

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

// ========== Call this after inserting new card ==========
function initNewCard(cardElement) {
    initVideoPlayPause(cardElement);
    initVideoMuteButtons(cardElement);
}

function initThreadSlider(threadElem) {
    if (!threadElem) return;

    // Prevent double init
    if (threadElem.dataset.sliderInit === "true") return;
    threadElem.dataset.sliderInit = "true";

    const threadId = threadElem.dataset.threadId;
    if (!threadId) return;

    // Get slides data: prefer data attribute, fallback to global slidesDatas
    let medias = [];
    try {
        const raw = threadElem.dataset.slides;
        medias = raw ? JSON.parse(raw) : (window.slidesData && window.slidesData[threadId]) || [];
    } catch (e) {
        console.warn('Failed parse slides for thread', threadId, e);
        medias = (window.slidesData && window.slidesData[threadId]) || [];
    }

    if (!medias || !medias.length) return;

    

const swiper = document.getElementById(`swiper-${threadId}-container`);
        const slider = document.getElementById(`image-${threadId}-slider`);
        const dotsContainer = document.getElementById(`dots-${threadId}-container`);
        const prevBtn = document.getElementById(`prev-${threadId}-btn`);
        const nextBtn = document.getElementById(`next-${threadId}-btn`);
    if (!swiper || !slider) return;

    // Build slides (clear first in case)
    slider.innerHTML = '';
    medias.forEach(item => {
        const slideElement = document.createElement('div');
        slideElement.classList.add('slide');

        let mediaElement;
        if (item.type === 'video') {
            mediaElement = `<video src="${item.src}" loop muted playsinline preload="metadata"></video>`;
        } else {
            mediaElement = `<img src="${item.src}" alt="${item.title || ''}">`;
        }

        slideElement.innerHTML = `
            ${mediaElement}
      
        `;
        slider.appendChild(slideElement);
    });

    let currentIndex = 0;
    const totalSlides = medias.length;
    let touchStartX = 0;

    function handleMediaPlayback() {
        const slides = slider.querySelectorAll('.slide');
        slides.forEach((slide, index) => {
            const video = slide.querySelector('video');
            if (!video) return;
            try { video.pause(); } catch (e) {}
            if (index === currentIndex) {
                video.muted = true;
                const playPromise = video.play();
                if (playPromise && playPromise.catch) {
                    playPromise.catch(err => { /* autoplay blocked, ignore */ });
                }
            }
        });
    }

function updateDots() {
  if (!dotsContainer) return;

  const dots = dotsContainer.querySelectorAll('.dot');
  dots.forEach((dot, i) => {
    if (i === currentIndex) {
      dot.classList.add('active', 'large');
      dot.classList.remove('small');
    } else {
      dot.classList.remove('active', 'large');
      dot.classList.add('small');
    }
  });
}

 function initDots() {
  if (!dotsContainer) return;

  for (let i = 0; i < totalSlides; i++) {
    const dot = document.createElement('div');
    dot.classList.add('dot', 'small');

    // click handler
    dot.addEventListener('click', () => updateSlider(i));

    dotsContainer.appendChild(dot);
  }

  updateDots(); // set initial state
}
initDots();


    function updateSlider(newIndex) {
        if (typeof newIndex === 'number') currentIndex = newIndex;
        if (currentIndex < 0) currentIndex = totalSlides - 1;
        if (currentIndex >= totalSlides) currentIndex = 0;

        // transform slide container; assumes each slide is 100% width
        slider.style.transform = `translateX(-${currentIndex * 100}%)`;

        handleMediaPlayback();
        updateDots();
    }

    // attach controls only once
    if (prevBtn) prevBtn.addEventListener('click', () => updateSlider(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => updateSlider(currentIndex + 1));

    swiper.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
    swiper.addEventListener('touchend', (e) => {
        const touchEndX = e.changedTouches[0].screenX;
        if (touchEndX < touchStartX - 50) updateSlider(currentIndex + 1);
        if (touchEndX > touchStartX + 50) updateSlider(currentIndex - 1);
    });

    // If you want these slider videos to be part of the general video observer:
    // call observeVideos(swiper) - (this uses your existing observer function)
    if (typeof observeVideos === 'function') observeVideos(swiper);

    // Also init play/pause and mute buttons just for this card:
    if (typeof initVideoPlayPause === 'function') initVideoPlayPause(threadElem);
    if (typeof initVideoMuteButtons === 'function') initVideoMuteButtons(threadElem);

    // Start at first slide
    updateSlider(0);
}


// initialize sliders for pre-rendered cards
document.querySelectorAll('.post-card[data-thread-id]').forEach(threadElem => {
    initThreadSlider(threadElem);
});

  const threadContainer   = document.getElementById('thread-container');
  const loadMoreBtn       = document.getElementById('load-more');      // optional fallback button
  const loadingIndicator  = document.getElementById('loading');
  const loadingSpinner    = document.getElementById('loading-spinner');
  const endOfFeedMessage  = document.getElementById('end-of-feed');
  const sentinel          = document.getElementById('feed-sentinel');  // <div id="feed-sentinel"></div> at bottom

  let loading = false;
  let nextUrl = loadMoreBtn?.dataset.nextPage || (window.initialNextPage || null);
  const seen = new Set(Array.from(document.querySelectorAll('.post-card'))
                  .map(c => c.dataset.threadId).filter(Boolean));

  function showLoading(on) {
  if (!loadingIndicator || !loadingSpinner) return;
  loadingIndicator.style.display = on ? 'block' : 'none';
  loadingSpinner.classList.toggle('d-none', !on);
}


  function initCard(card) {
    // initialize only this card
    observeVideos(card);
    initVideoPlayPause(card);
    initVideoMuteButtons(card);
    initThreadSlider && initThreadSlider(card); // if you have it
  }

  function appendCardsFromHTML(html) {
    const temp = document.createElement('div');
    temp.innerHTML = html;

    const newCards = Array.from(temp.querySelectorAll('.post-card'));
    newCards.forEach(card => {
      const id = card.dataset.threadId;
      if (id && seen.has(id)) return;  // dedupe
      seen.add(id);

      const node = document.importNode(card, true);
      threadContainer.appendChild(node);
      initCard(node);
      window.refreshLikeDislikeStates(node);
    });

    // re-render feather icons inside new nodes
    if (window.feather) feather.replace();
  }
let ThreadEnd=false;

async function loadMore(url, replace = false) {
    if (loading || !url) return;
    loading = true;
    showLoading?.(true);

    try {
        const res = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const data = await res.json();

        if (replace) {
        ThreadEnd=false;
        endOfFeedMessage?.classList.add('hidden');
        loadMoreBtn?.classList.remove('hidden');
            document.getElementById('thread-container').innerHTML = data.html;
            window.refreshLikeDislikeStates();
            feather.replace();
            
        } else {
            appendCardsFromHTML(data.html);
        }

        nextUrl = data.nextPage || null;

      if (!nextUrl) {
      ThreadEnd=true;
        // end of feed
        loadMoreBtn?.classList.add('hidden');
        endOfFeedMessage?.classList.remove('hidden');
        spinnerObserver.disconnect();
      } else if (!ThreadEnd) {
        loadMoreBtn.dataset.nextPage = nextUrl;
        alert(nextUrl);
      }
    } catch (e) {
        console.error('loadMore failed', e);
    } finally {
        showLoading?.(false);
        loading = false;
    }
}
  // Button fallback
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => loadMore(loadMoreBtn.dataset.nextPage));
  }

  // Infinite scroll via sentinel
  const spinnerObserver = new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting) loadMore(nextUrl);
  }, { rootMargin: '400px 0px' });
    const showModalBtn = document.getElementById('show-post-modal-btn');
    const closeModalBtn = document.getElementById('close-modal-btn');
    const postModalOverlay = document.getElementById('post-modal-overlay');
    const newPostForm = document.getElementById('new-post-form');
    const postsFeed = document.querySelector('.posts-feed');
    
        showModalBtn.addEventListener('click', () => {
    requireAuth(() => {
        postModalOverlay.classList.add('active');
        });
    });
if (loadMoreBtn) {
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            loadMore(loadMoreBtn.dataset.nextPage);
        }
    }, {
        rootMargin: '0px 0px 200px 0px'
    });

    observer.observe(loadMoreBtn);
}

            // Start observing the loading spinner
            
   function updateUrl(param, value) {
    const params = new URLSearchParams(window.location.search);

    // set or remove param
    if (value === null || value === undefined || value === '') {
        params.delete(param);
    } else {
        params.set(param, value);
    }

    const url = `/forum?${params.toString()}`;

    // update browser URL (without reload)
    history.pushState(null, "", url);

    return url;
}
  
     
     
  // Initialize already-rendered cards once
  document.querySelectorAll('#sort-tabs li').forEach(tab => {
    tab.addEventListener('click', async function () {
        // UI update
        document.querySelectorAll('#sort-tabs li').forEach(li => li.classList.remove('active'));
        this.classList.add('active');
        moveActiveLine();

        const sort = this.dataset.sort;
        const url = updateUrl("sort", this.dataset.sort);

        // reset state
        seen.clear();
        nextUrl = null;

        // reset feed container
        const container = document.getElementById('thread-container');
        container.innerHTML = "";

        // load first page with replace = true
        await loadMore(url, true);

        // re-init cards (because loadMore just replaced HTML)
        document.querySelectorAll('.post-card').forEach(initCard);

        // re-attach infinite scroll sentinel
        if (sentinel) spinnerObserver.observe(sentinel);

        // update browser URL (no reload)
        history.pushState(null, "", url);
    });
});

// active line under nav
function moveActiveLine() {
    const active = document.querySelector('#sort-tabs li.active');
    const line = document.querySelector('.active-line');
    if (active && line) {
        line.style.width = active.offsetWidth + "px";
        line.style.left = active.offsetLeft + "px";
    }
}
window.addEventListener('resize', moveActiveLine);
window.addEventListener('DOMContentLoaded', moveActiveLine);

    document.addEventListener("click", (e) => {

        // Menu toggle
        if (e.target.closest(".menu-button")) {
            const button = e.target.closest(".menu-button");
            const optionsMenu = button.nextElementSibling;

            // Close other open menus
            document.querySelectorAll(".options-menu.show").forEach(openMenu => {
                if (openMenu !== optionsMenu) {
                    openMenu.classList.remove("show");
                    openMenu.previousElementSibling?.setAttribute("aria-expanded", "false");
                }
            });

            const expanded = button.getAttribute("aria-expanded") === "true";
            button.setAttribute("aria-expanded", !expanded);
            optionsMenu.classList.toggle("show");
        }

        // Close menus if click outside
        if (!e.target.closest(".menu-container")) {
            document.querySelectorAll(".options-menu.show").forEach(openMenu => {
                openMenu.classList.remove("show");
                openMenu.previousElementSibling?.setAttribute("aria-expanded", "false");
            });
        }

        // Read More / Less
        if (e.target.classList.contains("read-more-btn")) {
            const btn = e.target;
            const parent = btn.closest(".text-p");
            const shortText = parent.querySelector(".short-text");
            const fullText = parent.querySelector(".full-text");

            const isExpanded = fullText.style.display === "inline";
            fullText.style.display = isExpanded ? "none" : "inline";
            shortText.style.display = isExpanded ? "inline" : "none";
            btn.textContent = isExpanded ? "More" : "Less";
        }

        // Video mute/unmute toggle

    });


    // --- 2. VIDEO BEHAVIORS ---
 

// Global listener: close menus if clicked outside

// Preload the Lottie file


    const slidesDatas = window.slidesData || {};




    // Loop through each thread
/**
 * Initialize slider for a single thread element.
 * - threadElem: the article element (DOM node) for that thread
 */
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const toggleButton = document.getElementById('toggle-btn');
        const optionsContainer = document.getElementById('options-container');
        const optionIcons = document.querySelectorAll('.option-icon');
        const mainIndicator = document.querySelector('.main-indicator');

        // Use a Set to store unique selected icons
        const selectedIcons = new Set();

        // Drawer open/close logic
toggleButton.addEventListener('click', () => {
    optionsContainer.classList.toggle('active');

    // Hide main indicator when options are open
    if (optionsContainer.classList.contains('active')) {
        mainIndicator.classList.remove('visible');
    } else {
        // Restore indicator if selections exist
        updateMainIndicator();
    }
});


        // --- NEW: Indicator Logic ---

        function updateMainIndicator() {
            const count = selectedIcons.size;
            mainIndicator.textContent = count;

            if (count > 0) {
                mainIndicator.classList.add('visible');
            } else {
                mainIndicator.classList.remove('visible');
            }
        }

        optionIcons.forEach(icon => {
            icon.addEventListener('click', () => {
                const itemIndicator = icon.querySelector('.item-indicator');

                // Toggle selection state
                if (selectedIcons.has(icon)) {
                    // Item is already selected, so deselect it
                    selectedIcons.delete(icon);
                    icon.classList.remove('selected');
                    itemIndicator.classList.remove('visible');
                } else {
                    // Item is not selected, so select it
                    selectedIcons.add(icon);
                    icon.classList.add('selected');
                    itemIndicator.classList.add('visible');
                }

                // Update the main counter after every click
               // updateMainIndicator();
            });
        });
    // On load: set .active if user already liked/disliked
window.refreshLikeDislikeStates = function(container = document) {
    container.querySelectorAll('.like-btn').forEach(btn => {
        if (btn.dataset.liked === 'true') {
            btn.querySelector('i').classList.add('active');
        } else {
            btn.querySelector('i').classList.remove('active');
        }
    });

    container.querySelectorAll('.dislike-btn').forEach(btn => {
        if (btn.dataset.disliked === 'true') {
            btn.querySelector('i').classList.add('active');
        } else {
            btn.querySelector('i').classList.remove('active');
        }
    });
};

// Run globally
window.refreshLikeDislikeStates();

// Or only inside a component


    // Use event delegation so works on dynamically added posts too
    document.querySelector('.posts-feed').addEventListener('click', async (e) => {
        const likeBtn = e.target.closest('.like-btn');
        const dislikeBtn = e.target.closest('.dislike-btn');

        if (likeBtn) {
            const postId = likeBtn.dataset.postId;
            const liked = likeBtn.dataset.liked === 'true';

            // Toggle liked state
            likeBtn.dataset.liked = liked ? 'false' : 'true';

            // Also make sure to remove dislike if it was active
            const card = likeBtn.closest('.post-card');
            const dislikeBtnInCard = card.querySelector('.dislike-btn');
            if (!liked) { // user just liked
                likeBtn.querySelector('i').classList.add('active');
                dislikeBtnInCard.dataset.disliked = 'false';
                dislikeBtnInCard.querySelector('i').classList.remove('active');
            } else { // user removed like
                likeBtn.querySelector('i').classList.remove('active');
            }

            await vote(postId, liked ? null : 1, card); // if liked=true and clicked again, remove vote (send null), else send 1
        }

        if (dislikeBtn) {
            const postId = dislikeBtn.dataset.postId;
            const disliked = dislikeBtn.dataset.disliked === 'true';

            // Toggle disliked state
            dislikeBtn.dataset.disliked = disliked ? 'false' : 'true';

            const card = dislikeBtn.closest('.post-card');
            const likeBtnInCard = card.querySelector('.like-btn');
            if (!disliked) { // user just disliked
                dislikeBtn.querySelector('i').classList.add('active');
                likeBtnInCard.dataset.liked = 'false';
                likeBtnInCard.querySelector('i').classList.remove('active');
            } else { // user removed dislike
                dislikeBtn.querySelector('i').classList.remove('active');
                
            }

            await vote(postId, disliked ? null : 0, card); // if disliked=true and clicked again, remove vote (send null), else send 0
        }
    });

    // vote() sends the vote to backend
    async function vote(postId, type, card) {
        try {
            const res = await fetch(`/posts/${postId}/vote`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ type })
            });

            if (!res.ok) {
                console.error('Vote failed');
                return;
            }

            const data = await res.json();
            console.log('Vote success:', data);

            // Update counts in UI
            card.querySelector('.like-count').textContent = data.likes;
            card.querySelector('.dislike-count').textContent = data.dislikes;
        } catch (err) {
            console.error('Request error:', err);
        }
    }


    let selectedCategory = '';

    let activeTrigger = null; // track which button opened the modal
    
        const categoriesData = {
        "🖥️ Technology": ["Web Development", "Mobile Development", "Cybersecurity & Ethical Hacking", "AI & Machine Learning", "Hardware & Gadgets", "Cloud Computing & DevOps", "Open Source Projects", "Linux & Unix", "Data Science & Big Data"],
        "🎨 Design & Creativity": ["Graphic Design", "UI / UX", "3D Modeling & Animation", "Digital Art & Illustration", "Photography & Editing", "Motion Graphics", "Typography", "Branding & Identity"],
        "📚 Academics & Learning": ["STEM ", "Humanities & Social Sciences", "Language Learning", "Career & Internships", "Exam Preparation", "Study Tips & Productivity", "Research & Publishing"],
        "💼 Business & Startups": ["Entrepreneurship", "Marketing & Growth Hacking", "Product Management", "Freelancing & Consulting", "E-commerce & Dropshipping", "Investing & Finance", "Business Tools & Software"],
        "🎮 Gaming": ["PC Gaming", "Console Gaming", "Mobile Gaming", "Game Development", "Esports & Streaming", "Retro Games", "Mods & Custom Content"],
        "🎵 Arts, Music & Culture": ["Music Production", "Musical Instruments", "Singing & Vocal Training", "Literature & Writing", "Film & TV", "Anime & Manga", "Theatre & Performing Arts"],
        "🌱 Lifestyle & Personal Growth": ["Health & Fitness", "Nutrition & Diet", "Mental Health & Wellbeing", "Travel & Adventure", "Life Hacks & Minimalism", "Relationships & Advice", "Motivation & Self-Improvement"],
        "🛠️ DIY & Hobbies": ["Woodworking", "Electronics & Arduino", "Home Automation & Smart Homes", "Gardening", "Cooking & Baking", "Cars & Motorcycles", "Collectibles & Memorabilia"],
        "📷 Community & Discussion": ["Off-topic Chat", "Ask Me Anything (AMA)", "Memes & Humor", "Local Communities & Meetups", "News & Current Events", "Debates & Opinions"],
    };

    // --- DOM ELEMENTS ---
    const categorySelectorBtn = document.getElementById('category-btn');
    const modal = document.getElementById('category-modal');
    const closeCatBtn = document.getElementById('close-cat-btn');
    const categoryList = document.getElementById('category-list');
    const searchInput = document.getElementById('search-input');
const catFilter=document.getElementById('category-filter');
    // [
    //   ["🖥️ Technology", ["Web Development", ...]],
    //   ["🎨 Design & Creativity", ["Graphic Design", ...]],
    //   ...
    // ]

    const renderCategories = () => {

        let content = '';
        for (const [title, subcategories] of Object.entries(categoriesData)) {

            content += `
                <div class="category-block">
                    <h4 class="category-title">${title}</h4>
                    <div class="category-buttons">
                        ${subcategories.map(sub => `<button class="category-item-btn" style="background-color:#EBEFF5;">${sub}</button>`).join('')}
                    </div>
                </div>
            `;
        }
        categoryList.innerHTML = content;
    };

    // Function to open the modal
    
const openModal = (trigger) => {
    activeTrigger = trigger; // save which button triggered it
    modal.classList.add('active');
    searchInput.value = '';
    handleSearch();
   
};
    // Function to close the modal

const closeModal = () => {
    modal.classList.remove('active');
    activeTrigger = null; // reset
};

    // Function to handle category selection


const handleCategorySelect = async (e) => {
alert("handle");
    if (!e.target.classList.contains('category-item-btn')) return;

         selectedCategory = e.target.textContent;
        let temp = 2;
        const entries = Object.entries(categoriesData);
        let calculatedCategoryId = null;

        for (let i = 0; i < entries.length; i++) {
            const idof = entries[i][1].indexOf(selectedCategory);
            const len_idof = entries[i][1].length;
            if (idof == -1) {
                temp = Number(temp + 1 + len_idof);
            } else {
                calculatedCategoryId = Number(idof + temp);
                console.log((i + 1) + ". " + calculatedCategoryId);
                break;
            }
        }
        alert(activeTrigger.id);
    if (activeTrigger?.id === "category-btn") {
        // Button A → update form

        document.getElementById('post-category').value = calculatedCategoryId;
        activeTrigger.querySelector('h5').textContent = selectedCategory;
    } else if (activeTrigger?.id === "category-filter") {
    
            
const url = updateUrl("category", calculatedCategoryId);
alert(url);
        // reset state
        seen.clear();
        nextUrl = null;

        // reset feed container
        const container = document.getElementById('thread-container');
        container.innerHTML = "";

        // load first page with replace = true
        await loadMore(url, true);

        // re-init cards (because loadMore just replaced HTML)
        document.querySelectorAll('.post-card').forEach(initCard);

        // re-attach infinite scroll sentinel
        if (sentinel) spinnerObserver.observe(sentinel);

        // update browser URL (no reload)
        history.pushState(null, "", url);
        // Button B → do filtering or something else
        activeTrigger.querySelector('h5').textContent = selectedCategory;
        console.log("Filtering feed by:", selectedCategory);
    }

    closeModal();
};
    // Function to handle search/filter
    const handleSearch = () => {
        const searchTerm = searchInput.value.toLowerCase();

        document.querySelectorAll('.category-block').forEach(block => {
            let hasVisibleButton = false;
            const buttons = block.querySelectorAll('.category-item-btn');

            buttons.forEach(button => {
                const buttonText = button.textContent.toLowerCase();
                if (buttonText.includes(searchTerm)) {
                    button.classList.remove('hidden');
                    hasVisibleButton = true;
                } else {
                    button.classList.add('hidden');
                }
            });

            // Hide the entire block (including title) if no buttons match
            if (hasVisibleButton) {
                block.classList.remove('hidden');
            } else {
                block.classList.add('hidden');
            }
        });
    };

    // --- EVENT LISTENERS ---
    
    categorySelectorBtn.addEventListener('click', () => openModal(categorySelectorBtn));
catFilter.addEventListener('click', () => openModal(catFilter));

    closeCatBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        // Close modal if overlay is clicked, but not the card itself
        if (e.target === modal) {
            closeModal();
            
        }
    });

    // Use event delegation for category button clicks for efficiency
    categoryList.addEventListener('click', handleCategorySelect);

    searchInput.addEventListener('input', handleSearch);

    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
   
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
             
        }
    });

    // --- INITIALIZATION ---
    renderCategories();
    // --- FUNCTIONS ---
    
    // Show modal


    // Hide modal
    closeModalBtn.addEventListener('click', () => {
        postModalOverlay.classList.remove('active');
    });

    // Hide modal when clicking outside content
    postModalOverlay.addEventListener('click', (e) => {
        if (e.target === postModalOverlay) {
            postModalOverlay.classList.remove('active');
        }
    });

    // Handle form submit with fetch
    newPostForm.addEventListener('submit', async (e) => {
        e.preventDefault(); // Stop default form POST

        const title = document.getElementById('post-title').value;
        const content = document.getElementById('post-content').value;
        const category = document.getElementById('post-category').value;
        

        try {
            const response = await fetch('/forum', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ title, content, category})
            });

            if (!response.ok) {
                const errorData = await response.json();
                console.error('Error:', errorData);
                return;
            }

            const data = await response.json();
            console.log('Post saved:', data);

            // Optionally add new post to DOM
            const newPost = document.createElement('article');
            newPost.classList.add('post-card');
            newPost.innerHTML = `
                           <div class="post-category-header">
                <h4><span class="category-dot" style="background-color: #28a745;"></span> ${selectedCategory}</h4>
                <i class="fas fa-ellipsis-h"></i>
            </div>
            <h2>${title}</h2>
            <div class="post-meta">
                <span class="tag">#new</span>
                
            </div>
            <div class="answer-author">
                    <img src="https://i.pravatar.cc/30?u=1" alt="User 1">
                    <div class="author-coment">
                        <strong> ${data.username} </strong>
                        <span class="meta-info">Just now • 0 answers</span>
                    </div>
                </div>
            <div class="post-content-body" style="padding: 15px 0;">
                <p>${content}</p>
            </div>
            <div class="post-actions">
                <span><i class="fas fa-share-alt"></i> Share</span>
                <span><i class="fas fa-pen-to-square"></i> Write answer</span>
                <span><i class="fas fa-bookmark"></i> Save</span>
            </div>
            `;
            postsFeed.prepend(newPost);

            // Reset and close
            newPostForm.reset();
            postModalOverlay.classList.remove('active');

        } catch (error) {
            console.error('Request error:', error);
        }
    });
                // --- Get references to the DOM elements ---
            const sortButton = document.getElementById('sortButton');
            const sortButtonText = document.getElementById('sortButtonText');
            const sortMenu = document.getElementById('sortMenu');
            const sortIcon = document.getElementById('sortIcon');
            const sortOptions = document.querySelectorAll('.sort-by-option');

            // --- Toggle menu visibility on button click ---
            sortButton.addEventListener('click', (event) => {
                event.stopPropagation(); // Prevents the 'document' click listener from firing immediately
                sortMenu.classList.toggle('active');
                sortIcon.classList.toggle('active');
                sortButton.classList.toggle('active');
            });

            // --- Handle selection of a sort option ---
sortOptions.forEach(option => {
    option.addEventListener('click', async () => {  // ← add async here
        const selectedText = option.querySelector('span').textContent;
        const selectedValue = option.getAttribute('data-value');

        // Generate URL with your helper
        const url = updateUrl("time", selectedValue);

        // reset state
        seen.clear();
        nextUrl = null;

        // reset feed container
        const container = document.getElementById('thread-container');
        container.innerHTML = "";

        // load first page with replace = true
        await loadMore(url, true);

        // re-init cards
        document.querySelectorAll('.post-card').forEach(initCard);

        // re-attach infinite scroll sentinel
        if (sentinel) spinnerObserver.observe(sentinel);

        // update browser URL (no reload)
        history.pushState(null, "", url);

        // Update the button text
        sortButtonText.textContent = `Sort by: ${selectedText}`;

        // Close the menu
        closeMenu();

        console.log(`Sorting by: ${selectedValue}`);
    });
});


            // --- Close the menu when clicking outside of it ---
            document.addEventListener('click', (event) => {
                if (!sortButton.contains(event.target) && !sortMenu.contains(event.target)) {
                    closeMenu();
                }
            });

            // --- Helper function to close the menu ---
            function closeMenu() {
                sortMenu.classList.remove('active');
                sortIcon.classList.remove('active');
                sortButton.classList.remove('active');
            }
                
    
        });
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {




});

        document.addEventListener('DOMContentLoaded', () => {

        });


</script>



@endpush





