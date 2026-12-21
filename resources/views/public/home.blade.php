
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ setting('school_name', 'Tumaini Junior School') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            color: #172554;
            background: #fff;
        }

        .navbar {
            min-height: 76px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }

        .navbar-brand {
            color: #1e3a8a;
            font-size: 1.2rem;
            font-weight: 800;
        }

        .login-btn {
            background: #1d4ed8;
            color: #fff;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s ease;
        }

        .login-btn:hover {
            background: #1e40af;
            color: #fff;
        }

        .hero {
            min-height: calc(100vh - 76px);
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(15, 23, 42, .88), rgba(15, 23, 42, .45)),
                url('https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=2000&q=85')
                center/cover no-repeat;
        }

        .hero-content {
            max-width: 680px;
            padding: 80px 0;
            color: #fff;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 800;
            line-height: 1.12;
            margin-bottom: 22px;
        }

        .hero p {
            max-width: 560px;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #e2e8f0;
            margin-bottom: 32px;
        }

        @media (max-width: 576px) {
            .hero-content {
                padding: 60px 15px;
            }

            .hero h1 {
                font-size: 2.7rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="navbar-brand text-decoration-none">
                {{ setting('school_name', 'Tumaini Junior School') }}
            </a>

            <a href="{{ route('login') }}" class="login-btn">
                Staff Login
            </a>
        </div>
    </nav>

    <main class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>
                    Building Bright Futures Through Quality Education.
                </h1>

                <p>
                    {{ setting('school_tagline', 'A place where every learner is encouraged to grow, learn and achieve.') }}
                </p>

                <a href="{{ route('login') }}" class="login-btn">
                    Login to Portal
                </a>
            </div>
        </div>
    </main>

</body>
</html>

