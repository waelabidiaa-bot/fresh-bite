<nav class="custom-navbar">
    <div class="container d-flex align-items-center justify-content-between">

        {{-- Logo --}}
        <a href="/" class="brand">
            Fast<span>Food</span>
        </a>

        {{-- Navigation --}}
        <div class="nav-links d-none d-md-flex">
            <a href="/" class="active">Home</a>
            <a href="/menu">Menu</a>
            <a href="/about">About</a>
            <a href="/contact">Contact</a>
        </div>

        {{-- Search and Authentication --}}
        <div class="nav-actions">

            <form action="/search" method="GET" class="search-form">
                <input
                    type="search"
                    name="q"
                    placeholder="Search discussions..."
                    aria-label="Search discussions"
                >
                <button type="submit">Search</button>
            </form>

            <a href="/" class="login-btn">Login</a>
            <a href="/" class="register-btn">Join</a>

        </div>

    </div>
</nav>