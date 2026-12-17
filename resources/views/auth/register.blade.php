<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — Kardly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } }</script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>body{font-family:'Plus Jakarta Sans',ui-sans-serif,system-ui,sans-serif}.bg-dot-grid{background-image:radial-gradient(circle at 1px 1px,rgba(161,161,170,.18) 1px,transparent 0);background-size:24px 24px}</style>
</head>
<body class="min-h-screen bg-[#09090b] text-zinc-100 antialiased">
    <div class="fixed inset-0 -z-10 bg-[#09090b]">
        <div class="absolute inset-0 bg-dot-grid"></div>
        <div class="absolute -top-20 left-1/2 -translate-x-1/2 h-80 w-[36rem] rounded-full bg-indigo-500/15 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-fuchsia-500/10 blur-3xl"></div>
    </div>

    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mx-auto mb-8 flex w-fit items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-zinc-900 shadow-sm">
                    <i data-lucide="sparkles" class="h-5 w-5"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-white">Kardly</span>
            </a>

            <div class="rounded-3xl border border-white/10 bg-zinc-900/70 p-6 sm:p-8 shadow-[0_20px_60px_rgba(0,0,0,0.45)] backdrop-blur-xl">
                <div class="text-center">
                    <h1 class="text-2xl font-bold tracking-tight text-white">Buat akun baru</h1>
                    <p class="mt-2 text-sm text-zinc-400">Mulai bangun bio-link dan kartu nama digital kamu.</p>
                </div>

                @if ($errors->any())
                    <div class="mt-5 rounded-2xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-zinc-200">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap"
                               class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-zinc-500 outline-none transition focus:border-indigo-400/50 focus:ring-4 focus:ring-indigo-500/10">
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-200">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                               class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-zinc-500 outline-none transition focus:border-indigo-400/50 focus:ring-4 focus:ring-indigo-500/10">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-200">Password</label>
                        <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter"
                               class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-zinc-500 outline-none transition focus:border-indigo-400/50 focus:ring-4 focus:ring-indigo-500/10">
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-200">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ulangi password"
                               class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-zinc-500 outline-none transition focus:border-indigo-400/50 focus:ring-4 focus:ring-indigo-500/10">
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-semibold text-zinc-900 transition hover:bg-zinc-100">
                        <i data-lucide="user-plus" class="h-4 w-4"></i>
                        <span>Daftar</span>
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-zinc-400">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-white hover:text-indigo-300 transition">Masuk</a>
                </p>
            </div>
        </div>
    </main>
    <script>document.addEventListener('DOMContentLoaded', () => { if (window.lucide) lucide.createIcons(); });</script>
</body>
</html>
