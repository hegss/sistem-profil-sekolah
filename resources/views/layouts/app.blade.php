<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <title>{{ $title ?? 'SDN Gedong 12 Pagi - Sekolah Unggul' }}</title>

    <title>@yield('title', 'SDN 12 Gedong Pagi - Sekolah Dasar Negeri Pasar Rebo Jakarta Timur')</title>
    <meta name="description" content="@yield('meta_description', 'Website resmi SDN 12 Gedong Pagi, Pasar Rebo, Jakarta Timur. Informasi profil sekolah, kurikulum, fasilitas, ekstrakurikuler, berita akademik, dan PPDB.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / WhatsApp Preview -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'SDN 12 Gedong Pagi - Pasar Rebo, Jakarta Timur')">
    <meta property="og:description" content="@yield('meta_description', 'Portal informasi resmi SDN 12 Gedong Pagi Jakarta Timur.')">
    <meta property="og:image" content="{{ asset('images/logo_sdn_gedong_12_pagi.png') }}">

    <!-- Skrip Darkmode -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "School",
            "name": "SDN 12 Gedong Pagi",
            "url": "{{ config('app.url') }}",
            "email": "sdn_gedong12pagi@yahoo.com",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Jl. Raya Condet, Gedong, Kec. Pasar Rebo",
                "addressLocality": "Jakarta Timur",
                "addressRegion": "DKI Jakarta",
                "addressCountry": "ID"
            }
        }
    </script>

    <!-- Tailwind CSS & Alpine.js -->
    @vite(['resources/css/navigation.css', 'resources/js/app.js'])

    <!-- AOS (Animate On Scroll) Library -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Fonts (Memuat bobot 400 hingga 900 agar font-black & font-extrabold terbaca di HP) -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
</head>

<body
    class="overflow-x-hidden bg-slate-50 dark:bg-slate-900 text-slate-800 font-sans antialiased selection:bg-blue-600 selection:text-white"
    x-data="{ mobileMenuOpen: false }">

    <!-- NAVBAR -->
    @include('layouts.navigation')

    <!-- KONTEN UTAMA -->
    <main class="pt-20 sm:pt-24">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
                easing: 'ease-in-out'
            });
        });
    </script>
</body>

</html>
