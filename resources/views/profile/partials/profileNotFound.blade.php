<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Not Found</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #333;
    }

    .container {
      text-align: center;
      background: #fff;
      padding: 2rem 3rem;
      border-radius: 0.75rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      max-width: 400px;
      width: 100%;
    }

    .icon {
      font-size: 4rem;
      color: #dc3545;
      margin-bottom: 1rem;
    }

    h1 {
      font-size: 1.75rem;
      margin-bottom: 0.5rem;
    }

    p {
      font-size: 1rem;
      color: #666;
      margin-bottom: 1.5rem;
    }

    a {
      display: inline-block;
      text-decoration: none;
      background: #0d6efd;
      color: #fff;
      padding: 0.6rem 1.2rem;
      border-radius: 0.5rem;
      transition: background 0.2s;
    }

    a:hover {
      background: #0b5ed7;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="icon">⚠️</div>
    <h1>User Not Found</h1>
    <p>Sorry, we couldn’t find the user you’re looking for.</p>
    <a href="{{ url()->previous() }}">Go Back Home</a>
  </div>
</body>
</html>
