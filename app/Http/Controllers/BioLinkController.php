<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BioLinkController extends Controller
{
    public function landing(): View
    {
        $exampleProfile = Profile::query()->with('links')->latest()->first();

        return view('home', [
            'exampleProfile' => $exampleProfile,
        ]);
    }

    public function dashboard(): View
    {
        $profile = Profile::query()
            ->where('user_id', Auth::id())
            ->with('links')
            ->first();

        return view('dashboard', [
            'profile' => $profile,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $profile = Profile::query()->where('user_id', Auth::id())->first();

        $validated = $request->validate([
            'slug' => [
                'required',
                'string',
                'max:60',
                'alpha_dash:ascii',
                Rule::unique('profiles', 'slug')->ignore($profile?->id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'profesi' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:500'],
            'no_wa' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'tema' => ['required', Rule::in(['light', 'dark', 'gradient'])],
            'foto_url' => ['nullable', 'string', 'max:500'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug ini sudah dipakai, pilih yang lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, strip, dan underscore.',
            'nama.required' => 'Nama wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'foto_file.image' => 'File foto harus berupa gambar.',
            'foto_file.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoUrl = $validated['foto_url'] ?? $profile?->foto_url;

        if ($request->hasFile('foto_file')) {
            if ($profile?->foto_url && str_starts_with($profile->foto_url, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $profile->foto_url);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('foto_file')->store('photos', 'public');
            $fotoUrl = '/storage/'.$path;
        }

        $data = [
            'slug' => strtolower($validated['slug']),
            'nama' => $validated['nama'],
            'profesi' => $validated['profesi'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'no_wa' => $validated['no_wa'] ?? null,
            'email' => $validated['email'] ?? null,
            'tema' => $validated['tema'],
            'foto_url' => $fotoUrl ?: null,
        ];

        if ($profile) {
            $profile->update($data);
        } else {
            $profile = Profile::query()->create($data + ['user_id' => Auth::id()]);
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Profil berhasil disimpan.');
    }

    public function storeLink(Request $request): RedirectResponse
    {
        $profile = Profile::query()->where('user_id', Auth::id())->first();

        if (! $profile) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Simpan profil terlebih dahulu sebelum menambah tautan.');
        }

        $validated = $request->validate([
            'judul_tombol' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:500'],
        ], [
            'judul_tombol.required' => 'Judul tombol wajib diisi.',
            'url.required' => 'URL wajib diisi.',
            'url.url' => 'Format URL tidak valid. Gunakan awalan https://',
        ]);

        $maxUrutan = (int) $profile->links()->max('urutan');

        $profile->links()->create([
            'judul_tombol' => $validated['judul_tombol'],
            'url' => $validated['url'],
            'urutan' => $maxUrutan + 1,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function updateLink(Request $request, Link $link): RedirectResponse
    {
        $this->ensureLinkOwnership($link);

        $validated = $request->validate([
            'judul_tombol' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:500'],
        ], [
            'judul_tombol.required' => 'Judul tombol wajib diisi.',
            'url.required' => 'URL wajib diisi.',
            'url.url' => 'Format URL tidak valid. Gunakan awalan https://',
        ]);

        $link->update($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroyLink(Link $link): RedirectResponse
    {
        $this->ensureLinkOwnership($link);

        $link->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Tautan berhasil dihapus.');
    }

    public function show(string $slug): View
    {
        $profile = Profile::query()
            ->where('slug', $slug)
            ->with('links')
            ->firstOrFail();

        return view('profile', [
            'profile' => $profile,
        ]);
    }

    public function vcard(string $slug): Response
    {
        $profile = Profile::query()->where('slug', $slug)->firstOrFail();

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'FN:'.$this->escapeVcard($profile->nama),
            'N:'.$this->escapeVcard($profile->nama).';;;;',
        ];

        if ($profile->profesi) {
            $lines[] = 'TITLE:'.$this->escapeVcard($profile->profesi);
        }

        if ($profile->no_wa) {
            $phone = preg_replace('/\D+/', '', $profile->no_wa);
            if (str_starts_with($phone, '0')) {
                $phone = '+62'.substr($phone, 1);
            } elseif (! str_starts_with($phone, '+')) {
                $phone = '+'.$phone;
            }
            $lines[] = 'TEL;TYPE=CELL:'.$phone;
        }

        if ($profile->email) {
            $lines[] = 'EMAIL;TYPE=INTERNET:'.$profile->email;
        }

        $lines[] = 'URL:'.$profile->public_url;

        if ($profile->bio) {
            $lines[] = 'NOTE:'.$this->escapeVcard($profile->bio);
        }

        $lines[] = 'END:VCARD';

        $content = implode("\r\n", $lines)."\r\n";
        $fileName = $profile->slug.'.vcf';

        return response($content, 200, [
            'Content-Type' => 'text/vcard; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ]);
    }

    public function redirectLink(Link $link): RedirectResponse
    {
        $link->increment('klik');

        return redirect()->away($link->url);
    }

    private function ensureLinkOwnership(Link $link): void
    {
        $profileId = Profile::query()->where('user_id', Auth::id())->value('id');

        abort_unless($profileId && $link->profile_id === $profileId, 403);
    }

    private function escapeVcard(?string $value): string
    {
        $value = (string) $value;
        $value = str_replace(['\\', ';', ',', "\r\n", "\n", "\r"], ['\\\\', '\\;', '\\,', '\\n', '\\n', '\\n'], $value);

        return $value;
    }
}
