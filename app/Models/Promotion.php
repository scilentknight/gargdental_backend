<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\DB;

class Promotion extends Model
{
    use HasFactory;

    protected $table = 'promotion_images';

    protected $fillable = [
        'product_code',
        'file_path',
        'mobile_file_path',
        'is_offer',
        'status'
    ];

    protected $appends = [
        'image_full_url',
        'mobile_image_full_url',
    ];

    /* =======================
        ACCESSORS
    ======================== */

    public function getImageFullUrlAttribute()
    {
        $value = $this->file_path;

        if ($this->storage && $this->storage->count() > 0) {
            foreach ($this->storage as $storage) {
                if ($storage->key === 'file') {
                    return Helpers::get_full_url(
                        'backend/promotion_files',
                        $value,
                        $storage->value
                    );
                }
            }
        }

        return Helpers::get_full_url(
            'backend/promotion_files',
            $value,
            'public'
        );
    }

    public function getMobileImageFullUrlAttribute()
    {
        $value = $this->mobile_file_path;

        if ($this->storage && $this->storage->count() > 0) {
            foreach ($this->storage as $storage) {
                if ($storage->key === 'file') {
                    return Helpers::get_full_url(
                        'backend/promotion_files',
                        $value,
                        $storage->value
                    );
                }
            }
        }

        return Helpers::get_full_url(
            'backend/promotion_files',
            $value,
            'public'
        );
    }

    /* =======================
        SCOPES
    ======================== */

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /* =======================
        RELATIONSHIPS
    ======================== */

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_code', 'product_code');
    }

    public function storage()
    {
        return $this->morphMany(Storage::class, 'data');
    }

    /* =======================
        MODEL EVENTS
    ======================== */

    protected static function boot()
    {
        parent::boot();

        static::retrieved(function ($model) {
            static::storeDisk($model);
        });

        static::saved(function ($model) {
            if ($model->wasChanged(['file_path', 'mobile_file_path'])) {
                static::storeDisk($model);
            }
        });
    }

    private static function storeDisk($model)
    {
        DB::table('storages')->updateOrInsert(
            [
                'data_type' => get_class($model),
                'data_id'   => $model->id,
                'key'       => 'file',
            ],
            [
                'value'      => Helpers::getDisk(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
