<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log an activity in the system aligned with activity_logs schema
     */
    public static function log(string $event, string $description, ?Model $subject = null, ?array $oldValues = null, ?array $newValues = null): ActivityLog
    {
        $payloadNew = $newValues ?? [];
        $payloadNew['_description'] = $description;

        // Remove sensitive keys if present
        unset($payloadNew['password'], $payloadNew['remember_token']);
        if (is_array($oldValues)) {
            unset($oldValues['password'], $oldValues['remember_token']);
        }

        return ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $event,
            'subject_type' => $subject ? $subject->getMorphClass() : null,
            'subject_id' => $subject ? $subject->getKey() : null,
            'old_values' => $oldValues,
            'new_values' => $payloadNew,
            'ip_address' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 500),
        ]);
    }
}
