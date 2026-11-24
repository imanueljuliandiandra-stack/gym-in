<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'email',
    'password',
    'avatar_path',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, MustVerifyEmailTrait;

    /*
    |--------------------------------------------------------------------------
    | FOTO PROFIL
    |--------------------------------------------------------------------------
    */

    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar_path) {
            return null;
        }

        return Storage::disk('public')->url($this->avatar_path);
    }

    public function getAvatarInitialAttribute(): string
    {
        $name = trim((string) $this->name);

        return mb_strtoupper(
            mb_substr($name !== '' ? $name : 'U', 0, 1)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL FITNESS
    |--------------------------------------------------------------------------
    */

    public function fitnessProfile(): HasOne
    {
        return $this->hasOne(FitnessProfile::class);
    }

    /*
    |--------------------------------------------------------------------------
    | JADWAL LATIHAN
    |--------------------------------------------------------------------------
    */

    public function workoutSchedules(): HasMany
    {
        return $this->hasMany(WorkoutSchedule::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT BERAT BADAN
    |--------------------------------------------------------------------------
    */

    public function weightLogs(): HasMany
    {
        return $this->hasMany(WeightLog::class);
    }

    /*
    |--------------------------------------------------------------------------
    | FORUM - POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function forumPosts(): HasMany
    {
        return $this->hasMany(ForumPost::class);
    }

    /*
    |--------------------------------------------------------------------------
    | FORUM - KOMENTAR
    |--------------------------------------------------------------------------
    */

    public function forumComments(): HasMany
    {
        return $this->hasMany(ForumComment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | FORUM - LIKE
    |--------------------------------------------------------------------------
    */

    public function forumLikes(): HasMany
    {
        return $this->hasMany(ForumLike::class);
    }

    /*
    |--------------------------------------------------------------------------
    | FORUM - LAPORAN KOMENTAR
    |--------------------------------------------------------------------------
    */

    public function forumCommentReports(): HasMany
    {
        return $this->hasMany(ForumCommentReport::class);
    }

    /*
    |--------------------------------------------------------------------------
    | FORUM - LAPORAN POSTINGAN
    |--------------------------------------------------------------------------
    */

    public function forumPostReports(): HasMany
    {
        return $this->hasMany(ForumPostReport::class);
    }

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}