<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;

class ActivityLogController extends Controller
{
    public function feed(): JsonResponse
    {
        $logs = ActivityLog::latest()->take(20)->get()->map(function ($log) {
            return [
                'id' => $log->id,
                'type' => $log->type,
                'message' => $log->message,
                'created_at' => $log->created_at?->toIso8601String(),
                'user_id' => $log->user_id,
            ];
        });

        return response()->json([
            'logs' => $logs,
        ]);
    }
}
