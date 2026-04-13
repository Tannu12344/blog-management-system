<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f97316, #ea580c);
            transition: 0.4s;
        }

        body.dark {
            background: #111827;
        }

        /* Toggle Button */
        .toggle {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            background: rgba(255,255,255,0.2);
            color: white;
            backdrop-filter: blur(6px);
        }

        /* Card */
        .card {
            width: 100%;
            max-width: 400px;
            background: rgba(255,255,255,0.95);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease;
        }

        body.dark .card {
            background: #1f2933;
            color: white;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        body.dark input {
            background: #374151;
            color: white;
            border: none;
        }

        .options {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-top: 10px;
        }

        .options a {
            color: #f97316;
            text-decoration: none;
        }

        /* Button */
        button.login-btn {
            width: 100%;
            margin-top: 15px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(135deg, #f97316, #dc2626);
            transition: 0.3s;
        }

        button.login-btn:hover {
            transform: scale(1.05);
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px);}
            to { opacity: 1; transform: translateY(0);}
        }

    </style>
</head>

<body id="body">

    <!-- Toggle -->
    <button class="toggle" onclick="toggleMode()">🌙 Dark</button>

    <!-- Card -->
    <div class="card">

        <h2>Welcome Back 👋</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="options">
                <label>
                    <input type="checkbox" name="remember"> Remember
                </label>

                <a href="{{ route('password.request') }}">Forgot?</a>
            </div>

            <button class="login-btn">🚀 Login</button>

        </form>

    </div>

    <script>
        function toggleMode() {
            document.body.classList.toggle("dark");
        }
    </script>

</body>
</html>