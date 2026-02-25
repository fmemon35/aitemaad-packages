<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }

        .welcome-page {
            position: relative;
            height: 100vh;
            background-image: url('/bg1.jpg');
            background-size: cover;
            background-position: center;
        }

        @media (max-width: 1024px) {
            .welcome-page { background-image: url('/bg2.jpg'); }
        }

        @media (max-width: 600px) {
            .welcome-page { background-image: url('/bg3.jpg'); }
        }

        /* Overlay */
        .welcome-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1;
        }

        /* Center Content */
        .welcome-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            z-index: 5 !important;
        }

        .logo {
            width: 150px;
            margin-bottom: 20px;
            z-index: 5;
            position: relative;
        }

        h1 {
            font-size: 2.7rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-shadow: 0px 0px 10px black;
        }

        /* FIXED BUTTON */
        .welcome-buttons a {
            display: inline-block;
            background: #000;
            border: 2px solid white;
            color: white;
            padding: 12px 35px;
            font-size: 1.2rem;
            border-radius: 50px;
            font-weight: 600;
            z-index: 9999 !important;
            position: relative;
        }

        .welcome-buttons a:hover {
            background: white;
            color: black;
            transform: translateY(-4px);
            transition: 0.3s;
        }
    </style>

</head>

<body>

    <div class="welcome-page">
        <div class="welcome-overlay"></div>

        <div class="welcome-content">

            <img src="/sg_logo.png" class="logo" alt="Logo">

            <h1>Welcome To<br>Shoukat Glass 1 Works Software</h1>

            <div class="welcome-buttons">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                    @endauth
                @else
                    <!-- fallback if route missing -->
                    <a href="/login">Login</a>
                @endif
            </div>

        </div>
    </div>

</body>
</html>
