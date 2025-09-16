<!-- resources/views/layouts/guest.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Auth')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <script>
    if (localStorage.getItem("theme") === "dark") {
      document.documentElement.classList.add("dark-mode");
    }
  </script>
  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      background: url('/img/bg.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Inter', sans-serif;
    }

    .auth-card {
      backdrop-filter: blur(15px);
      background-color: rgba(255, 255, 255, 0.05);
      padding: 2rem;
      border-radius: 1rem;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 0 30px rgba(0,0,0,0.2);
    }

    .dark-mode .auth-card {
      background-color: rgba(44, 39, 64, 0.8);
    }

    .auth-card h2 {
      margin-bottom: 1.5rem;
      color: #f8f9fa;
    }

    .auth-card .form-label {
      color: #dee2e6;
    }

    .auth-card .btn-primary {
      width: 100%;
    }

    .dark-mode input {
      background-color: #2c2c3c;
      color: #f8f9fa;
      border-color: #444;
    }

    .auth-card a {
      color: #adb5bd;
    }

    .auth-card a:hover {
      color: #fff;
    }
  </style>
</head>
<body>
  @yield('content')

  <script src="{{ asset('js/app.js') }}"></script>
  <script>feather.replace();</script>
  @stack('scripts')
</body>
</html>
