<!-- resources/views/partials/navbar.blade.php -->
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
               <i class="hamburger align-self-center"></i>
              </a>

				<div class="navbar-collapse collapse">
					<ul class="navbar-nav navbar-align">
					    @auth
						<li class="nav-item dropdown">
							<a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
								<div class="position-relative">
									<i class="align-middle" data-feather="bell"></i>
									<span class="indicator">1</span>
								</div>
							</a>
							<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
								<div class="dropdown-menu-header">
									1 New Notifications
								</div>
								<div class="list-group">
	
									<a href="#" class="list-group-item">
										<div class="row g-0 align-items-center">
											<div class="col-2">
												<i class="text-warning" data-feather="bell"></i>
											</div>
											<div class="col-10">
												<div class="text-dark">Welcome </div>
												<div class="text-muted small mt-1">Enjoy your journey in Genxd.</div>
												<div class="text-muted small mt-1">1m ago</div>
											</div>
										</div>
									</a>

								</div>
	
							</div>
						</li>
						@endauth
<li class="nav-item mx-3">
  <button id="themeToggle" class="btn btn-link nav-icon p-0 border-0">
    <i id="themeIcon" data-feather="moon" class="align-middle"></i>
  </button>
</li>


<li class="nav-item dropdown">
    @auth
    <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                <i class="align-middle" data-feather="settings"></i>
              </a>
        <a class="nav-icon dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
            <i id="themeIcon" data-feather="user" class="align-middle"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="{{ route('profile.show', Auth::user()->username_tag) }}">
                <i class="align-middle me-1" data-feather="user"></i> Profile
            </a>
            <a class="dropdown-item" href="#">
                <i class="align-middle me-1" data-feather="pie-chart"></i> Analytics
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="index.html">
                <i class="align-middle me-1" data-feather="settings"></i> Settings & Privacy
            </a>
            <a class="dropdown-item" href="#">
                <i class="align-middle me-1" data-feather="help-circle"></i> Help Center
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="align-middle me-2" data-feather="log-out"></i> Log out
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    @else
  <a class="nav-icon d-inline-block d-sm-none" href="{{ route('sign-in') }}">
    <i class="align-middle" data-feather="user-plus"></i>
</a>

        <a class="nav-icon d-none d-sm-inline-block" href="{{ route('sign-in') }}">
            <i id="themeIcon" data-feather="user-plus" class="align-middle"></i>
        </a>
    @endauth
</li>

					</ul>
				</div>
			</nav>