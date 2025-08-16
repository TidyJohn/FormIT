<header class="header">
    <div class="logo">Formit</div>
    <nav>
        <ul class="nav">
            <li><a href="{{ route('homepage') }}">HOME</a></li>
            <li><a href="{{ route('features') }}">FEATURES</a></li>
            <li><a href="{{ route('about') }}">ABOUT US</a></li>
            <li><a href="{{ route('pricing') }}">PRICING</a></li>
            <li><a href="{{ route('contact') }}">CONTACT</a></li>
        </ul>
    </nav>
    <div class="auth-buttons">
        <a href="{{ route('login') }}" class="login-btn">Log In</a>
        <a href="{{ route('register') }}" class="signup-btn">Sign Up</a>
    </div>
</header>