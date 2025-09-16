  @extends('profile.show')

@section('title', 'Profile')

@section('content')
     <div class="profile-container">
        <header class="breadcrumb-container">
            <button class="back-btn" onclick="goBack()" aria-label="Go back">
                <svg  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="width:20px; height:20px; color:#6b7280;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
            </button>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>
        </header>

        <main class="profile-layout">
            <aside class="profile-sidebar">
                <div class="profile-card">
                    <div class="profile-card-header-bg"></div>
                    <div class="profile-avatar-container">
                        <img src="{{ $user->profile_pic ?? 'https://i.pravatar.cc/30?u=' . $user->id }}" alt="User Avatar" class="profile-avatar">
                        
                        <h1 class="profile-name">{{ $user->name }}</h1>
                        <p class="profile-username">{{ $user->username_tag }}</p>
                    </div>

                    <div class="profile-actions">
                         <button class="btn btn-primary-custom" style="background-color:#7F56D9;">Follow</button>
                         <button class="btn btn-secondary-custom">Message</button>
                    </div>

                    <p class="profile-bio">
                        Senior UX Designer at Google. Passionate about creating human-centered designs that make a difference. Coffee addict & dog lover.
                    </p>

                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-number">4</div>
                            <div class="stat-label">Posts</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">4</div>
                            <div class="stat-label">Followers</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Following</div>
                        </div>
                    </div>
                    
                    <ul class="info-list">
                        <li class="info-list-item">
                            <i data-lucide="map-pin"></i> <p>India</p>
                        </li>

                        <li class="info-list-item">
                            <i data-lucide="briefcase"></i> <p>Developer</p>
                        </li>
                        <li class="info-list-item">
                            <i data-lucide="calendar"></i> <p>Joined {{ $user->created_at->format('F Y') }}</p>
                        </li>
                    </ul>
                </div>
            </aside>

            <section class="profile-content">
                <div class="profile-card">
                    <ul class="tabs-nav" role="tablist">
                        <li>
                            <button class="tab-button active" data-tab-target="#posts" role="tab" aria-selected="true">Posts</button>
                        </li>
                        <li>
                            <button class="tab-button" data-tab-target="#media" role="tab" aria-selected="false">Media</button>
                        </li>
                        <li>
                            <button class="tab-button" data-tab-target="#likes" role="tab" aria-selected="false">Likes</button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="posts" role="tabpanel">
                           <div class="post-grid">
                           <p style="color: #6b7280; margin:0 auto;">No Post Yet.</p>
                           </div>
                        </div>
                        <div class="tab-pane" id="media" role="tabpanel">
                             <p style="text-align: center; color: #6b7280; margin-top: 3rem;">Media content will be displayed here.</p>
                        </div>
                        <div class="tab-pane" id="likes" role="tabpanel">
                            <p style="text-align: center; color: #6b7280; margin-top: 3rem;">Content liked by the user will be displayed here.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    @endsection

@push('scripts')

    <script>
      // Initialize Lucide Icons
      lucide.createIcons();

      // --- Simple Tab Functionality ---
      const tabButtons = document.querySelectorAll('.tab-button');
      const tabPanes = document.querySelectorAll('.tab-pane');

      tabButtons.forEach(button => {
        button.addEventListener('click', () => {
          // Get the target pane ID from the data-tab-target attribute
          const targetId = button.getAttribute('data-tab-target');
          const targetPane = document.querySelector(targetId);

          // Deactivate all buttons and panes first
          tabButtons.forEach(btn => {
            btn.classList.remove('active');
            btn.setAttribute('aria-selected', 'false');
          });
          tabPanes.forEach(pane => {
            pane.classList.remove('active');
          });

          // Activate the clicked button and its corresponding pane
          button.classList.add('active');
          button.setAttribute('aria-selected', 'true');
          if (targetPane) {
            targetPane.classList.add('active');
          }
        });
      });
      
    </script>
    <script>
  function goBack() {
    if (document.referrer !== "") {
      history.back(); // go back if there is history
    } else {
      window.location.href = "/"; // fallback (home or wherever you want)
    }
  }
</script>
@endpush