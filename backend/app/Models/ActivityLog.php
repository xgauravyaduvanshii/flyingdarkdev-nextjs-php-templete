<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'type',
        'message',
        'context',
        'user_id',
        'ip_address',
    ];

    protected $casts = [
        'context' => 'array',
    ];

    public static function record(string $type, string $message, array $context = [], ?int $userId = null, ?string $ipAddress = null): void
    {
        $resolvedUserId = $userId ?? auth()->id();
        $resolvedIp = $ipAddress ?? request()->ip();

        static::create([
            'type' => $type,
            'message' => $message,
            'context' => $context,
            'user_id' => $resolvedUserId,
            'ip_address' => $resolvedIp,
        ]);
    }
}
