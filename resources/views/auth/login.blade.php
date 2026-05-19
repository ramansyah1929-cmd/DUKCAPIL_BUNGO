
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #0dcaf0);
      height: 100vh;
    }

    .login-card {
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      padding: 30px;
      background: #fff;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #0d6efd;
    }

    .btn-login {
      border-radius: 50px;
      font-weight: 600;
    }

    .logo {
      width: 80px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="col-md-4">
    <div class="login-card text-center">

      <!-- Logo -->
      <img src="{{ asset('asset/icons/favicon-256x256.png') }}" class="logo" alt="Logo">

      <h4 class="mb-3">Login Admin</h4>
      <p class="text-muted mb-4">Silakan masuk ke sistem</p>
      @if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif
    <form method="POST" action="/login">
    @csrf

    <!-- Email -->
    <div class="mb-3 text-start">
        <label class="form-label">Email</label>
        <input 
            type="email" 
            name="email"
            class="form-control" 
            placeholder="Masukkan email" 
            required>
    </div>

    <!-- Password -->
    <div class="mb-3 text-start">
        <label class="form-label">Password</label>
        <input 
            type="password" 
            name="password"
            class="form-control" 
            placeholder="Masukkan password" 
            required>
    </div>

    
    <button type="submit" class="btn btn-primary w-100 btn-login">
        Login
    </button>
</form>

    </div>
  </div>
</div>

</body>
</html>