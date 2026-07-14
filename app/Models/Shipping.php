<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    use HasFactory;
    protected $table = 'set_shipping'; // specify the correct table name
    protected $fillable = ['province_id', 'city', 'shipping_cost', 'apply_shipping', 'remarks'];
    
    public function scopeKathmanduLalitpur($query)
    {
        return $query->where(function ($q) {
            $q->where('city', 'LIKE', 'Kathmandu%')
              ->orWhere('city', 'LIKE', 'Lalitpur%');
        });
    }
    

    
    public function addresses()
    {
        return $this->hasMany(CustomerAddressBook::class, 'city_id', 'id'); // Adjust according to actual column names
    }
    
    // Define inverse relationship with Province
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

}
