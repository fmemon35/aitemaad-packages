<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | AITEMAAD PACKAGES</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background:
                linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                url('bg1.jpg') no-repeat center center / cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 380px;
            padding: 45px 40px;
            background: rgba(255,255,255,0.12);
            border-radius: 18px;
            backdrop-filter: blur(14px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.55);
            color: #fff;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-logo img {
            width: 95px;
        }

        h2 {
            text-align: center;
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }

        p {
            text-align: center;
            font-size: 13px;
            opacity: 0.85;
            margin-bottom: 28px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: none;
            margin-top: 6px;
            margin-bottom: 14px;
        }

        .remember {
            font-size: 13px;
            opacity: 0.9;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border-radius: 30px;
            border: none;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            background: linear-gradient(135deg, #f1c40f, #f39c12);
            color: #000;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #ffdd33, #f1c40f);
        }

        .error {
            color: #ffb3b3;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            opacity: 0.6;
            margin-top: 22px;
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-logo">
        <img src="aitemaad_logo.png" alt="Shoukat Glass Works">
    </div>

    <h2>System Login</h2>
    <p>AITEMAAD PACKAGES</p>

    {{-- Errors --}}
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="error">{{ $error }}</div>
        @endforeach
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="remember">
            <input type="checkbox" name="remember"> Remember me
        </div>

        <br>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer">
        © {{ date('Y') }} SOFTIFY LABS BY FAIZAN MEMON
    </div>

</div>

</body>
</html>