<!-- resources/views/partials/sidebar.blade.php -->
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="index.html">
          <span class="align-middle">AdminKit</span>
           </a>

				<ul class="sidebar-nav">
					<li class="sidebar-header">
						Pages
					</li>

					<li class="sidebar-item {{ request()->is('/') ? 'active' : '' }}">
						<a class="sidebar-link" href="/">
              <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
            </a>
					</li>


					<li class="sidebar-item">
						<a class="sidebar-link" href="/sign-in">
              <i class="align-middle" data-feather="log-in"></i> <span class="align-middle">Sign In</span>
            </a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="/sign-up">
              <i class="align-middle" data-feather="user-plus"></i> <span class="align-middle">Sign Up</span>
            </a>
					</li>

						<li class="sidebar-item {{ request()->is('forum') ? 'active' : '' }}">
						<a class="sidebar-link" href="/forum?sort=latest">
              <i class="align-middle" data-feather="book"></i> <span class="align-middle">Forum</span>
            </a>
					</li>

					<li class="sidebar-header">
						Tools & Components
					</li>

				</ul>

	
			</div>
		</nav>
