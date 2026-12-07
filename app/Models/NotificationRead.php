<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class NotificationRead extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'notification_key',
        'read_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Get the user that read the notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Persist read notification keys for the given user in the database and session.
     *
     * @param  array<int, string>  $keys
     */
    public static function markKeysAsRead(User $user, array $keys): void
    {
        $cleanKeys = collect($keys)
            ->map(static fn (mixed $key): string => Str::limit((string) $key, 191, ''))
            ->filter(static fn (string $key): bool => $key !== '')
            ->unique()
            ->values();

        if ($cleanKeys->isEmpty()) {
            return;
        }

        $now = now();
        $rows = $cleanKeys->map(static fn (string $key): array => [
            'user_id' => $user->id,
            'notification_key' => $key,
            'read_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        static::upsert($rows, ['user_id', 'notification_key'], ['read_at', 'updated_at']);

        $existingSession = session()->get('read_notifications', []);
        session()->put('read_notifications', array_values(array_unique(array_merge($existingSession, $cleanKeys->all()))));
    }
}
