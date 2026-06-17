<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    /**
     * Boot the trait.
     */
    public static function bootLogsActivity()
    {
        static::created(function ($model) {
            self::logActivity('created', $model);
        });

        static::updated(function ($model) {
            self::logActivity('updated', $model);
        });

        static::deleted(function ($model) {
            self::logActivity('deleted', $model);
        });
    }

    /**
     * Log activity untuk model.
     */
    protected static function logActivity($action, $model)
    {
        if (auth()->check()) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'model_type' => class_basename($model),
                'model_id' => $model->id,
                'changes' => $action === 'updated' ? $model->getChanges() : null,
                'description' => auth()->user()->name . ' telah ' . self::getActionLabel($action) . ' ' . class_basename($model) . ' #' . $model->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }

    /**
     * Get label untuk action.
     */
    protected static function getActionLabel($action)
    {
        return match ($action) {
            'created' => 'membuat',
            'updated' => 'mengubah',
            'deleted' => 'menghapus',
            default => $action,
        };
    }
}
