<nav class="navbar">

    <!-- Logo -->
    <div class="logo">
        <a href="{{ route('blog.index') }}">🔥 BlogApp</a>
    </div>

    <!-- Links -->
    <div class="nav-links">
        <a href="{{ route('dashboard') }}">Dashboard</a>

        @auth
        <a href="{{ route('posts.index') }}">Posts</a>
        @endauth

        <a href="{{ route('blog.index') }}">Blog</a>
    </div>

    <!-- Right -->
    <div class="nav-right">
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

<style>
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

/* LOGO */
.logo a {
    font-weight: bold;
    font-size: 18px;
    color: white;
    text-decoration: none;
}

/* LINKS */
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

/* RIGHT SIDE */
.nav-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* LOGIN BUTTON */
.login-btn {
    background: white;
    color: #f97316;
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.login-btn:hover {
    transform: scale(1.05);
}

/* LOGOUT BUTTON */
.logout-btn {
    background: transparent;
    border: none;
    color: white;
    cursor: pointer;
}

.logout-btn:hover {
    text-decoration: underline;
}
</style>