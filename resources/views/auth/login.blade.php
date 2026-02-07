<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SIDA-KOMPU | Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background:#f5f6fa;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    }

    .login-card {
        width:360px;
        border-radius:14px;
        box-shadow:0 10px 30px rgba(0,0,0,.15);
        background:#fff;
        padding-top:70px;
        position:relative;
    }

    .login-header {
        position:absolute;
        top:30px;
        left:0;
        background:#f4b000;
        padding:14px 20px 14px 20px;
        width:75%;
        display:flex;
        align-items:center;
        gap:8px;
        border-radius:0 40px 40px 0;
        box-shadow:0 8px 20px rgba(0,0,0,0.2);
        z-index:10;
        overflow:hidden; 
    }

    .login-header::before {
        content:"";
        position:absolute;
        left:0;
        top:0;
        width:9px;              
        height:100%;
        background:#003f88;      
        border-radius:0 0 0 0; 
    }

    .login-header img {
        height:50px;
    }

    .login-header strong {
        color:#003f88;
        font-size:18px;
        line-height:1.2;
    }

    .login-header small {
        display:block;
        font-size:12px;
        color:#003366;
    }

    .login-body {
        padding:30px 25px 25px;
    }

    .login-btn {
        background:white;
        color:#f4b000;
        font-weight:700;
        border:none;
        padding:10px;
        border-radius:10px;
        box-shadow:0 8px 18px rgba(0,0,0,0.18);
        transition:.2s ease;
    }

    .login-btn:hover {
        background:#fff7db;
        box-shadow:0 12px 28px rgba(0,0,0,0.25);
        transform:translateY(-2px);
    }

  </style>
</head>
<body>

  <div class="login-card">

    <div class="login-header">
        <img src="{{ asset("/assets/img/avatars/logo-bbws.png") }}">
        <div>
            <strong>SIDA-KOMPU</strong>
            <small>Login</small>
        </div>
    </div>
<br>
<br>  
    <div class="login-body">
        @if($errors->any())
        <div class="alert alert-danger py-2 mb-3 border-0 shadow-sm" style="border-radius: 10px; font-size: 13px;">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <label class="small fw-bold mb-1">Email</label>
                <input type="text" 
                    class="form-control @error('email') is-invalid @enderror" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="Masukkan email anda"
                    required>
            </div>

            <div class="mb-3">
            <label class="small fw-bold mb-1">Password</label>
            <input type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    name="password" 
                    placeholder="Masukkan password"
                    required>
            </div>

            <button class="login-btn w-100 mt-3">Login</button>
        </form>
    </div>

</div>

</body>
  
</html>
