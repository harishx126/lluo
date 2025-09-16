@extends('layouts.guest')

@section('content')


<div style="position: absolute; top: 20px; right: 20px; z-index: 100; display: flex; gap: 8px;">

<button id="themeToggle" class="btn btn-link nav-icon p-0 border-0">
    <i id="themeIcon" data-feather="moon" class="align-middle"></i>
  </button>
  
</div>

  <div class="login-container">
    <!-- Theme toggle links -->
<form id="login-form" class="login-form" method="POST" action="{{ route('login') }}">
        @csrf
    
      <h2>Sign In</h2>

      <label>Email</label>
      <input type="email" name="email" placeholder="your@email.com" required />
      <label>Password</label>

      <input type="password" name="password" placeholder="••••••••" required />

<div class="options">

<div class="checkbox-wrapper-4">
    <input class="inp-cbx" name="remember" id="remember" type="checkbox" />
    <label class="cbx" for="remember"><span>
            <svg width="12px" height="10px">
                <use xlink:href="#check-4"></use>
            </svg></span><span>Remember</span></label>
    <svg class="inline-svg">
        <symbol id="check-4" viewbox="0 0 12 10">
            <polyline points="1.5 6 4.5 9 10.5 1"></polyline>
        </symbol>
    </svg>
</div>

 
  <a href="#">Forgot password?</a>
</div>

<p class="error" style="display: none;"> error </p>
      <button type="submit" id="submit" >Sign In</button>

      <p class="signup-link">
        Don't have an account? <a href="{{ route('sign-up') }}">Sign up</a>
      </p>
    </form>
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
   // stylesheet.href = "/css/login-dark.css";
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
