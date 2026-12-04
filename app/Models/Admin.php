<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = ['email', 'name'];

    public static function envEmails(): array
    {
        return collect(explode(',', (string) config('services.admin_emails')))
            ->map(fn ($email) => strtolower(trim($email)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public static function seedFromEnv(): void
    {
        if (static::query()->exists()) {
            return;
        }

        foreach (static::envEmails() as $email) {
            static::query()->create([
                'email' => $email,
                'name' => $email,
            ]);
        }
    }

    public static function allows(string $email): bool
    {
        return static::query()
            ->whereRaw('LOWER(email) = ?', [strtolower($email)])
            ->exists();
    }
}
