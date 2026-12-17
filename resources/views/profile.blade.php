<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->nama }} — Kardly</title>
    <meta name="description" content="{{ $profile->bio ?: 'Kartu nama digital dan bio-link ' . $profile->nama . ' di Kardly.' }}">
    <meta property="og:title" content="{{ $profile->nama }} — Kardly">
    <meta property="og:description" content="{{ $profile->profesi ?: 'Digital Bio-Link & Kartu Nama' }}">
    <meta property="og:image" content="{{ $profile->foto_display_url }}">
    <meta name="theme-color" content="{{ $profile->tema === 'light' ? '#fafafa' : '#09090b' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .bg-dot-grid { background-image: radial-gradient(circle at 1px 1px, rgba(161, 161, 170, 0.18) 1px, transparent 0); background-size: 24px 24px; }
        .bg-dot-grid-light { background-image: radial-gradient(circle at 1px 1px, rgba(24, 24, 27, 0.06) 1px, transparent 0); background-size: 22px 22px; }
        @keyframes float-in { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        .animate-float-in { animation: float-in 0.6s cubic-bezier(.22,1,.36,1) both; }
        .delay-1 { animation-delay: .06s; } .delay-2 { animation-delay: .12s; } .delay-3 { animation-delay: .18s; } .delay-4 { animation-delay: .24s; }
        .qr-wrap img, .qr-wrap canvas { margin: 0 auto; border-radius: 12px; }
    </style>
</head>
@php
    $tema = $profile->tema ?? 'dark';
    $isLight = $tema === 'light';
    $isDark = $tema === 'dark';
    $isGradient = $tema === 'gradient';
    $profileUrl = $profile->public_url;
@endphp
<body class="min-h-screen antialiased overflow-x-hidden {{ $isLight ? 'bg-zinc-50 text-zinc-900' : ($isGradient ? 'text-white' : 'bg-[#09090b] text-zinc-100') }}">
    @if ($isLight)
        <div class="fixed inset-0 -z-10 bg-zinc-50">
            <div class="absolute inset-0 bg-dot-grid-light"></div>
            <div class="absolute -top-24 left-1/2 -translate-x-1/2 h-72 w-[36rem] rounded-full bg-gradient-to-r from-indigo-200/50 via-sky-100/60 to-violet-200/50 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-amber-100/60 blur-3xl"></div>
        </div>
    @elseif ($isDark)
        <div class="fixed inset-0 -z-10 bg-[#09090b]">
            <div class="absolute inset-0 bg-dot-grid"></div>
            <div class="absolute -top-20 left-1/2 -translate-x-1/2 h-80 w-[38rem] rounded-full bg-indigo-500/15 blur-3xl"></div>
            <div class="absolute top-40 -left-16 h-64 w-64 rounded-full bg-violet-500/10 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
        </div>
    @else
        <div class="fixed inset-0 -z-10 bg-[#1a1033]">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/90 via-fuchsia-600/70 to-cyan-500/80"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(255,255,255,0.25),_transparent_55%)]"></div>
            <div class="absolute -top-24 -left-16 h-80 w-80 rounded-full bg-rose-400/30 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-cyan-300/25 blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-[32rem] w-[32rem] rounded-full bg-violet-400/20 blur-3xl"></div>
        </div>
    @endif

    <main class="relative mx-auto flex min-h-screen w-full max-w-6xl items-start justify-center px-4 py-6 sm:px-6 sm:py-10">
        <div class="w-full max-w-[440px] mx-auto my-8 sm:my-12 p-6 sm:p-8 rounded-3xl animate-float-in
            {{ $isLight ? 'bg-white/90 backdrop-blur-xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-zinc-200/80' : '' }}
            {{ $isDark ? 'bg-zinc-900/70 backdrop-blur-xl border border-white/10 shadow-[0_8px_40px_rgba(0,0,0,0.45)]' : '' }}
            {{ $isGradient ? 'bg-white/15 backdrop-blur-2xl border border-white/25 shadow-[0_8px_40px_rgba(0,0,0,0.2)]' : '' }}">

            <div class="flex flex-col items-center text-center animate-float-in delay-1">
                <div class="relative">
                    <div class="absolute -inset-1 rounded-full {{ $isGradient ? 'bg-gradient-to-tr from-white/50 via-fuchsia-200/50 to-cyan-200/50' : ($isDark ? 'bg-gradient-to-tr from-indigo-500/60 via-violet-500/40 to-cyan-400/60' : 'bg-gradient-to-tr from-indigo-200 via-white to-violet-200') }} blur-[2px]"></div>
                    <img src="{{ $profile->foto_display_url }}" alt="Foto {{ $profile->nama }}" class="relative w-24 h-24 rounded-full object-cover {{ $isLight ? 'ring-4 ring-white shadow-md' : 'ring-4 ring-white/10 shadow-lg' }}">
                    <span class="absolute bottom-1 right-1 flex h-4 w-4">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex h-4 w-4 rounded-full bg-emerald-400 border-2 {{ $isLight ? 'border-white' : ($isDark ? 'border-zinc-900' : 'border-white/40') }}"></span>
                    </span>
                </div>
                <div class="mt-5 space-y-2">
                    <div class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-[11px] font-semibold tracking-wide uppercase {{ $isLight ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : ($isDark ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-400/20' : 'bg-white/15 text-white border border-white/20') }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Available
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight {{ $isGradient ? 'text-white' : '' }}">{{ $profile->nama }}</h1>
                    @if ($profile->profesi)
                        <p class="text-sm font-medium {{ $isLight ? 'text-indigo-600' : ($isDark ? 'text-indigo-300' : 'text-white/85') }}">{{ $profile->profesi }}</p>
                    @endif
                    @if ($profile->bio)
                        <p class="mt-2 text-sm leading-relaxed {{ $isLight ? 'text-zinc-600' : ($isDark ? 'text-zinc-400' : 'text-white/80') }}">{{ $profile->bio }}</p>
                    @endif
                </div>
            </div>

            <div class="mt-7 grid grid-cols-2 gap-3 animate-float-in delay-2">
                <a href="{{ route('profile.vcard', $profile->slug) }}" class="group inline-flex items-center justify-center gap-2 rounded-2xl px-4 py-3.5 text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.99] {{ $isLight ? 'bg-zinc-900 text-white shadow-lg shadow-zinc-900/10 hover:bg-zinc-800' : '' }} {{ $isDark ? 'bg-white text-zinc-900 shadow-lg shadow-white/5 hover:bg-zinc-100' : '' }} {{ $isGradient ? 'bg-white text-indigo-700 shadow-lg shadow-black/10 hover:bg-white/95' : '' }}">
                    <i data-lucide="user-plus" class="h-4 w-4"></i>
                    <span>Simpan Kontak</span>
                </a>
                <button type="button" id="openQrBtn" class="group inline-flex items-center justify-center gap-2 rounded-2xl px-4 py-3.5 text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.99] {{ $isLight ? 'bg-white text-zinc-800 border border-zinc-200 hover:border-zinc-300 hover:bg-zinc-50 shadow-sm' : '' }} {{ $isDark ? 'bg-zinc-800/80 text-zinc-100 border border-white/10 hover:border-white/20 hover:bg-zinc-800' : '' }} {{ $isGradient ? 'bg-white/15 text-white border border-white/25 hover:bg-white/20 hover:border-white/40' : '' }}">
                    <i data-lucide="qr-code" class="h-4 w-4"></i>
                    <span>QR Code</span>
                </button>
            </div>

            <div class="mt-7 space-y-3 animate-float-in delay-3">
                @forelse ($profile->links as $link)
                    <a href="{{ route('links.go', $link) }}" target="_blank" rel="noopener noreferrer" class="group flex w-full items-center justify-between gap-4 rounded-2xl px-5 py-3.5 transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.99] {{ $isLight ? 'bg-zinc-50/80 border border-zinc-200/90 hover:border-indigo-200 hover:bg-white hover:shadow-[0_8px_24px_rgba(99,102,241,0.08)]' : '' }} {{ $isDark ? 'bg-white/[0.04] border border-white/10 hover:border-indigo-400/40 hover:bg-white/[0.07] hover:shadow-[0_0_0_1px_rgba(99,102,241,0.25),0_12px_30px_rgba(0,0,0,0.35)]' : '' }} {{ $isGradient ? 'bg-white/10 border border-white/20 hover:border-white/40 hover:bg-white/18 hover:shadow-[0_10px_30px_rgba(0,0,0,0.15)]' : '' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl transition-colors duration-200 {{ $isLight ? 'bg-white text-zinc-600 border border-zinc-200 group-hover:text-indigo-600 group-hover:border-indigo-100 group-hover:bg-indigo-50' : '' }} {{ $isDark ? 'bg-white/5 text-zinc-300 border border-white/10 group-hover:text-indigo-300 group-hover:border-indigo-400/30 group-hover:bg-indigo-500/10' : '' }} {{ $isGradient ? 'bg-white/15 text-white border border-white/15 group-hover:bg-white/25' : '' }}">
                                <i data-lucide="link-2" class="h-[18px] w-[18px]"></i>
                            </span>
                            <span class="truncate text-sm font-semibold {{ $isLight ? 'text-zinc-800' : 'text-white' }}">{{ $link->judul_tombol }}</span>
                        </div>
                        <i data-lucide="arrow-up-right" class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 {{ $isLight ? 'text-zinc-400 group-hover:text-indigo-500' : ($isDark ? 'text-zinc-500 group-hover:text-indigo-300' : 'text-white/60 group-hover:text-white') }}"></i>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed px-5 py-8 text-center {{ $isLight ? 'border-zinc-300 bg-zinc-50/70 text-zinc-500' : ($isDark ? 'border-white/15 bg-white/[0.02] text-zinc-400' : 'border-white/25 bg-white/5 text-white/75') }}">
                        <p class="text-sm font-medium">Belum ada tautan.</p>
                        <p class="mt-1 text-xs">Tambahkan tautan pertama dari dashboard.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8 pt-5 border-t flex items-center justify-between gap-3 text-xs animate-float-in delay-4 {{ $isLight ? 'border-zinc-200/80 text-zinc-500' : ($isDark ? 'border-white/10 text-zinc-500' : 'border-white/20 text-white/70') }}">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-md {{ $isLight ? 'bg-zinc-900 text-white' : ($isDark ? 'bg-white text-zinc-900' : 'bg-white/20 text-white') }}">
                        <i data-lucide="sparkles" class="h-3 w-3"></i>
                    </span>
                    <span>Powered by <span class="font-semibold {{ $isLight ? 'text-zinc-700' : ($isDark ? 'text-zinc-300' : 'text-white') }}">Kardly</span></span>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" id="copyLinkBtn" class="inline-flex items-center gap-1.5 font-medium transition-colors duration-200 {{ $isLight ? 'hover:text-zinc-900' : 'hover:text-white' }}" data-url="{{ $profileUrl }}">
                        <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                        <span>Bagikan</span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 font-medium transition-colors duration-200 {{ $isLight ? 'hover:text-zinc-900' : 'hover:text-white' }}">
                        <i data-lucide="pencil-line" class="h-3.5 w-3.5"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <div id="qrModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="qrModalBackdrop" class="absolute inset-0 bg-zinc-950/50 backdrop-blur-sm"></div>
        <div class="relative w-full max-w-sm rounded-3xl border p-6 shadow-2xl animate-float-in {{ $isLight ? 'bg-white/95 border-zinc-200 text-zinc-900' : ($isDark ? 'bg-zinc-900/95 border-white/10 text-zinc-100' : 'bg-indigo-950/70 border-white/20 text-white backdrop-blur-2xl') }}">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold">QR Code Profil</p>
                    <p class="mt-1 text-xs {{ $isLight ? 'text-zinc-500' : ($isDark ? 'text-zinc-400' : 'text-white/70') }}">Pindai untuk membuka halaman Kardly ini.</p>
                </div>
                <button type="button" id="closeQrBtn" class="inline-flex h-9 w-9 items-center justify-center rounded-xl transition-colors {{ $isLight ? 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200' : 'bg-white/10 text-zinc-200 hover:bg-white/15' }}">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div class="mt-5 flex justify-center">
                <div class="rounded-2xl bg-white p-4 shadow-inner">
                    <div id="qrcode" class="qr-wrap"></div>
                </div>
            </div>
            <p class="mt-4 break-all text-center text-[11px] {{ $isLight ? 'text-zinc-500' : ($isDark ? 'text-zinc-400' : 'text-white/70') }}">{{ $profileUrl }}</p>
        </div>
    </div>

    <div id="toast" class="pointer-events-none fixed bottom-6 left-1/2 z-[60] -translate-x-1/2 translate-y-3 opacity-0 transition-all duration-300">
        <div class="inline-flex items-center gap-2 rounded-full border px-4 py-2.5 text-sm font-medium shadow-lg backdrop-blur-xl {{ $isLight ? 'bg-zinc-900 text-white border-zinc-800' : 'bg-white text-zinc-900 border-white' }}">
            <i data-lucide="check-circle-2" class="h-4 w-4 {{ $isLight ? 'text-emerald-400' : 'text-emerald-600' }}"></i>
            <span id="toastMessage">Link disalin!</span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) { lucide.createIcons(); }
            const profileUrl = @json($profileUrl);
            const qrModal = document.getElementById('qrModal');
            const openQrBtn = document.getElementById('openQrBtn');
            const closeQrBtn = document.getElementById('closeQrBtn');
            const qrBackdrop = document.getElementById('qrModalBackdrop');
            const qrContainer = document.getElementById('qrcode');
            let qrGenerated = false;
            function openQr() {
                qrModal.classList.remove('hidden'); qrModal.classList.add('flex');
                if (!qrGenerated && window.QRCode) {
                    new QRCode(qrContainer, { text: profileUrl, width: 180, height: 180, colorDark: '#18181b', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.H });
                    qrGenerated = true;
                }
            }
            function closeQr() { qrModal.classList.add('hidden'); qrModal.classList.remove('flex'); }
            openQrBtn.addEventListener('click', openQr);
            closeQrBtn.addEventListener('click', closeQr);
            qrBackdrop.addEventListener('click', closeQr);
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeQr(); });

            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            let toastTimer;
            function showToast(message) {
                toastMessage.textContent = message;
                toast.classList.remove('opacity-0', 'translate-y-3', 'pointer-events-none');
                toast.classList.add('opacity-100', 'translate-y-0');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => { toast.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none'); toast.classList.remove('opacity-100', 'translate-y-0'); }, 2200);
            }
            document.getElementById('copyLinkBtn').addEventListener('click', async function () {
                const url = this.dataset.url;
                try { await navigator.clipboard.writeText(url); showToast('Link disalin!'); }
                catch (err) { const input = document.createElement('input'); input.value = url; document.body.appendChild(input); input.select(); document.execCommand('copy'); document.body.removeChild(input); showToast('Link disalin!'); }
            });
        });
    </script>
</body>
</html>
