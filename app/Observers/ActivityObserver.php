<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class ActivityObserver
{
    public function created(Model $model) { 
        $this->logAction($model, 'create'); 
    }
    
    public function updated(Model $model) { 
        $this->logAction($model, 'update'); 
    }
    
    public function deleted(Model $model) { 
        $this->logAction($model, 'delete'); 
    }

    protected function logAction(Model $model, $action)
    {
        // Only log if an admin is logged in
        if (Auth::guard('web')->check()) {
            
            $newData = null;
            $oldData = null;

            if ($action === 'create') {
                // Store entire new record
                $newData = $this->getModelData($model);
            } 
            elseif ($action === 'update') {
                // Get FULL old data (entire record before update)
                $oldData = $this->getOriginalModelData($model);
                
                // Get FULL new data (entire record after update)
                $newData = $this->getModelData($model);
            } 
            elseif ($action === 'delete') {
                // Store entire deleted record
                $oldData = $this->getModelData($model);
            }

            AuditLog::create([
                'admin_id'   => Auth::guard('web')->id(),
                'action'     => $action,
                'module'     => $model->getTable(), // Use table name instead of class name
                'model_type' => get_class($model),
                'model_id'   => $model->getKey(), // Use getKey() for custom primary keys
                'old_data'   => $oldData ? $this->prepareData($oldData) : null,
                'new_data'   => $newData ? $this->prepareData($newData) : null,
                'ip'         => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }

    /**
     * Get current model data with all attributes
     */
    protected function getModelData(Model $model)
    {
        // Get all attributes including hidden ones
        $data = $model->getAttributes();
        
        // Include relationships if loaded
        foreach ($model->getRelations() as $relation => $value) {
            if ($value instanceof Model) {
                $data[$relation] = $value->getAttributes();
            } elseif (is_array($value) || $value instanceof \Illuminate\Database\Eloquent\Collection) {
                $data[$relation] = collect($value)->map(function ($item) {
                    return $item instanceof Model ? $item->getAttributes() : $item;
                })->toArray();
            }
        }
        
        return $data;
    }

    /**
     * Get original model data before update
     */
    protected function getOriginalModelData(Model $model)
    {
        // Get original attributes
        $original = $model->getOriginal();
        
        // Include timestamps from original
        $original['created_at'] = $model->getOriginal('created_at');
        $original['updated_at'] = $model->getOriginal('updated_at');
        
        return $original;
    }

    /**
     * Prepare data for storage - remove sensitive fields
     */
    protected function prepareData(array $data)
    {
        // Remove sensitive fields (customize based on your needs)
        $sensitiveFields = [
            'password',
            'password_hash',
            'remember_token',
            'api_token',
            'secret_key',
            'private_key',
            'card_number',
            'cvv',
            'ssn',
            'social_security_number',
        ];
        
        foreach ($sensitiveFields as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = '**HIDDEN**';
            }
        }
        
        return $data;
    }
}