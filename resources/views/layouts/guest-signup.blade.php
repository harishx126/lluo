<!-- resources/views/layouts/guest-signup.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Auth')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://www.genxd.xyz/css/light-signup.css">
     <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="https://www.genxd.xyz/css/stylesheet.css">
         <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
     
  <script>
    if (localStorage.getItem("theme") === "dark") {
      document.documentElement.classList.add("dark-mode");
    }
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
   // stylesheet.href = "/css/login-dark.css";
   
  themeToggle.innerHTML = icon;
  feather.replace();
});

</script>
  <style>
 /* Default (light theme) styles here if needed, or leave as is */

/* Dark theme styles */
.dark-mode body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background-color: #1e1b2e;
  color: #ffffff;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

  .dark-mode .nav-icon{
  color: #e9ecef !important;
}
  .dark-mode .nav-icon:hover{
  color: #9c6bff !important;
}
.dark-mode .registerForm h2 {
  text-align: center;
  margin-bottom: 24px;
  color: #fff;
}
.dark-mode .theme-toggle a:hover {
  opacity: 0.7;
}
.dark-mode .container {
  max-width: 420px;
  padding: 2rem;
  border-radius: 12px;
  background-color: #2c2740;
  box-shadow: 0 0 15px rgba(0,0,0,0.4);
  width: 100%;
}

.dark-mode .container a {
  color: #b98aff;
  text-decoration: none;
}

.dark-mode .input-group {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  margin-bottom: 15px;
}
.dark-mode input::placeholder {
  color: #868484; /* softer placeholder color */
  opacity: 1;     /* make sure it's visible on dark backgrounds */
}

.dark-mode .half-width {
  width: 100%;
}

.dark-mode .full-width,
.dark-mode .password-group {
  width: 100%;
  margin-bottom: 15px;
}

.dark-mode input {
  font-family: 'inter', sans-serif;
  background-color: #3c3654;
  width: 100%;
  padding: 12px;
  border: 2px solid #3c3654;
  color: white;
  border-radius: 8px;
  transition: border-color 0.6s;
}

.dark-mode .input-error {
  border: 2px solid red;
  box-shadow: 0 0 5px rgba(255, 0, 0, 0.4);
}

.dark-mode .password-group {
  position: relative;
}

.dark-mode .password-group input {
  width: 100%;
}

.dark-mode .password-group .eye {
  position: absolute;
  right: 12px;
  top: 12px;
  cursor: pointer;
}

.dark-mide .min-len {
  font-size: 14px;
  color: #FF0000;
  margin-left: 5px;
  margin-top: -10px;
}

.dark-mode .container-text p {
  color: #EBE8F4;
  text-decoration: none;
}

.dark-mode .error {
  font-size: 14px;
  color: #FF0000;
  margin-left: 5px;
  margin-top: -10px;
}

.dark-mode .registerForm input:focus {
  border-color: #fff;
  outline: none;
}

.dark-mode .btn {
  width: 100%;
  padding: 12px;
  border: none;
  background-color: #9c6bff;
  color: white;
  font-size: 16px;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 15px;
  position: relative;
  overflow: hidden;
  text-align: center;
}

.dark-mode .btn.loading .btn-text {
  opacity: 0.4;
}

.dark-mode .btn-loader {
  position: absolute;
  top: 25%;
  left: 45%;
  width: 20px;
  height: 20px;
  border: 3px solid white;
  border-top: 3px solid transparent;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  display: none;
}

.dark-mode .divider {
  color:#EBE8F4;
  text-align: center;
  font-size: 14px;
  margin: 20px 0 10px;
  position: relative;
}

.dark-mode .divider::before,
.dark-mode .divider::after {
  content: "";
  height: 1px;
  width: 30%;
  background-color: #C3BDDC;
  position: absolute;
  top: 50%;
  
}

.dark-mode .divider::before {
  left: 0;
}

.dark-mode .divider::after {
  right: 0;
}

.dark-mode .socials {
  display: flex;
  gap: 10px;
  justify-content: space-between;
}

.dark-mode .socials button {
  
  flex: 1;
  padding: 10px;
  font-size: 14px;
  background-color: #3c3654;
  border: none;
  color: white;
  border-radius: 8px;
  cursor: pointer;
}

.dark-mode .google {
  
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.dark-mode .apple {
  font-weight: bold;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

  </style>
</head>
<body>
  @yield('content')

 <script src="https://www.genxd.xyz/js/app.js"></script>
<script src="https://www.genxd.xyz/js/register.js"></script>
  <script>feather.replace();</script>
	@stack('scripts')
	<!-- Fade transition overlay -->
<div id="theme-fader"></div>    
</body>
</html>
