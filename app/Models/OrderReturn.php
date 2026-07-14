<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturn extends Model
{
    protected $fillable = ['return_id', 'order_id', 'return_amount', 'return_reason', 'images', 'return_description', 'return_initiated_by', 'return_status'];

// OrderReturn.php

public function order()
{
    return $this->belongsTo(Order::class, 'order_id', 'id');
}

    protected $appends = ['image_full_url'];

public function getImageFullUrlAttribute()
{
    if (!$this->images) {
        return [];
    }

    $images = json_decode($this->images, true);

    if (!is_array($images)) {
        $images = [$this->images];
    }

    return array_map(fn($img) => asset('storage/app/public/returns/' . $img), $images);
}

}

