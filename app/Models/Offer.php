<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\DB;

class Offer extends Model
{
    use HasFactory;

    protected $table = 'offers';

    protected $fillable = [
        'title',
        'offer_image',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $appends = [
        'offer_image_full_url',
    ];

    public function getOfferImageFullUrlAttribute()
    {
        $value = $this->offer_image;

        if ($this->storage && $this->storage->count() > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'file') {
                    return Helpers::get_full_url('backend/offer_images', $value, $storage['value']);
                }
            }
        }

        return Helpers::get_full_url('backend/offer_images', $value, 'public');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function storage()
    {
        return $this->morphMany(Storage::class, 'data');
    }

    protected static function boot()
    {
        parent::boot();

        static::retrieved(function ($model) {
            $value = Helpers::getDisk();

            DB::table('storages')->updateOrInsert([
                'data_type' => get_class($model),
                'data_id'   => $model->id,
                'key'       => 'file',
            ], [
                'value'      => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        static::saved(function ($model) {
            if ($model->isDirty('offer_image')) {
                $value = Helpers::getDisk();

                DB::table('storages')->updateOrInsert([
                    'data_type' => get_class($model),
                    'data_id'   => $model->id,
                    'key'       => 'file',
                ], [
                    'value'      => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
