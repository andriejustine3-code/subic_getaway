<!DoCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Subic Getaway</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-login-body">
    <main class="login-shell">
        <section class="login-visual">
            <div class="login-visual-overlay"></div>
            <div class="login-visual-content">
                <a class="brand brand-light" href="{{ route('home') }}">
                    <span class="brand-mark"><img src="{{ asset('images/logo-mark.png') }}" alt="Subic Getaway logo"></span>
                    <span class="brand-text">
                        <strong>Subic Getaway</strong>
                        <small>Admin Panel</small>
                    </span>
                </a>
                <div>
                    <span class="eyebrow eyebrow-light">Admin access</span>
                    <h1>Manage the Subic Getaway showcase.</h1>
                    <p>Sign in to manage hotels, features, amenities, rooms, bookings, and visitor messages.</p>
                </div>
                <p class="login-visual-note">Demo project &middot; Laravel &amp; PostgreSQL</p>
            </div>
        </section>

        <section class="login-panel">
            <div class="login-card">
                <span class="eyebrow">Welcome back</span>
                <h2>Admin sign in</h2>
                <p class="login-sub">Use the demo credentials below to access the dashboard.</p>

                @if (session('status'))
                    <div class="alert alert-info admin-alert">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="admin-form-alert" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="form">
                    @csrf

                    <label class="field">
                        <span>Email address</span>
                        <input type="email" name="email" value="{{ old('email', 'admin@subicgetaway.com') }}" required autofocus>
                    </label>

                    <label class="field">
                        <span>Password</span>
                        <input type="password" name="passwordo required>
                    </label>

                    <label class="check-row">
                        <input type="checkbox" name="remember" value="1">
                        <span>Remember me on this device</span>
                    </label>

                    <button class="btn btn-primary btn-block" type="submit">Sign in</button>
                </form>

                <a class="back-link" href="{{ route('home') }}">&larr; Back to website</a>
            </div>
        </section>
    </main>
</body>
</html>








