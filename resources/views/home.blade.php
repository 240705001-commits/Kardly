<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kardly — Bio-Link & Kartu Nama Digital</title>
    <meta name="description" content="Kardly membantu kamu membuat bio-link dan kartu nama digital yang elegan, cepat, dan siap dibagikan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .bg-dot-grid { background-image: radial-gradient(circle at 1px 1px, rgba(161,161,170,0.18) 1px, transparent 0); background-size: 24px 24px; }
    </style>
</head>
<body class="min-h-screen bg-[#09090b] text-zinc-100 antialiased overflow-x-hidden">
    <div class="fixed inset-0 -z-10 bg-[#09090b]">
        <div class="absolute inset-0 bg-dot-grid"></div>
        <div class="absolute -top-20 left-1/2 -translate-x-1/2 h-96 w-[44rem] rounded-full bg-indigo-500/15 blur-3xl"></div>
        <div class="absolute top-40 -left-16 h-72 w-72 rounded-full bg-violet-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>
    </div>

    <header class="border-b border-white/10 bg-[#09090b]/70 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-zinc-900 shadow-sm">
                    <i data-lucide="sparkles" class="h-5 w-5"></i>
                </div>
                <div>
                    <p class="text-base font-bold tracking-tight text-white">Kardly</p>
                    <p class="text-[11px] font-medium text-zinc-400">Bio-Link & Kartu Nama Digital</p>
                </div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 transition hover:bg-zinc-100">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 transition hover:bg-zinc-100">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-indigo-400/20 bg-indigo-500/10 px-3 py-1 text-xs font-semibold text-indigo-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Alternatif Linktree + vCard, lebih personal
                </div>
                <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Satu link.
                    <span class="bg-gradient-to-r from-indigo-300 via-violet-300 to-cyan-300 bg-clip-text text-transparent">Kesan pertama</span>
                    yang premium.
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-zinc-400 sm:text-lg">
                    Kardly membantu kamu membuat halaman bio-link dan kartu nama digital yang elegan. Bagikan profil, simpan kontak ke HP, dan tampilkan QR Code — semua dalam satu halaman.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white px-6 py-3.5 text-sm font-semibold text-zinc-900 shadow-lg shadow-white/5 transition hover:-translate-y-0.5 hover:bg-zinc-100">
                            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-white px-6 py-3.5 text-sm font-semibold text-zinc-900 shadow-lg shadow-white/5 transition hover:-translate-y-0.5 hover:bg-zinc-100">
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            Mulai Gratis
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-white/10">
                            Sudah punya akun? Masuk
                        </a>
                    @endauth
                </div>
                <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-zinc-400">
                    <span class="inline-flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-emerald-400"></i>URL profil unik</span>
                    <span class="inline-flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-emerald-400"></i>vCard & QR Code</span>
                    <span class="inline-flex items-center gap-2"><i data-lucide="check-circle-2" class="h-4 w-4 text-emerald-400"></i>3 tema premium</span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-[420px]">
                <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-r from-indigo-500/20 via-fuchsia-500/10 to-cyan-500/20 blur-2xl"></div>
                <div class="relative rounded-3xl border border-white/10 bg-zinc-900/70 p-6 sm:p-8 backdrop-blur-xl shadow-[0_20px_60px_rgba(0,0,0,0.45)]">
                    <div class="flex flex-col items-center text-center">
                        <div class="relative">
                            <img src="{{ $exampleProfile?->foto_display_url ?? 'https://ui-avatars.com/api/?name=Kardly&background=6366f1&color=fff&size=256&bold=true' }}" alt="Contoh profil" class="h-24 w-24 rounded-full object-cover ring-4 ring-white/10 shadow-lg">
                            <span class="absolute bottom-1 right-1 h-4 w-4 rounded-full bg-emerald-400 border-2 border-zinc-900"></span>
                        </div>
                        <p class="mt-5 text-2xl font-bold tracking-tight text-white">{{ $exampleProfile->nama ?? 'Nama Kamu' }}</p>
                        <p class="mt-1 text-sm font-medium text-indigo-300">{{ $exampleProfile->profesi ?? 'Web Developer & Creator' }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-zinc-400">{{ $exampleProfile->bio ?? 'Satu halaman elegan untuk menampilkan profil, tautan, dan kartu nama digital kamu.' }}</p>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl bg-white px-4 py-3 text-center text-sm font-semibold text-zinc-900">Simpan Kontak</div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-center text-sm font-semibold text-white">QR Code</div>
                    </div>
                    <div class="mt-5 space-y-3">
                        @foreach (($exampleProfile?->links ?? collect())->take(3) as $link)
                            <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/5 border border-white/10 text-zinc-300">
                                        <i data-lucide="link-2" class="h-[18px] w-[18px]"></i>
                                    </span>
                                    <span class="text-sm font-semibold text-white">{{ $link->judul_tombol }}</span>
                                </div>
                                <i data-lucide="arrow-up-right" class="h-4 w-4 text-zinc-500"></i>
                            </div>
                        @endforeach
                        @if (! $exampleProfile)
                            @foreach (['Portfolio', 'Instagram', 'WhatsApp'] as $item)
                                <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.04] px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/5 border border-white/10 text-zinc-300">
                                            <i data-lucide="link-2" class="h-[18px] w-[18px]"></i>
                                        </span>
                                        <span class="text-sm font-semibold text-white">{{ $item }}</span>
                                    </div>
                                    <i data-lucide="arrow-up-right" class="h-4 w-4 text-zinc-500"></i>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    @if ($exampleProfile)
                        <a href="{{ route('profile.show', $exampleProfile->slug) }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-medium text-zinc-300 transition hover:bg-white/10 hover:text-white">
                            <i data-lucide="eye" class="h-4 w-4"></i>
                            Lihat contoh profil publik
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-white/10 py-6">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 text-sm text-zinc-500 sm:px-6">
            <p>© {{ date('Y') }} Kardly. Bio-link & kartu nama digital.</p>
            <p class="hidden sm:block">Dibuat dengan Laravel & Tailwind CSS.</p>
        </div>
    </footer>

    <script>document.addEventListener('DOMContentLoaded', () => { if (window.lucide) lucide.createIcons(); });</script>
</body>
</html>
