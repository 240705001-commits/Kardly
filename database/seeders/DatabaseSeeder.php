<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'demo@kardly.test'],
            [
                'name' => 'Fakky',
                'password' => Hash::make('password'),
            ]
        );

        $profile = Profile::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'slug' => 'fakky',
                'nama' => 'Fakky',
                'profesi' => 'Web Developer & 3D Artist',
                'bio' => 'Membangun pengalaman digital yang rapi, cepat, dan terasa premium. Terbuka untuk kolaborasi, freelance, dan project kreatif.',
                'foto_url' => 'https://images.unsplash.com/photo-1527980965255-d3b416303d12?auto=format&fit=crop&w=400&h=400&q=80',
                'no_wa' => '081234567890',
                'email' => 'hello@kardly.id',
                'tema' => 'dark',
            ]
        );

        $profile->links()->delete();

        $links = [
            ['judul_tombol' => 'Portfolio Website', 'url' => 'https://example.com/portfolio', 'urutan' => 1],
            ['judul_tombol' => 'GitHub', 'url' => 'https://github.com/', 'urutan' => 2],
            ['judul_tombol' => 'Instagram', 'url' => 'https://instagram.com/', 'urutan' => 3],
            ['judul_tombol' => 'Hubungi via WhatsApp', 'url' => 'https://wa.me/6281234567890', 'urutan' => 4],
        ];

        foreach ($links as $link) {
            $profile->links()->create($link);
        }
    }
}
