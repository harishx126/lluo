<!-- resources/views/partials/sidebar.blade.php -->
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="index.html">
          <span class="align-middle">Genxd</span>
           </a>

				<ul class="sidebar-nav">
					<li class="sidebar-header">
						Pages
					</li>

					<li class="sidebar-item {{ request()->is('/') ? 'active' : '' }}">
						<a class="sidebar-link" href="/">
              <i class="align-middle" data-feather="home"></i> <span class="align-middle">Home</span>
            </a>
					</li>




						<li class="sidebar-item {{ request()->is('forum') ? 'active' : '' }}">
						<a class="sidebar-link" href="/forum?sort=latest">
              <i class="align-middle" data-feather="book"></i> <span class="align-middle">Forum</span>
            </a>
					</li>
					<li class="sidebar-header">
						Chats and Communities 
					</li>
 	<li class="sidebar-item {{ request()->is('chats') ? 'active' : '' }}">
						<a class="sidebar-link" >
        <i class="align-middle" data-feather="message-circle"></i> <span class="align-middle">chats</span>
            </a>
					</li>
 	<li class="sidebar-item {{ request()->is('communities') ? 'active' : '' }}">
						<a class="sidebar-link" >
        <i class="align-middle" data-feather="globe"></i> <span class="align-middle">communities</span>
            </a>
					</li>					
					<li class="sidebar-header">
						Tools & Components
					</li>
					<li class="sidebar-item {{ request()->is('tools') ? 'active' : '' }}">
						<a class="sidebar-link" >
              <i class="align-middle" data-feather="grid"></i> <span class="align-middle">ToolBots</span>
            </a>
					</li>
				</ul>

	
			</div>
		</nav>
