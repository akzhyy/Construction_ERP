<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In · BuildPro ERP</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Theme -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-body">

    <div class="auth-shell">

        {{-- Left: Brand Showcase --}}
        <section class="auth-showcase">
            <div class="auth-showcase-content">

                <div class="auth-brand">
                    <div class="brand-icon">
                        <i class="bi bi-buildings"></i>
                    </div>
                    <div class="brand-text">
                        <h3>BuildPro</h3>
                        <p>Construction ERP</p>
                    </div>
                </div>

                <h1>Build smarter.<br>Manage everything.</h1>
                <p class="auth-lead">
                    One unified workspace for projects, clients, inventory, purchases,
                    and accounts — built for modern construction teams.
                </p>

                <ul class="auth-features">
                    <li><i class="bi bi-check-circle-fill"></i> Project &amp; milestone tracking</li>
                    <li><i class="bi bi-check-circle-fill"></i> Client &amp; supplier management</li>
                    <li><i class="bi bi-check-circle-fill"></i> Inventory &amp; stock transfers</li>
                    <li><i class="bi bi-check-circle-fill"></i> Expenses, billing &amp; reports</li>
                </ul>

                <div class="auth-showcase-footer">
                    <span>&copy; {{ date('Y') }} BuildPro ERP</span>
                    <span>Secure sign in</span>
                </div>

            </div>
        </section>

        {{-- Right: Login Form --}}
        <section class="auth-form-panel">

            <div class="auth-form-card">

                <div class="auth-form-head">
                    <h2>Welcome back</h2>
                    <p>Sign in to continue to your dashboard</p>
                </div>

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="auth-alert auth-alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <span>{{ $error }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="auth-alert auth-alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
                    @csrf

                    {{-- Email --}}
                    <div class="auth-field">
                        <label for="email">Email Address</label>
                        <div class="auth-input-wrap">
                            <i class="bi bi-envelope"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="you@company.com"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="auth-field">
                        <div class="auth-field-row">
                            <label for="password">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="auth-link">Forgot password?</a>
                            @endif
                        </div>
                        <div class="auth-input-wrap">
                            <i class="bi bi-lock"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >
                            <button type="button" class="auth-eye" id="togglePassword" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember + Submit --}}
                    <div class="auth-remember">
                        <label class="auth-checkbox">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Remember me on this device</span>
                        </label>
                    </div>

                    <button type="submit" class="auth-submit">
                        <span>Sign In</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <div class="auth-form-foot">
                    <span>Need access? Contact your administrator.</span>
                </div>

            </div>

        </section>

    </div>

    <script>
        // Password visibility toggle
        const toggle = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        toggle?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggle.querySelector('i').className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>

</body>
</html>