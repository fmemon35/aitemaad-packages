<!DOCTYPE html>
<html lang="en">
<head>
    <title>Welcome To |  Aitemaad Packages Pvt Ltd</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
        }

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

        /* Background glow */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(241,196,15,0.25), transparent 70%);
            top: -200px;
            right: -200px;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(52,152,219,0.25), transparent 70%);
            bottom: -200px;
            left: -200px;
        }

        .welcome-card {
            position: relative;
            width: 420px;
            padding: 50px 45px;
            text-align: center;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 18px;
            backdrop-filter: blur(14px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.45);
            z-index: 2;
            animation: fadeUp 0.8s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-card img {
            width: 110px;
            margin-bottom: 20px;
            filter: drop-shadow(0 6px 12px rgba(0,0,0,0.4));
        }

        .welcome-card h1 {
            font-size: 30px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
             color: #ffffff;
        }

        .welcome-card p {
            font-size: 14px;
            opacity: 0.85;
            margin: 12px 0 35px;
            line-height: 1.6;
             color: #ffffff;
        }

        .login-btn {
            display: inline-block;
            padding: 14px 38px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 35px;
            background: linear-gradient(135deg, #f1c40f, #f39c12);
            color: #ffffff;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(241,196,15,0.4);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 35px rgba(241,196,15,0.6);
            background: linear-gradient(135deg, #ffdd33, #f1c40f);
        }

        .footer-text {
            margin-top: 35px;
            font-size: 12px;
            opacity: 0.65;
             color: #ffffff;
        }
    </style>
</head>

<body>

<div class="welcome-card">
    <img src="aitemaad_logo.png" alt="Aitemaad Packages logo">

    <h1>AITEMAAD PACKAGES </h1>
    <p>
        Private  Limited
        
    </p>

    <a href="{{ url('/login') }}" class="login-btn">
        Login to System
    </a>

    <div class="footer-text">
        © {{ date('Y') }} SOFTIFY LABS BY FAIZAN MEMON
    </div>
</div>

</body>
</html>