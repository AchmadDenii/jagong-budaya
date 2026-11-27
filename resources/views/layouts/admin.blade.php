<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - Jagong Budaya</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased bg-[#F6F1E7]">

    <div class="min-h-screen lg:flex">

        <div
            id="sidebar-overlay"
            class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden"
            data-sidebar-close
        ></div>

        <aside
            id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-[#263D35] text-white transition-transform duration-300 lg:static lg:translate-x-0"
        >
            <div class="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#C58B3C] font-display text-xl font-bold text-[#263D35]">
                        J
                    </div>

                    <div>
                        <p class="font-display text-xl font-semibold leading-tight">
                            Jagong Budaya
                        </p>
                        <p class="mt-1 text-xs tracking-wider text-white/60">
                            ADMINISTRATOR
                        </p>
                    </div>
                </a>

                <button
                    type="button"
                    class="rounded-lg p-2 text-white/70 transition hover:bg-white/10 lg:hidden"
                    data-sidebar-close
                    aria-label="Tutup navigasi"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-7">
                <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-widest text-white/40">
                    Menu Utama
                </p>

                <a
                    href="{{ route('admin.dashboard') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition',
                        'bg-[#45634F] text-white' => request()->routeIs('admin.dashboard'),
                        'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.dashboard'),
                    ])
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard
                </a>

                <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-widest text-white/40">
                    Pengelolaan Konten
                </p>

                <div class="space-y-1 text-sm">
                    <a
                        href="{{ route('admin.articles.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-4 py-3 transition',
                            'bg-[#45634F] text-white font-medium' => request()->routeIs('admin.articles.*'),
                            'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.articles.*'),
                        ])
                        @if (request()->routeIs('admin.articles.*')) aria-current="page" @endif
                    >
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 5h16M4 12h16M4 19h16"/>
                        </svg>
                        Artikel
                    </a>

                    <a
                        href="{{ route('admin.categories.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-4 py-3 transition',
                            'bg-[#45634F] text-white font-medium' => request()->routeIs('admin.categories.*'),
                            'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.categories.*'),
                        ])
                        @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif
                    >
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="4" y="5" width="16" height="14" rx="2"/>
                            <path d="M8 9h8M8 13h5"/>
                        </svg>
                        Kategori
                    </a>

                    <a
                        href="{{ route('admin.archives.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-4 py-3 transition',
                            'bg-[#45634F] text-white font-medium' => request()->routeIs('admin.archives.*'),
                            'text-white/70 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.archives.*'),
                        ])
                        @if (request()->routeIs('admin.archives.*')) aria-current="page" @endif
                    >
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <circle cx="8.5" cy="9" r="1.5"/>
                            <path d="m21 15-5-5L5 20"/>
                        </svg>
                        Arsip Sejarah
                    </a>

                    
                    <a
                        href="{{ route('admin.media.index') }}"
                        class="flex items-center justify-between rounded-lg px-4 py-3 transition
                            {{ request()->routeIs('admin.media.*')
                                ? 'bg-white/15 text-white'
                                : 'text-white/70 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span class="flex items-center gap-3">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <path d="m3 15 5-5 4 4 4-6 5 7"/>
                            </svg>
                            Media
                        </span>
                    </a>
                </div>
            </nav>

            <div class="shrink-0 border-t border-white/10 p-5">
                <p class="text-xs leading-relaxed text-white/50">
                    Portal Dokumentasi Sejarah
                </p>
                <p class="mt-1 text-sm font-medium text-white/80">
                    Kecamatan Taman, Sidoarjo
                </p>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">

            <header class="sticky top-0 z-30 flex min-h-16 items-center justify-between gap-2 border-b border-[#E8E1D3] bg-white px-4 py-3 sm:min-h-20 sm:px-6 lg:px-10">

                <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">
                    <button
                        type="button"
                        class="shrink-0 rounded-lg border border-[#E8E1D3] p-2 text-[#263D35] transition hover:bg-[#F6F1E7] lg:hidden"
                        data-sidebar-open
                        aria-label="Buka navigasi"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-[11px] text-[#59645D] sm:text-xs">
                            Administrator
                        </p>
                        <h1 class="truncate font-display text-base font-semibold leading-tight text-[#263D35] sm:text-xl">
                            @yield('page-heading', 'Dashboard')
                        </h1>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-[#202521]">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-[#59645D]">Administrator</p>
                    </div>

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#45634F] text-sm font-semibold text-white sm:h-10 sm:w-10">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-lg border border-[#E8E1D3] px-2.5 py-2 text-xs font-medium text-[#A64B35] transition hover:bg-[#A64B35] hover:text-white sm:px-3 sm:text-sm"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1440px] flex-1 p-4 sm:p-6 lg:p-10">
                @if (session('status'))
                    <div class="mb-6 rounded-lg border border-[#45634F]/20 bg-[#45634F]/10 px-4 py-3 text-sm text-[#263D35]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[#E8E1D3] bg-white px-4 py-5 text-center text-xs text-[#59645D] sm:px-6">
                Jagong Budaya &copy; {{ date('Y') }}. Portal Dokumentasi Sejarah.
            </footer>

        </div>
    </div>

</body>
</html>
