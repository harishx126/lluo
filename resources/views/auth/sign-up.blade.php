@extends('layouts.guest-signup')

@section('title', 'Sign Up')

@section('content')
<script src="{{ asset('js/auth-google.js') }}"></script>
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
    <div class="_c-f1x3d5">

        <!-- Google Icon Button -->
        <button type="button" onclick="window.location='{{ route('google.login') }}'" aria-label="Sign in with Google" class="_s-b8k1l4 _g-m5n6p0">
            <div class="_i-c4v3b2-g">
                <!-- Google SVG Icon -->
                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                    <path fill="none" d="M0 0h48v48H0z"></path>
                </svg>
            </div>
        </button>

        <!-- Twitter (X) Icon Button -->
        <button type="button" aria-label="Sign in with X" class="_s-b8k1l4 _t-q9r8s7">
            <div class="_i-c1n2m3-t">
                <!-- Twitter (X) SVG Icon -->
                <svg xmlns="http://www.w.org/2000/svg" viewBox="0 0 640 640">
                    <path fill="white" d="M453.2 112L523.8 112L369.6 288.2L551 528L409 528L297.7 382.6L170.5 528L99.8 528L264.7 339.5L90.8 112L236.4 112L336.9 244.9L453.2 112zM428.4 485.8L467.5 485.8L215.1 152L173.1 152L428.4 485.8z"/>
                </svg>
            </div>
        </button>

    </div>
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