<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
	  <link href="{{ asset('css/login-light.css') }}" rel="stylesheet" id="themeStylesheet">
	  	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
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
   // stylesheet.href = "/css/login-dark.css";
   
  themeToggle.innerHTML = icon;
  feather.replace();
});

</script>
<style>
.dark-mode * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;

}

  .dark-mode .nav-icon{
  color: #e9ecef !important;
}
  .dark-mode .nav-icon:hover{
  color: #9c6bff !important;
}

.dark-mode .theme-toggle a:hover {
  opacity: 0.7;
}

.dark-mode body {
  background: #1e1b2e;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
    font-family: 'Poppins', sans-serif;
}

.dark-mode .login-container {
  background: #2c2740;
  padding: 32px;
  border-radius: 16px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 400px;
}

.dark-mode .login-form h2 {
  text-align: center;
  margin-bottom: 24px;
  color: #fff;
  font-size:1.2rem;
}

.dark-mode .login-form label {
  display: block;
font-weight: 100;
  margin-bottom: 6px;
  margin-top: 16px;
  color: #fff;
}

.dark-mode .login-form input {
  background-color: #3c3654;
  width: 100%;
  padding: 12px;
  border: 2px solid #3c3654;
  color: white;
  border-radius: 8px;
  transition: border-color 0.6s;
}

.dark-mode .login-form input:focus {
  border-color: #fff;
  outline: none;
}

.dark-mode .input-error {
  border: 2px solid red;
  box-shadow: 0 0 5px rgba(255, 0, 0, 0.4);
}

.dark-mode .error {
  font-size: 14px;
  color: #FF0000;
  margin-left: 5px;
  margin-top: -20px;
  margin-bottom: 5px;
}

.dark-mode .options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 16px 0;
  margin-top: -11px;
  font-size: 14px;
  flex-wrap: wrap;
}

.dark-mode .remember-container {
  display: flex;
  align-items: center;
  gap: 8px;
  margin: 10px 0;
}

.dark-mode .remember-container input[type="checkbox"] {
  width: 16px;
  height: 16px;
  margin-left: -65px;
  margin-top: 8px;
  accent-color: #9486FF;
}

.dark-mode .remember-container label {
  font-size: 14px;
  margin-left: -20px;
  margin-top: 17px;
  font-weight: 500;
  color: #fff;
}

.dark-mode .options label {
  display: flex;
  align-items: center;
  gap: 0px;
}

.dark-mode .options input[type="checkbox"] {
  transform: scale(1.0);
}

.dark-mode .options a {
  color: #b98aff;
  text-decoration: none;
}

.dark-mode .options a:hover {
  text-decoration: underline;
}

.dark-mode button[type="submit"] {
  width: 100%;
  background: #9c6bff;
  margin-top:-20px;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}

.dark-mode button[type="submit"]:hover {
  background: #634999;
}

.dark-mode .signup-link {
  text-align: center;
  color: #fff;
  margin-top: 16px;
  font-size: 14px;
}

.dark-mode .signup-link a {
  color: #b98aff;
  text-decoration: none;
}

.dark-mode .signup-link a:hover {
  text-decoration: underline;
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


        ._c-f1x3d5 > * + * {
            margin-left: 1rem; /* 16px */
        }


.dark-mode .socials {
  display: flex;
  gap: 10px;
              display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
}


</style>

</head>
<body>
    <!-- Theme toggle top-right -->





    @yield('content')
    
	<script src="{{ asset('js/app.js') }}"></script>
	<script src="{{ asset('js/login.js') }}"></script>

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
