<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>@yield('title', 'Dashboard')</title>
	    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.6/lottie.min.js"></script>
	

	<script>
  (() => {
    const theme = localStorage.getItem("theme");
    if (theme === "dark") {
      document.documentElement.classList.add("dark-mode");
    }
  })();
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const themeToggle = document.getElementById("themeToggle");
  const themeIcon = document.getElementById("themeIcon");

  const theme = localStorage.getItem("theme") || "light";

  if (!themeToggle || !themeIcon) return;

  const icon = theme === "dark"
    ? feather.icons["sun"].toSvg({ class: "align-middle" })
    : feather.icons["moon"].toSvg({ class: "align-middle" });

  themeToggle.innerHTML = icon;
  feather.replace();
});
</script>

	<style>
	
	body,
.main,
.content,
.sidebar,
.navbar,
.card,
.dropdown-menu,
h1, h2, h3, h4, h5, h6,
p, span, a, .text-dark, .text-muted,
.stat, .hamburger, .hamburger::before, .hamburger::after,
.sidebar-link svg {
  transition: background-color 0.4s ease, color 0.4s ease, stroke 0.4s ease;
}

body,
.main,
.content,
.container-fluid,
main,
.page-wrapper {
  background-color: #eff1fd !important; /* replace with your color */
}
body{
font-family: 'Poppins', sans-serif;
}

  .dark-mode body {
  font-family: 'Poppins', sans-serif;
    background-color: #121212;
    color: #f0f0f0;
    
  }
 .dark-mode body,
.dark-mode .main,
.dark-mode .content,
.dark-mode .container-fluid,
.dark-mode main,
.dark-mode .page-wrapper {
  background-color: #1e1b2e !important;
  
}
  .dark-mode .card,
  .dark-mode .navbar,
  .dark-mode .sidebar,
  .dark-mode .dropdown-menu {
    background-color: #2c2740;
    color: #f0f0f0;
  }
  .dark-mode .card-title {
  color: #f0f0f0 !important;
  
}
.dark-mode .text-muted {
  color: #adb5bd !important;
  
}
.dark-mode .card-header {
  background-color: #2c2740;
}

.sidebar {
  transition: 
    background-color 0.4s ease,
    margin-left 0.2s ease; /* restore sidebar slide animation */
}




  .dark-mode .flatpickr-day {
  color: #adb5bd !important;  
}
  .dark-mode .flatpickr-day.prevMonthDay {
  color: #495057 !important;
}
  .dark-mode .flatpickr-weekday {
  color: #dee2e6 !important;
}
  .dark-mode .flatpickr-day.selected {
  color: #f0f0f0 !important;
}
  .dark-mode .flatpickr-prev-month {
  color: #f8f9fa !important;
}
  .dark-mode .flatpickr-month {
  color: #f8f9fa !important;
}
  .dark-mode .flatpickr-next-month {
  color: #f8f9fa !important;
}
  .dark-mode .nav-icon{
  color: #e9ecef !important;
}
  .dark-mode .nav-icon:hover{
  color: #9c6bff !important;
}
  .dark-mode .sidebar-toggle{
  color: #f8f9fa !important;
}
  .dark-mode .nav-link{
  color: #f8f9fa !important;
}
.dark-mode .hamburger,
.dark-mode .hamburger::before,
.dark-mode .hamburger::after {
  background-color: #f8f9fa !important;
}

  .dark-mode .sidebar-content{
  background-color: #2c2740 !important;
}
  .dark-mode .sidebar-brand{
  color: #f0f0f0 !important;
}

  .dark-mode .footer.footer{
  background-color: #1e1b2e !important;
}

  .dark-mode .sidebar-header{
  color: #f0f0f0 !important;
}
.dark-mode .sidebar-link,
.dark-mode .sidebar-link svg {
  color: #f0f0f0 !important;
  stroke: #f0f0f0 !important;
  background-color:#2c2740;
}
.dark-mode .stat {
  background-color: #2c2740 !important;
}


 :root {
  --bs-heading-color: #111;
  --bs-body-color: #212529;
  --bs-bg-color: #fff;
}

.dark-mode {
  --bs-heading-color: #f0f0f0;
  --bs-body-color: #ccc;
  --bs-bg-color: #121212;
}
#theme-fader {
  position: fixed;
  inset: 0;
  background: #121212;
  z-index: 9999;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.4s ease;
}

</style>

</head>
<body>

	<div class="wrapper">
		@include('partials.sidebar')
		<div class="main">
			@include('partials.navbar')
			<main class="content">
				<div class="container-fluid p-0">
					@yield('content')
				</div>
			</main>
			@include('partials.footer')
		</div>
	</div>

	<script src="{{ asset('js/app.js') }}"></script>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
			feather.replace();
		});
	</script>
	@stack('scripts')
	<!-- Fade transition overlay -->
<div id="theme-fader"></div>

</body>
</html>
