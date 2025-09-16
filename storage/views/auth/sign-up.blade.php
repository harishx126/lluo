@extends('layouts.guest-signup')

@section('title', 'Sign Up')

@section('content')
<div style="position: absolute; top: 20px; right: 20px; z-index: 100; display: flex; gap: 8px;">

<a id="themeToggle" class="nav-icon">
  <i id="themeIcon" data-feather="moon" class="align-middle"></i>
</a>


  
</div>
<div class="container">
<form id="registerForm" class="registerForm" method="POST" action="{{ route('register') }}">
        @csrf
    <h2>Create an account</h2>

    <div class="input-group">
      <input type="text" name="name1" class="half-width" placeholder="First name" required />
      <input type="text" name="name2" class="half-width" placeholder="Last name" required />
    </div>

    <input type="email" name="email" class="full-width" placeholder="Email" required />
    <p class="error" style="display: none;"> error </p>
    <div class="password-group full-width">
      <input id="passwordField" type="password" name="password" placeholder="Enter your password" required />
      <a id="togglePassword" class="toggle-password">
  <i id="eye-off" data-feather="eye-off" class="align-middle"></i>
  <i id="eye" data-feather="eye" class="align-middle" style="display:none;"></i>
</a>
    </div>
    <div class="container-text">
    <p class="min-len" style="display: none;"> error </p>

    <p class="login-link">Already have an account? <a href="{{ route('sign-in') }}">Log in</a></p>
</div>

    <button type="submit" id="submit" class="btn">
      <span class="btn-text">Create Account</span>
      <span class="btn-loader" style="display: none;"></span>
    </button>

    <div class="divider">Or register with</div>

    <div class="socials">
      <button type="button" class="google">G Google</button>
      <button type="button" class="apple"> Apple</button>
 
    </div>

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

  const passwordField = document.getElementById('passwordField');
  const togglePassword = document.getElementById('togglePassword');
  const eye = document.getElementById('eye');
  const eyeoff = document.getElementById('eye-off');

  togglePassword.addEventListener('click', () => {
    const isPassword = passwordField.type === 'password';
    passwordField.type = isPassword ? 'text' : 'password';

    eyeoff.style.display = isPassword ? 'none' : 'inline';
    eye.style.display = isPassword ? 'inline' : 'none';
  });
  
</script>
@endpush