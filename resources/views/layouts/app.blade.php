<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <title>{{ $title ?? 'SDN Gedong 12 Pagi - Sekolah Unggul' }}</title>

    <meta name="description" content="@yield('meta_description', 'Website resmi SDN Gedong 12 Pagi, Pasar Rebo, Jakarta Timur. Informasi profil sekolah, kurikulum, fasilitas, ekstrakurikuler, berita akademik, dan PPDB.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / WhatsApp Preview -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="SDN Gedong 12 Pagi">
    <meta property="og:title" content="@yield('title', $title ?? 'SDN Gedong 12 Pagi - Sekolah Unggul')">
    <meta property="og:description" content="@yield('meta_description', 'Portal informasi resmi SDN Gedong 12 Pagi, Pasar Rebo, Jakarta Timur.')">
    <meta property="og:image" content="{{ asset('images/logo_sdn_gedong_12_pagi.png') }}">

    @php
        $schoolSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'School',
            'name' => 'SDN Gedong 12 Pagi',
            'alternateName' => ['SD Negeri Gedong 12 Pagi', 'SDN 12 Gedong Pagi'],
            'url' => 'https://www.sdngedong12pagi.sch.id/',
            'email' => 'sdn_gedong12pagi@yahoo.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Raya Condet, Gedong, Kec. Pasar Rebo',
                'addressLocality' => 'Jakarta Timur',
                'addressRegion' => 'DKI Jakarta',
                'postalCode' => '13760',
                'addressCountry' => 'ID',
            ],
        ];

        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'SDN Gedong 12 Pagi',
            'alternateName' => ['SD Negeri Gedong 12 Pagi', 'SDN 12 Gedong Pagi'],
            'url' => 'https://www.sdngedong12pagi.sch.id/',
        ];
    @endphp

    @if (request()->is('/'))
        <script type="application/ld+json">
            {!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
    @endif

    <script type="application/ld+json">
        {!! json_encode($schoolSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    <!-- Skrip Darkmode -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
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
