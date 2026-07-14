<?php

namespace App\CentralLogics;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditHelper
{
    public static function log(
        string $action,
        string $module,
        $model = null,
        array $oldData = null,
        array $newData = null
    ) {
AuditLog::create([
    'admin_id'   => Auth::guard('web')->id(),
    'action'     => $action,
    'module'     => $module,
    'model_type' => $model ? get_class($model) : null,
    'model_id'   => $model?->id,
    'old_data'   => $oldData,
    'new_data'   => $newData,
    'branch_id'  => Auth::guard('web')->user()->branch_id ?? null,
    'ip'         => request()->ip(),
    'user_agent' => request()->userAgent(),
]);
    }
}
