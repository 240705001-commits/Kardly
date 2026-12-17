<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'slug',
        'nama',
        'profesi',
        'bio',
        'foto_url',
        'no_wa',
        'email',
        'tema',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function links(): HasMany
    {
        return $this->hasMany(Link::class)->orderBy('urutan')->orderBy('id');
    }

    public function getPublicUrlAttribute(): string
    {
        return url('/'.$this->slug);
    }

    public function getFotoDisplayUrlAttribute(): string
    {
        if (! $this->foto_url) {
            return 'https://ui-avatars.com/api/?name='.urlencode($this->nama ?: 'Kardly').'&background=6366f1&color=fff&size=256&bold=true';
        }

        if (str_starts_with($this->foto_url, 'http://') || str_starts_with($this->foto_url, 'https://')) {
            return $this->foto_url;
        }

        return asset($this->foto_url);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->no_wa) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->no_wa);
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }
}
