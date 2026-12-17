<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Kardly</title>
    <meta name="description" content="Kelola profil bio-link dan kartu nama digital Kardly Anda.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .bg-dot-grid { background-image: radial-gradient(circle at 1px 1px, rgba(24, 24, 27, 0.05) 1px, transparent 0); background-size: 22px 22px; }
        @keyframes float-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-float-in { animation: float-in .5s cubic-bezier(.22,1,.36,1) both; }
        .phone-scroll::-webkit-scrollbar { width: 4px; }
        .phone-scroll::-webkit-scrollbar-thumb { background: rgba(161,161,170,.35); border-radius: 999px; }
    </style>
</head>
@php
    $profileUrl = $profile ? $profile->public_url : url('/username-kamu');
    $themeValue = old('tema', $profile->tema ?? 'dark');
    $fotoPreview = old('foto_url', $profile->foto_url ?? '');
    $fotoDisplay = $profile ? $profile->foto_display_url : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=6366f1&color=fff&size=256&bold=true';
    if ($fotoPreview && (str_starts_with($fotoPreview, 'http://') || str_starts_with($fotoPreview, 'https://'))) {
        $fotoDisplay = $fotoPreview;
    } elseif ($fotoPreview && str_starts_with($fotoPreview, '/storage/')) {
        $fotoDisplay = asset($fotoPreview);
    }
@endphp
<body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased">
    <div class="fixed inset-0 -z-10 bg-zinc-50">
        <div class="absolute inset-0 bg-dot-grid"></div>
        <div class="absolute -top-24 left-1/2 -translate-x-1/2 h-80 w-[42rem] rounded-full bg-gradient-to-r from-indigo-200/40 via-sky-100/50 to-violet-200/40 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-amber-100/50 blur-3xl"></div>
    </div>

    <header class="sticky top-0 z-30 border-b border-zinc-200/80 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex h-10 w-10 items-center justify-center rounded-2xl bg-zinc-900 text-white shadow-sm">
                    <i data-lucide="sparkles" class="h-5 w-5"></i>
                </a>
                <div>
                    <p class="text-base font-bold tracking-tight text-zinc-900">Kardly</p>
                    <p class="text-[11px] font-medium text-zinc-500">Dashboard</p>
                </div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                @if ($profile)
                    <a href="{{ route('profile.show', $profile->slug) }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 rounded-xl border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-zinc-300 hover:bg-zinc-50">
                        <i data-lucide="external-link" class="h-4 w-4"></i>
                        <span>Lihat Profil</span>
                    </a>
                @endif
                <div class="hidden md:flex items-center gap-2 rounded-xl bg-zinc-100 px-3 py-2 text-xs font-medium text-zinc-600">
                    <i data-lucide="user" class="h-3.5 w-3.5"></i>
                    <span class="max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm font-semibold text-zinc-700 shadow-sm transition hover:bg-zinc-50">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
        <div class="mb-6 animate-float-in">
            <p class="text-sm font-semibold text-indigo-600">Dashboard</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-zinc-600">Atur identitas, pilih tema, dan kelola tautan. Perubahan akan tampil di halaman publik kamu.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 animate-float-in">
                <div class="flex items-start gap-3">
                    <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                    <div>
                        <p class="font-semibold">Periksa kembali input kamu.</p>
                        <ul class="mt-1 list-disc space-y-0.5 pl-5 text-rose-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                <section class="rounded-3xl border border-zinc-200/80 bg-white/90 p-5 sm:p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] backdrop-blur animate-float-in">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-indigo-700 border border-indigo-100">
                                <i data-lucide="user-round" class="h-3.5 w-3.5"></i>
                                Profil & Identitas
                            </div>
                            <h2 class="mt-3 text-lg font-bold tracking-tight text-zinc-900">Informasi utama</h2>
                            <p class="mt-1 text-sm text-zinc-500">Detail ini tampil di halaman bio-link publik dan kartu kontak (vCard).</p>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @csrf
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-start">
                            <div class="flex flex-col items-center gap-3">
                                <div class="relative">
                                    <img id="fotoPreviewImg" src="{{ $fotoDisplay }}" alt="Preview foto" class="h-24 w-24 rounded-full object-cover ring-4 ring-zinc-100 border border-zinc-200 shadow-sm">
                                    <div class="absolute -bottom-1 -right-1 flex h-8 w-8 items-center justify-center rounded-full bg-zinc-900 text-white border-2 border-white shadow">
                                        <i data-lucide="camera" class="h-3.5 w-3.5"></i>
                                    </div>
                                </div>
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold text-zinc-700 shadow-sm transition hover:bg-zinc-50">
                                    <i data-lucide="upload" class="h-3.5 w-3.5"></i>
                                    <span>Unggah Foto</span>
                                    <input type="file" name="foto_file" id="fotoFileInput" accept="image/*" class="hidden">
                                </label>
                            </div>
                            <div class="flex-1 space-y-4">
                                <div>
                                    <label for="foto_url" class="mb-1.5 block text-sm font-medium text-zinc-700">URL Foto (opsional)</label>
                                    <input type="url" name="foto_url" id="foto_url" value="{{ old('foto_url', $profile->foto_url ?? '') }}" placeholder="https://contoh.com/foto.jpg" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                                    <p class="mt-1.5 text-xs text-zinc-500">Isi URL gambar atau unggah file. Jika keduanya diisi, file unggahan dipakai.</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="nama" class="mb-1.5 block text-sm font-medium text-zinc-700">Nama <span class="text-rose-500">*</span></label>
                                <input type="text" name="nama" id="nama" required value="{{ old('nama', $profile->nama ?? auth()->user()->name) }}" placeholder="Nama lengkap kamu" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="slug" class="mb-1.5 block text-sm font-medium text-zinc-700">Slug URL <span class="text-rose-500">*</span></label>
                                <div class="flex rounded-xl border border-zinc-200 bg-white overflow-hidden focus-within:border-indigo-300 focus-within:ring-4 focus-within:ring-indigo-100 transition">
                                    <span class="inline-flex items-center border-r border-zinc-200 bg-zinc-50 px-3 text-xs font-medium text-zinc-500">/</span>
                                    <input type="text" name="slug" id="slug" required value="{{ old('slug', $profile->slug ?? '') }}" placeholder="nama-kamu" class="w-full px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none">
                                </div>
                                <p class="mt-1.5 text-xs text-zinc-500">URL publik: <span id="slugPreviewText" class="font-medium text-zinc-700">{{ url('/' . old('slug', $profile->slug ?? 'nama-kamu')) }}</span></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="profesi" class="mb-1.5 block text-sm font-medium text-zinc-700">Profesi / Tagline</label>
                                <input type="text" name="profesi" id="profesi" value="{{ old('profesi', $profile->profesi ?? '') }}" placeholder="Web Developer & 3D Artist" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-700">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $profile->email ?? auth()->user()->email) }}" placeholder="kamu@email.com" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="no_wa" class="mb-1.5 block text-sm font-medium text-zinc-700">Nomor WhatsApp</label>
                                <input type="text" name="no_wa" id="no_wa" value="{{ old('no_wa', $profile->no_wa ?? '') }}" placeholder="081234567890" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                                <p class="mt-1.5 text-xs text-zinc-500">Dipakai untuk tombol simpan kontak (vCard).</p>
                            </div>
                            <div>
                                <label for="bio" class="mb-1.5 block text-sm font-medium text-zinc-700">Bio Singkat</label>
                                <textarea name="bio" id="bio" rows="3" placeholder="Ceritakan sedikit tentang kamu..." class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100 resize-none">{{ old('bio', $profile->bio ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="pt-2">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-700">Tema Visual</label>
                                    <p class="mt-1 text-xs text-zinc-500">Pilih gaya tampilan halaman publik kamu.</p>
                                </div>
                                <span id="themeLabel" class="text-xs font-semibold text-zinc-500 capitalize">{{ $themeValue }}</span>
                            </div>
                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                @foreach ([
                                    ['value' => 'light', 'label' => 'Light', 'desc' => 'Minimalis, bersih, profesional.', 'preview' => '<div class="mt-3 rounded-xl border border-zinc-200 bg-white p-3 shadow-sm"><div class="mx-auto h-6 w-6 rounded-full bg-zinc-200"></div><div class="mx-auto mt-2 h-2 w-14 rounded-full bg-zinc-200"></div><div class="mt-3 space-y-1.5"><div class="h-5 rounded-lg bg-zinc-100 border border-zinc-200"></div><div class="h-5 rounded-lg bg-zinc-100 border border-zinc-200"></div></div></div>'],
                                    ['value' => 'dark', 'label' => 'Dark', 'desc' => 'Sleek, modern, kontras elegan.', 'preview' => '<div class="mt-3 rounded-xl border border-white/10 bg-[#18181b] p-3 shadow-sm"><div class="mx-auto h-6 w-6 rounded-full bg-zinc-700 ring-2 ring-indigo-500/40"></div><div class="mx-auto mt-2 h-2 w-14 rounded-full bg-zinc-600"></div><div class="mt-3 space-y-1.5"><div class="h-5 rounded-lg bg-white/5 border border-white/10"></div><div class="h-5 rounded-lg bg-white/5 border border-white/10"></div></div></div>'],
                                    ['value' => 'gradient', 'label' => 'Gradient', 'desc' => 'Aurora glass, berani dan premium.', 'preview' => '<div class="mt-3 rounded-xl border border-white/20 bg-gradient-to-br from-indigo-500 via-fuchsia-500 to-cyan-400 p-3 shadow-sm"><div class="mx-auto h-6 w-6 rounded-full bg-white/30 ring-2 ring-white/40"></div><div class="mx-auto mt-2 h-2 w-14 rounded-full bg-white/40"></div><div class="mt-3 space-y-1.5"><div class="h-5 rounded-lg bg-white/15 border border-white/20"></div><div class="h-5 rounded-lg bg-white/15 border border-white/20"></div></div></div>'],
                                ] as $themeOption)
                                    <label class="group relative cursor-pointer">
                                        <input type="radio" name="tema" value="{{ $themeOption['value'] }}" class="peer sr-only" {{ $themeValue === $themeOption['value'] ? 'checked' : '' }}>
                                        <div class="rounded-2xl border border-zinc-200 bg-zinc-50 p-3 transition-all duration-200 peer-checked:border-indigo-500 peer-checked:ring-4 peer-checked:ring-indigo-100 hover:border-zinc-300 hover:bg-white">
                                            <span class="text-sm font-semibold text-zinc-800">{{ $themeOption['label'] }}</span>
                                            {!! $themeOption['preview'] !!}
                                            <p class="mt-3 text-[11px] text-zinc-500">{{ $themeOption['desc'] }}</p>
                                        </div>
                                        <div class="pointer-events-none absolute right-3 top-3 hidden h-5 w-5 items-center justify-center rounded-full bg-indigo-600 text-white shadow-sm peer-checked:flex">
                                            <i data-lucide="check" class="h-3 w-3"></i>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-3 border-t border-zinc-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-zinc-500">Tip: gunakan slug singkat agar mudah diingat.</p>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-zinc-800 active:scale-[0.99]">
                                <i data-lucide="save" class="h-4 w-4"></i>
                                <span>Simpan Profil</span>
                            </button>
                        </div>
                    </form>
                </section>
                <section class="rounded-3xl border border-zinc-200/80 bg-white/90 p-5 sm:p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] backdrop-blur animate-float-in">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-violet-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-violet-700 border border-violet-100">
                                <i data-lucide="link" class="h-3.5 w-3.5"></i>
                                Manajemen Tautan
                            </div>
                            <h2 class="mt-3 text-lg font-bold tracking-tight text-zinc-900">Tombol tautan</h2>
                            <p class="mt-1 text-sm text-zinc-500">Tambah, edit, dan hapus link penting kamu (CRUD lengkap).</p>
                        </div>
                        <div class="hidden sm:inline-flex items-center rounded-xl bg-zinc-100 px-3 py-1.5 text-xs font-semibold text-zinc-600">
                            {{ $profile ? $profile->links->count() : 0 }} tautan
                        </div>
                    </div>

                    <form action="{{ route('dashboard.links.store') }}" method="POST" class="mt-6 rounded-2xl border border-zinc-200 bg-zinc-50/70 p-4">
                        @csrf
                        <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-zinc-500">Tambah tautan baru</p>
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                            <div class="md:col-span-4">
                                <label for="judul_tombol" class="mb-1.5 block text-xs font-medium text-zinc-600">Judul Tombol</label>
                                <input type="text" name="judul_tombol" id="judul_tombol" value="{{ old('judul_tombol') }}" placeholder="Contoh: Portfolio" class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                            </div>
                            <div class="md:col-span-6">
                                <label for="url" class="mb-1.5 block text-xs font-medium text-zinc-600">URL Tujuan</label>
                                <input type="url" name="url" id="url" value="{{ old('url') }}" placeholder="https://..." class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 placeholder:text-zinc-400 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                            </div>
                            <div class="md:col-span-2 flex items-end">
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-500 active:scale-[0.99]">
                                    <i data-lucide="plus" class="h-4 w-4"></i>
                                    <span>Tambah</span>
                                </button>
                            </div>
                        </div>
                        @unless ($profile)
                            <p class="mt-3 text-xs text-amber-700">Simpan profil dulu sebelum menambah tautan.</p>
                        @endunless
                    </form>

                    <div class="mt-5 space-y-3">
                        @forelse (($profile?->links ?? collect()) as $link)
                            <div class="rounded-2xl border border-zinc-200 bg-white px-4 py-3.5 transition-all duration-200 hover:border-zinc-300 hover:shadow-sm">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 border border-zinc-200">
                                            <i data-lucide="link-2" class="h-4 w-4"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <p class="truncate text-sm font-semibold text-zinc-900">{{ $link->judul_tombol }}</p>
                                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 border border-emerald-100">
                                                    <i data-lucide="mouse-pointer-click" class="h-3 w-3"></i>
                                                    {{ $link->klik }} klik
                                                </span>
                                            </div>
                                            <p class="mt-0.5 truncate text-xs text-zinc-500">{{ $link->url }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 self-end sm:self-auto">
                                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-500 transition hover:border-zinc-300 hover:bg-zinc-50 hover:text-zinc-800" title="Buka tautan">
                                            <i data-lucide="external-link" class="h-4 w-4"></i>
                                        </a>
                                        <button type="button" class="edit-link-toggle inline-flex h-9 w-9 items-center justify-center rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-600 transition hover:bg-indigo-100" title="Edit tautan" data-target="edit-link-{{ $link->id }}">
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </button>
                                        <form action="{{ route('dashboard.links.destroy', $link) }}" method="POST" onsubmit="return confirm('Hapus tautan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-rose-200 bg-rose-50 text-rose-600 transition hover:bg-rose-100 hover:border-rose-300" title="Hapus tautan">
                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div id="edit-link-{{ $link->id }}" class="hidden mt-4 border-t border-zinc-100 pt-4">
                                    <form action="{{ route('dashboard.links.update', $link) }}" method="POST" class="grid grid-cols-1 gap-3 md:grid-cols-12">
                                        @csrf
                                        @method('PUT')
                                        <div class="md:col-span-4">
                                            <label class="mb-1.5 block text-xs font-medium text-zinc-600">Judul Tombol</label>
                                            <input type="text" name="judul_tombol" value="{{ $link->judul_tombol }}" required class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                                        </div>
                                        <div class="md:col-span-6">
                                            <label class="mb-1.5 block text-xs font-medium text-zinc-600">URL Tujuan</label>
                                            <input type="url" name="url" value="{{ $link->url }}" required class="w-full rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm text-zinc-900 outline-none transition focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100">
                                        </div>
                                        <div class="md:col-span-2 flex items-end gap-2">
                                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                                                <i data-lucide="check" class="h-4 w-4"></i>
                                                <span>Simpan</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-zinc-300 bg-zinc-50/60 px-5 py-10 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white border border-zinc-200 text-zinc-400 shadow-sm">
                                    <i data-lucide="link-2-off" class="h-5 w-5"></i>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-zinc-700">Belum ada tautan</p>
                                <p class="mt-1 text-xs text-zinc-500">Tambahkan tombol pertama kamu menggunakan form di atas.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
            <div class="lg:col-span-4">
                <div class="space-y-6 lg:sticky lg:top-24">
                    <section class="rounded-3xl border border-zinc-200/80 bg-white/90 p-5 shadow-[0_8px_30px_rgb(0,0,0,0.04)] backdrop-blur animate-float-in">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-zinc-900">Halaman Publik</p>
                                <p class="mt-1 text-xs text-zinc-500">Bagikan link Kardly kamu.</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $profile ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-amber-50 text-amber-700 border border-amber-100' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $profile ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $profile ? 'Live' : 'Belum disimpan' }}
                            </span>
                        </div>
                        <div class="mt-4 rounded-2xl border border-zinc-200 bg-zinc-50 p-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-zinc-500">URL Publik</p>
                            <div class="mt-2 flex items-center gap-2">
                                <div class="min-w-0 flex-1 rounded-xl border border-zinc-200 bg-white px-3 py-2">
                                    <p id="publicUrlText" class="truncate text-xs font-medium text-zinc-700">{{ $profileUrl }}</p>
                                </div>
                                <button type="button" id="copyPublicUrlBtn" data-url="{{ $profileUrl }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-600 transition hover:bg-zinc-50 hover:text-zinc-900" title="Salin link">
                                    <i data-lucide="copy" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <a href="{{ $profile ? route('profile.show', $profile->slug) : '#' }}" target="_blank" id="openPublicBtn" class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-all duration-200 {{ $profile ? 'bg-zinc-900 text-white hover:bg-zinc-800 hover:-translate-y-0.5' : 'bg-zinc-100 text-zinc-400 cursor-not-allowed pointer-events-none' }}">
                                <i data-lucide="external-link" class="h-4 w-4"></i>
                                <span>Buka Profil</span>
                            </a>
                            <button type="button" id="copyPublicUrlBtn2" data-url="{{ $profileUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-700 transition-all duration-200 hover:-translate-y-0.5 hover:bg-zinc-50 hover:border-zinc-300">
                                <i data-lucide="share-2" class="h-4 w-4"></i>
                                <span>Bagikan</span>
                            </button>
                        </div>
                    </section>

                    <section class="rounded-3xl border border-zinc-200/80 bg-white/90 p-5 shadow-[0_8px_30px_rgb(0,0,0,0.04)] backdrop-blur animate-float-in">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-zinc-900">Live Preview</p>
                                <p class="mt-1 text-xs text-zinc-500">Pratinjau tampilan kartu publik.</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-semibold text-indigo-700 border border-indigo-100">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                Live
                            </span>
                        </div>
                        <div class="mt-5 flex justify-center">
                            <div class="relative w-full max-w-[290px] rounded-[2rem] border border-zinc-300/80 bg-zinc-900 p-2 shadow-[0_20px_50px_rgba(0,0,0,0.18)]">
                                <div class="absolute left-1/2 top-0 z-10 h-5 w-28 -translate-x-1/2 rounded-b-2xl bg-zinc-900"></div>
                                <div id="previewScreen" class="phone-scroll relative h-[520px] overflow-y-auto overflow-x-hidden rounded-[1.5rem] border border-white/10 bg-[#09090b]">
                                    <div class="absolute inset-0">
                                        <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 1px 1px, rgba(161,161,170,0.22) 1px, transparent 0); background-size: 18px 18px;"></div>
                                        <div id="previewGlow1" class="absolute -top-10 left-1/2 -translate-x-1/2 h-40 w-56 rounded-full bg-indigo-500/20 blur-3xl"></div>
                                        <div id="previewGlow2" class="absolute bottom-0 right-0 h-32 w-32 rounded-full bg-cyan-500/10 blur-3xl"></div>
                                    </div>
                                    <div class="relative p-4 pt-8">
                                        <div id="previewCard" class="rounded-2xl border border-white/10 bg-zinc-900/70 backdrop-blur-xl p-4 shadow-lg">
                                            <div class="flex flex-col items-center text-center">
                                                <div class="relative">
                                                    <img id="previewFoto" src="{{ $fotoDisplay }}" alt="Preview" class="h-16 w-16 rounded-full object-cover ring-4 ring-white/10">
                                                    <span class="absolute bottom-0.5 right-0.5 h-3 w-3 rounded-full bg-emerald-400 border-2 border-zinc-900"></span>
                                                </div>
                                                <p id="previewNama" class="mt-3 text-base font-bold tracking-tight text-white">{{ old('nama', $profile->nama ?? auth()->user()->name) }}</p>
                                                <p id="previewProfesi" class="mt-0.5 text-[11px] font-medium text-indigo-300">{{ old('profesi', $profile->profesi ?? 'Profesi / tagline') }}</p>
                                                <p id="previewBio" class="mt-2 text-[10px] leading-relaxed text-zinc-400">{{ old('bio', $profile->bio ?? 'Bio singkat akan tampil di sini.') }}</p>
                                            </div>
                                            <div class="mt-4 grid grid-cols-2 gap-2">
                                                <div id="previewBtnPrimary" class="rounded-xl bg-white px-2 py-2 text-center text-[9px] font-semibold text-zinc-900">Simpan Kontak</div>
                                                <div id="previewBtnSecondary" class="rounded-xl border border-white/10 bg-white/5 px-2 py-2 text-center text-[9px] font-semibold text-zinc-100">QR Code</div>
                                            </div>
                                            <div id="previewLinks" class="mt-4 space-y-2">
                                                @forelse (($profile?->links ?? collect())->take(4) as $link)
                                                    <div class="preview-link-item flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2">
                                                        <div class="flex items-center gap-2 min-w-0">
                                                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/5 border border-white/10">
                                                                <i data-lucide="link-2" class="h-3 w-3 text-zinc-300"></i>
                                                            </span>
                                                            <span class="truncate text-[10px] font-semibold text-zinc-100">{{ $link->judul_tombol }}</span>
                                                        </div>
                                                        <i data-lucide="arrow-up-right" class="h-3 w-3 text-zinc-500"></i>
                                                    </div>
                                                @empty
                                                    <div class="rounded-xl border border-dashed border-white/10 px-3 py-4 text-center text-[10px] text-zinc-500">Tautan kamu akan muncul di sini.</div>
                                                @endforelse
                                            </div>
                                        </div>
                                        <p class="mt-4 text-center text-[9px] text-zinc-500">kardly / <span id="previewSlug">{{ old('slug', $profile->slug ?? 'username') }}</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <div id="toast" class="pointer-events-none fixed bottom-6 left-1/2 z-[60] -translate-x-1/2 translate-y-3 opacity-0 transition-all duration-300">
        <div class="inline-flex items-center gap-2 rounded-full border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white shadow-lg">
            <i data-lucide="check-circle-2" class="h-4 w-4 text-emerald-400"></i>
            <span id="toastMessage">Berhasil.</span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) { lucide.createIcons(); }

            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            let toastTimer;
            function showToast(message) {
                toastMessage.textContent = message;
                toast.classList.remove('opacity-0', 'translate-y-3', 'pointer-events-none');
                toast.classList.add('opacity-100', 'translate-y-0');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none');
                    toast.classList.remove('opacity-100', 'translate-y-0');
                }, 2400);
            }

            @if (session('success'))
                showToast(@json(session('success')));
            @endif
            @if (session('error'))
                showToast(@json(session('error')));
            @endif

            document.querySelectorAll('.edit-link-toggle').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = document.getElementById(btn.dataset.target);
                    if (target) target.classList.toggle('hidden');
                });
            });

            const baseUrl = @json(url('/'));
            const namaInput = document.getElementById('nama');
            const slugInput = document.getElementById('slug');
            const profesiInput = document.getElementById('profesi');
            const bioInput = document.getElementById('bio');
            const fotoUrlInput = document.getElementById('foto_url');
            const fotoFileInput = document.getElementById('fotoFileInput');
            const previewNama = document.getElementById('previewNama');
            const previewProfesi = document.getElementById('previewProfesi');
            const previewBio = document.getElementById('previewBio');
            const previewSlug = document.getElementById('previewSlug');
            const previewFoto = document.getElementById('previewFoto');
            const fotoPreviewImg = document.getElementById('fotoPreviewImg');
            const slugPreviewText = document.getElementById('slugPreviewText');
            const publicUrlText = document.getElementById('publicUrlText');
            const openPublicBtn = document.getElementById('openPublicBtn');
            const copyBtns = [document.getElementById('copyPublicUrlBtn'), document.getElementById('copyPublicUrlBtn2')];
            const themeLabel = document.getElementById('themeLabel');

            function getPublicUrl() {
                const slug = (slugInput.value || 'username-kamu').trim() || 'username-kamu';
                return baseUrl + '/' + slug;
            }

            function syncPreview() {
                previewNama.textContent = namaInput.value.trim() || 'Nama Kamu';
                previewProfesi.textContent = profesiInput.value.trim() || 'Profesi / tagline';
                previewBio.textContent = bioInput.value.trim() || 'Bio singkat akan tampil di sini.';
                previewSlug.textContent = slugInput.value.trim() || 'username';
                slugPreviewText.textContent = getPublicUrl();
                publicUrlText.textContent = getPublicUrl();
                copyBtns.forEach(btn => { if (btn) btn.dataset.url = getPublicUrl(); });
                if (openPublicBtn && {{ $profile ? 'true' : 'false' }}) { openPublicBtn.href = getPublicUrl(); }
            }

            [namaInput, slugInput, profesiInput, bioInput].forEach(el => { if (el) el.addEventListener('input', syncPreview); });

            if (fotoUrlInput) {
                fotoUrlInput.addEventListener('input', function () {
                    const url = this.value.trim();
                    if (url) { previewFoto.src = url; fotoPreviewImg.src = url; }
                });
            }
            if (fotoFileInput) {
                fotoFileInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (e) { previewFoto.src = e.target.result; fotoPreviewImg.src = e.target.result; };
                    reader.readAsDataURL(file);
                });
            }

            async function copyUrl(url) {
                try { await navigator.clipboard.writeText(url); showToast('Link disalin!'); }
                catch (err) {
                    const input = document.createElement('input'); input.value = url; document.body.appendChild(input); input.select();
                    document.execCommand('copy'); document.body.removeChild(input); showToast('Link disalin!');
                }
            }
            copyBtns.forEach(btn => { if (btn) btn.addEventListener('click', function () { copyUrl(this.dataset.url || getPublicUrl()); }); });

            const themeRadios = document.querySelectorAll('input[name="tema"]');
            const previewScreen = document.getElementById('previewScreen');
            const previewCard = document.getElementById('previewCard');
            const previewGlow1 = document.getElementById('previewGlow1');
            const previewGlow2 = document.getElementById('previewGlow2');
            const previewBtnPrimary = document.getElementById('previewBtnPrimary');
            const previewBtnSecondary = document.getElementById('previewBtnSecondary');

            function applyPreviewTheme(theme) {
                themeLabel.textContent = theme;
                previewScreen.className = 'phone-scroll relative h-[520px] overflow-y-auto overflow-x-hidden rounded-[1.5rem] border';
                previewCard.className = 'rounded-2xl p-4 shadow-lg backdrop-blur-xl';
                previewGlow1.className = 'absolute -top-10 left-1/2 -translate-x-1/2 h-40 w-56 rounded-full blur-3xl';
                previewGlow2.className = 'absolute bottom-0 right-0 h-32 w-32 rounded-full blur-3xl';
                previewBtnPrimary.className = 'rounded-xl px-2 py-2 text-center text-[9px] font-semibold';
                previewBtnSecondary.className = 'rounded-xl px-2 py-2 text-center text-[9px] font-semibold border';
                const nameEl = document.getElementById('previewNama');
                const profEl = document.getElementById('previewProfesi');
                const bioEl = document.getElementById('previewBio');
                const slugEl = document.getElementById('previewSlug');
                const linkItems = document.querySelectorAll('.preview-link-item');

                if (theme === 'light') {
                    previewScreen.style.background = '';
                    previewScreen.classList.add('border-zinc-200', 'bg-zinc-50');
                    previewCard.classList.add('border', 'border-zinc-200/80', 'bg-white/95');
                    previewGlow1.classList.add('bg-indigo-200/50'); previewGlow2.classList.add('bg-amber-100/60');
                    nameEl.className = 'mt-3 text-base font-bold tracking-tight text-zinc-900';
                    profEl.className = 'mt-0.5 text-[11px] font-medium text-indigo-600';
                    bioEl.className = 'mt-2 text-[10px] leading-relaxed text-zinc-500';
                    slugEl.parentElement.className = 'mt-4 text-center text-[9px] text-zinc-400';
                    previewBtnPrimary.classList.add('bg-zinc-900', 'text-white');
                    previewBtnSecondary.classList.add('bg-white', 'text-zinc-700', 'border-zinc-200');
                    linkItems.forEach(item => {
                        item.className = 'preview-link-item flex items-center justify-between rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2';
                        const t = item.querySelector('span.truncate'); if (t) t.className = 'truncate text-[10px] font-semibold text-zinc-800';
                        const iconWrap = item.querySelector('span.flex.h-6'); if (iconWrap) iconWrap.className = 'flex h-6 w-6 items-center justify-center rounded-lg bg-white border border-zinc-200';
                        const icon = item.querySelector('[data-lucide="link-2"]'); if (icon) icon.setAttribute('class', 'h-3 w-3 text-zinc-500');
                        const arrow = item.querySelector('[data-lucide="arrow-up-right"]'); if (arrow) arrow.setAttribute('class', 'h-3 w-3 text-zinc-400');
                    });
                } else if (theme === 'gradient') {
                    previewScreen.classList.add('border-white/20');
                    previewScreen.style.background = 'linear-gradient(135deg, #6366f1 0%, #c026d3 45%, #22d3ee 100%)';
                    previewCard.classList.add('border', 'border-white/25', 'bg-white/15');
                    previewGlow1.classList.add('bg-rose-300/30'); previewGlow2.classList.add('bg-cyan-200/20');
                    nameEl.className = 'mt-3 text-base font-bold tracking-tight text-white';
                    profEl.className = 'mt-0.5 text-[11px] font-medium text-white/85';
                    bioEl.className = 'mt-2 text-[10px] leading-relaxed text-white/75';
                    slugEl.parentElement.className = 'mt-4 text-center text-[9px] text-white/60';
                    previewBtnPrimary.classList.add('bg-white', 'text-indigo-700');
                    previewBtnSecondary.classList.add('bg-white/15', 'text-white', 'border-white/25');
                    linkItems.forEach(item => {
                        item.className = 'preview-link-item flex items-center justify-between rounded-xl border border-white/20 bg-white/10 px-3 py-2';
                        const t = item.querySelector('span.truncate'); if (t) t.className = 'truncate text-[10px] font-semibold text-white';
                        const iconWrap = item.querySelector('span.flex.h-6'); if (iconWrap) iconWrap.className = 'flex h-6 w-6 items-center justify-center rounded-lg bg-white/15 border border-white/15';
                        const icon = item.querySelector('[data-lucide="link-2"]'); if (icon) icon.setAttribute('class', 'h-3 w-3 text-white');
                        const arrow = item.querySelector('[data-lucide="arrow-up-right"]'); if (arrow) arrow.setAttribute('class', 'h-3 w-3 text-white/70');
                    });
                } else {
                    previewScreen.style.background = '';
                    previewScreen.classList.add('border-white/10', 'bg-[#09090b]');
                    previewCard.classList.add('border', 'border-white/10', 'bg-zinc-900/70');
                    previewGlow1.classList.add('bg-indigo-500/20'); previewGlow2.classList.add('bg-cyan-500/10');
                    nameEl.className = 'mt-3 text-base font-bold tracking-tight text-white';
                    profEl.className = 'mt-0.5 text-[11px] font-medium text-indigo-300';
                    bioEl.className = 'mt-2 text-[10px] leading-relaxed text-zinc-400';
                    slugEl.parentElement.className = 'mt-4 text-center text-[9px] text-zinc-500';
                    previewBtnPrimary.classList.add('bg-white', 'text-zinc-900');
                    previewBtnSecondary.classList.add('bg-white/5', 'text-zinc-100', 'border-white/10');
                    linkItems.forEach(item => {
                        item.className = 'preview-link-item flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2';
                        const t = item.querySelector('span.truncate'); if (t) t.className = 'truncate text-[10px] font-semibold text-zinc-100';
                        const iconWrap = item.querySelector('span.flex.h-6'); if (iconWrap) iconWrap.className = 'flex h-6 w-6 items-center justify-center rounded-lg bg-white/5 border border-white/10';
                        const icon = item.querySelector('[data-lucide="link-2"]'); if (icon) icon.setAttribute('class', 'h-3 w-3 text-zinc-300');
                        const arrow = item.querySelector('[data-lucide="arrow-up-right"]'); if (arrow) arrow.setAttribute('class', 'h-3 w-3 text-zinc-500');
                    });
                }
                if (window.lucide) lucide.createIcons();
            }

            themeRadios.forEach(radio => { radio.addEventListener('change', function () { if (this.checked) applyPreviewTheme(this.value); }); });
            syncPreview();
            const checkedTheme = document.querySelector('input[name="tema"]:checked');
            applyPreviewTheme(checkedTheme ? checkedTheme.value : 'dark');
        });
    </script>
</body>
</html>
