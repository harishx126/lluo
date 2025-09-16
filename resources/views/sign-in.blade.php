@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
<div class="login-overlay">
  <div class="login-card">
    <h2 class="text-center mb-4">🔐 Sign In</h2>
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <div class="d-grid gap-2">
        <button class="btn btn-primary">Sign In</button>
      </div>
    </form>
    <div class="mt-3 text-center">
      <a href="{{ route('register') }}" class="text-light">Create an account</a>
    </div>
  </div>
</div>
@endsection
