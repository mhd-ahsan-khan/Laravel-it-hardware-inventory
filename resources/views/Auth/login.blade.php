<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title>
<link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css"></head>
<body class="container">
  <main class="card">
    <h1>Sign in</h1>

    @if($errors->any())
      <article class="error">{{ $errors->first() }}</article>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <label>Email
        <input type="email" name="email" value="{{ old('email') }}" required>
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <label><input type="checkbox" name="remember"> Remember me</label>
      <button type="submit">Login</button>
    </form>
  </main>
</body>
</html>
