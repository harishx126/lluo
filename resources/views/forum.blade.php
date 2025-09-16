@extends('app')

@section('title', 'forum')

@section('content')

   <div class="container">
        <header>
            <div class="logo">Geek Forum</div>
            <nav class="user-nav">
                <i class="fa-regular fa-comment-dots"></i>
                <img src="https://i.pravatar.cc/40?u=user" alt="User Avatar" class="user-avatar">
            </nav>
        </header>

        <main class="main-content">

            <div class="feed-column">
                <div class="head-container">
                    <header style="display:none;">
                        <div class="logo">Geek Forum</div>
                        <nav class="user-nav">
                            <i class="fa-regular fa-comment-dots"></i>
                            <img src="https://i.pravatar.cc/40?u=user" alt="User Avatar" class="user-avatar">
                        </nav>
                    </header>
                    <div class="search-container">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search for a topic or a question">
                    </div>

                    <nav class="feed-nav">
                        <ul>
                            <li class="active"><i class="fa-solid fa-bolt"></i> Latest Questions</li>
                            <li><i class="fa-solid fa-fire"></i> Trending Topics</li>
                            <li><i class="fa-solid fa-award"></i> Most Answered</li>
                        </ul>
                        <div class="active-line"></div>
                    </nav>

                </div>
                <div class="posts-container">
                    <div class="cat-div">
                        <button class="category-btn">
                            <h5>Category</h5>
                        </button>
                        <button class="category-btn">
                            <h5>Sort</h5>
                        </button>
                    </div>
                    <div class="posts-feed">
                        <article class="post-card">
                            <div class="post-category-header">
                                <h4><span class="category-dot"></span> Design</h4>
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                            <h2>How can I start my career as a Product Designer?</h2>
                            <div class="post-meta">
                                <span class="tag">#design</span>
                                <span class="tag">#technology</span>
                                <span class="tag">#career</span>
                                <span class="meta-info">2 days ago • 12 answers</span>
                            </div>
                            <div class="post-actions">
                                <span><i class="fas fa-share-alt"></i> Share</span>
                                <span><i class="fas fa-pen-to-square"></i> Write answer</span>
                                <span><i class="fas fa-bookmark"></i> Save</span>
                                <div class="post-views">255 <i class="fa-solid fa-eye"></i></div>
                            </div>

                            <div class="top-answer">
                                <h5>Top Answer</h5>
                                <div class="answer-author">
                                    <img src="https://i.pravatar.cc/30?u=johan" alt="Johan Pritchel">
                                    <div>
                                        <strong>Johan Pritchel</strong>
                                        <small>1 day ago</small>
                                    </div>
                                </div>
                                <p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. St...</p>
                                <button class="read-all-btn">Read all answers</button>
                            </div>
                        </article>

                        <article class="post-card">
                            <div class="post-category-header">
                                <h4><span class="category-dot" style="background-color: #f0ad4e;"></span> Casual</h4>
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                            <h2>Guys please give me a suggestion for a book to read from!</h2>
                            <div class="post-meta">
                                <span class="tag">#design</span>
                                <span class="tag">#technology</span>
                                <span class="tag">#career</span>
                                <span class="meta-info">2 days ago • 12 answers</span>
                            </div>
                            <div class="post-actions">
                                <span><i class="fas fa-share-alt"></i> Share</span>
                                <span><i class="fas fa-pen-to-square"></i> Write answer</span>
                                <span><i class="fas fa-bookmark"></i> Save</span>
                            </div>

                            <div class="poll-results">
                                <div class="poll-option">
                                    <div class="poll-bar" style="width: 60%;"><span>60%</span> The Adventures of Sherlock Holmes</div>
                                </div>
                                <div class="poll-option">
                                    <div class="poll-bar" style="width: 29%; background-color: #a3d7ff;"><span>29%</span> How can I start my career</div>
                                </div>
                                <div class="poll-option">
                                    <div class="poll-bar" style="width: 12%; background-color: #cce5ff;"><span>12%</span> How can I start my career</div>
                                </div>
                            </div>
                        </article>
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

    <div id="post-modal-overlay">
        <div class="post-modal-content">
            <button id="close-modal-btn" class="close-btn">&times;</button>
            <h2>Create a New Post</h2>
            <form id="new-post-form">
                <div class="form-group">
                    <label for="post-title">Title</label>
                    <input type="text" id="post-title" placeholder="Enter a descriptive title" required>
                </div>
                <div class="form-group">
                    <label for="post-content">Content</label>
                    <textarea id="post-content" rows="6" placeholder="What's on your mind?" required></textarea>
                </div>
                <button type="submit" class="submit-btn">Post</button>
            </form>
        </div>
    </div>


@endsection		
@push('scripts')
	<script>
	
	document.addEventListener("DOMContentLoaded", function () {
    const html = document.documentElement;
const themeToggle = document.getElementById("themeToggle");
const themeIcon = document.getElementById("themeIcon");
const fader = document.getElementById("theme-fader");

const iconMoon = feather.icons["moon"].toSvg({ class: "align-middle" });
const iconSun = feather.icons["sun"].toSvg({ class: "align-middle" });

function applyTheme(theme) {
  if (theme === "dark") {
    html.classList.add("dark-mode");
    themeToggle.innerHTML = iconSun;
  } else {
    html.classList.remove("dark-mode");
    themeToggle.innerHTML = iconMoon;
  }
  feather.replace();
}

themeToggle.addEventListener("click", () => {
  const isDark = html.classList.contains("dark-mode");
  const newTheme = isDark ? "light" : "dark";

  // 🔥 Fade in overlay
  fader.style.opacity = 1;
  fader.style.pointerEvents = "auto";

  setTimeout(() => {
    applyTheme(newTheme);
    localStorage.setItem("theme", newTheme);

    // 🔥 Fade out overlay
    fader.style.opacity = 0;
    setTimeout(() => {
      fader.style.pointerEvents = "none";
    }, 400); // match the transition time
  }, 100); // slight delay before switching theme
});

});

</script>






	@endpush