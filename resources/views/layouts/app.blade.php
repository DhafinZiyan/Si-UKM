<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <title>@yield('title', 'SI-UKM | Sistem Informasi Unit Kegiatan Mahasiswa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet" />
    <script>
        (function () {
            const tema = localStorage.getItem('si_ukm_tema') || 'light';
            if (tema === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased font-sans">
    @yield('content')

    <script>
        window.syncTombolTema = function () {
            const isDark = document.documentElement.classList.contains('dark');
            document.querySelectorAll('.js-tombol-tema').forEach((btn) => {
                btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                btn.setAttribute('title', isDark ? 'Ganti ke Light Mode' : 'Ganti ke Dark Mode');
            });
        };
        window.toggleTema = function () {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('si_ukm_tema', isDark ? 'dark' : 'light');
            window.syncTombolTema();
        };
        document.addEventListener('DOMContentLoaded', window.syncTombolTema);
    </script>
</body>
</html>
