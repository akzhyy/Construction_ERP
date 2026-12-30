<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'BuildPro ERP')</title>

    {{-- Load saved theme before CSS to prevent flashing --}}
    <script>
        (function () {
            let theme = 'dark';
            try {
                theme = localStorage.getItem('app-theme') || 'dark';
            } catch (error) {}
            if (!['dark', 'light'].includes(theme)) theme = 'dark';

            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    

    {{-- App CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Page-specific styles --}}
<<<<<<< Updated upstream
    @stack('styles')
=======
    @yield('styles')
    @stack('styles')

>>>>>>> Stashed changes
</head>

<body class="app-body">

    <div class="app-shell">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        <div class="app-main">

            {{-- Header --}}
            @include('layouts.header')

            {{-- Main Content --}}
            <main class="app-content">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="app-footer">
                <span>&copy; {{ date('Y') }} BuildPro ERP · Construction Company</span>
                <span class="text-muted">v1.0</span>
            </footer>

        </div>

    </div>

    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Theme Toggle Script --}}
    <script>
        (function () {
            const root = document.documentElement;

            function syncTheme(theme) {
                root.setAttribute('data-theme', theme);
                root.setAttribute('data-bs-theme', theme);

                const btn = document.getElementById('themeToggle');
                if (btn) {
                    btn.setAttribute('aria-checked', theme === 'light' ? 'true' : 'false');
                }
            }

            // Sync on load
            const saved = localStorage.getItem('app-theme') || 'dark';
            syncTheme(saved);

            // Delegate click so it works reliably
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('#themeToggle');
                if (!btn) return;

                const current = root.getAttribute('data-theme') || 'dark';
                const next = current === 'light' ? 'dark' : 'light';

                localStorage.setItem('app-theme', next);
                syncTheme(next);
            });
        })();
    </script>

    {{-- Page-specific JavaScript --}}
    @stack('scripts')

    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Smooth exit transition on internal link clicks
    document.querySelectorAll('a[href]').forEach(function (link) {
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank') return;
        if (href.startsWith(window.location.origin) || href.startsWith('/')) {
            link.addEventListener('click', function (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                e.preventDefault();
                document.body.classList.add('page-leaving');
                setTimeout(function () {
                    window.location.href = href;
                }, 180);
            });
        }
    });
});
</script>

</body>
</html>