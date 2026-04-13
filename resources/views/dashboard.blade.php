<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: #111;
            transition: 0.4s;
        }

        body.dark {
            background: #111827;
            color: white;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: linear-gradient(135deg, #f97316, #dc2626);
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .logo {
            font-weight: bold;
            font-size: 18px;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .login-btn {
            background: white;
            color: #f97316;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-btn {
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
        }

        /* Toggle */
        .toggle {
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            background: rgba(255,255,255,0.2);
            color: white;
        }

        /* Container */
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 60px 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        /* Cards */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: rgba(255,255,255,0.95);
            padding: 25px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        body.dark .card {
            background: #1f2933;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 14px;
            color: #555;
        }

        body.dark .card p {
            color: #ccc;
        }

        /* Buttons */
        .actions {
            margin-top: 40px;
            text-align: center;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 10px;
            margin: 10px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            background: linear-gradient(135deg, #f97316, #dc2626);
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
        }

    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">🔥 BlogApp</div>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>

            @auth
            <a href="{{ route('posts.index') }}">Posts</a>
            @endauth

            <a href="{{ route('blog.index') }}">Blog</a>
        </div>

        <div class="nav-right">

            <button class="toggle" onclick="toggleMode()">🌙</button>

            @auth
                <span>{{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn">Logout</button>
                </form>
            @else
                <a href="/login" class="login-btn">Login</a>
            @endauth

        </div>

    </nav>

    <!-- CONTENT -->
    <div class="container">

        <h2>📊 Admin Dashboard</h2>

        <div class="grid">

            <div class="card">
                <h3>{{ $postCount }}</h3>
                <p>Total Posts</p>
            </div>

            <div class="card">
                <h3>{{ $categoryCount }}</h3>
                <p>Categories</p>
            </div>

            <div class="card">
                <h3>{{ $publishedCount }}</h3>
                <p>Published</p>
            </div>

            <div class="card">
                <h3>{{ $draftCount }}</h3>
                <p>Drafts</p>
            </div>

        </div>

        <div class="actions">
            <a href="{{ route('posts.index') }}" class="btn">Manage Posts</a>
            <a href="{{ route('posts.create') }}" class="btn">Create Post</a>
        </div>

    </div>

    <script>
        function toggleMode() {
            document.body.classList.toggle("dark");
        }
    </script>

</body>
</html>