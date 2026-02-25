<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 20px;
            background: url('{{ asset('bg1.jpg') }}') no-repeat center center / cover;
        }

        body::before {
            content: '';
            width: 100%;
            height: 100%;
            background: #0000006e;
            position: absolute;
            top: 0;
            left: 0;
        }

        .wrapper {
            position: relative;
            max-width: 430px;
            width: 100%;
            background: #fff;
            padding: 21px 21px;
            border-radius: 6px;
            z-index: 2;
            box-shadow: 0px 0px 15px #00000050;
        }

        .input-box {
            height: 52px;
            margin: 18px 0;
        }

        .input-box input {
            height: 100%;
            width: 100%;
            outline: none;
            padding: 0 15px;
            font-size: 17px;
            border: 1.5px solid #C7BEBE;
            border-bottom-width: 2.5px;
            border-radius: 6px;
        }

        .input-box.button input {
            color: #fff;
            background: #000;
            cursor: pointer;
            border: none;
        }

        .alert-danger {
            background: #f8d7da;
            padding: 10px;
            border-radius: 5px;
            color: #721c24;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <div style="text-align:center; margin-bottom:15px;">
            <img src="{{ asset('sg_logo.png') }}" style="width:120px; background:#000; border-radius:100px; padding:4px;">
        </div>

        <form method="POST" action="{{ route('login.submit') }}">

            @csrf

            @if(session('error'))
            <div class="alert-danger">{{ session('error') }}</div>
            @endif

            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required autofocus>
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div style="margin-bottom:10px;">
                <a href="#" style="color:#000;">Forgot Password?</a>
            </div>

            <div class="input-box button">
                <input type="submit" value="Login">
            </div>
        </form>
    </div>

</body>
</html>
