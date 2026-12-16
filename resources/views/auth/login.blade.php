<!doctype html>
<html lang="km">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login · TaskFlow</title>
<link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{font-family:'Kantumruy Pro',system-ui,sans-serif;background:#0f2a33}</style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
<div class="card shadow" style="width:100%;max-width:380px"><div class="card-body p-4">
  <h4 class="mb-1">TaskFlow</h4>
  <p class="text-muted small">ចូលប្រើប្រាស់ប្រព័ន្ធគ្រប់គ្រងការងារ</p>
  <form method="POST" action="{{ route('login') }}">@csrf
    <label class="form-label small">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-1 @error('email') is-invalid @enderror" required autofocus>
    @error('email')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
    <label class="form-label small mt-2">Password</label>
    <input type="password" name="password" class="form-control mb-3" required>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="rm"><label class="form-check-label small" for="rm">Remember me</label></div>
    <button class="btn btn-primary w-100">Log in</button>
  </form>
  {{-- Demo hint from the seeder. Remove this line before going live. --}}
  <p class="small text-muted mt-3 mb-0">Demo: admin@example.com / manager@example.com / srey@example.com · password</p>
</div></div>
</body>
</html>
