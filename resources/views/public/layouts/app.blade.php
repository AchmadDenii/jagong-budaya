<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#263D35">
    <meta name="description" content="@yield('meta_description', 'Jagong Budaya — dokumentasi sejarah dan budaya Kecamatan Taman, Kabupaten Sidoarjo.')">
    <title>@yield('title', 'Jagong Budaya') | Jagong Budaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">

    <header class="bg-[var(--heritage-forest)] text-[var(--archive-cream)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">
            <div class="min-h-24 flex items-center justify-between gap-8">
                <a href="{{ route('home') }}" class="shrink-0">
                    <span class="block font-display text-2xl tracking-wide">
                        Jagong Budaya
                    </span>
                    <span class="block text-[10px] tracking-[0.24em] uppercase text-[#D9C49B]">
                        Dokumentasi Sejarah Lokal
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-[#D9C49B] transition-colors">
                        Beranda
                    </a>
                    <a href="{{ route('articles.index') }}" class="hover:text-[#D9C49B] transition-colors">
                        Artikel
                    </a>
                    <a href="{{ route('archives.index') }}" class="hover:text-[#D9C49B] transition-colors">
                        Arsip
                    </a>
                    <a href="{{ route('home') }}#tentang" class="hover:text-[#D9C49B] transition-colors">
                        Tentang
                    </a>
                </nav>

                <button
                    id="public-menu-button"
                    type="button"
                    class="md:hidden p-2"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="public-mobile-menu"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <nav id="public-mobile-menu" class="hidden md:hidden pb-5 space-y-3 text-sm">
                <a href="{{ route('home') }}" class="block py-1">Beranda</a>
                <a href="{{ route('articles.index') }}" class="block py-1">Artikel</a>
                <a href="{{ route('archives.index') }}" class="block py-1">Arsip</a>
                <a href="{{ route('home') }}#tentang" class="block py-1">Tentang</a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer id="tentang" class="bg-[var(--heritage-forest)] text-[var(--archive-cream)]">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-12">
            <div class="max-w-xl">
                <h2 class="font-display text-2xl mb-3">Jagong Budaya</h2>
                <p class="text-sm leading-7 text-[#D9D8CC]">
                    Ruang dokumentasi sejarah dan budaya lokal Kecamatan Taman,
                    Kabupaten Sidoarjo.
                </p>
            </div>

            <div class="border-t border-white/15 mt-10 pt-5 text-xs text-[#D9D8CC]">
                &copy; {{ date('Y') }} Jagong Budaya.
            </div>
        </div>
    </footer>

    <script>
        const menuButton = document.getElementById('public-menu-button');
        const mobileMenu = document.getElementById('public-mobile-menu');

        menuButton?.addEventListener('click', () => {
            const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';

            menuButton.setAttribute('aria-expanded', String(!isExpanded));
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
