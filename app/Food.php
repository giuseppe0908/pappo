<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $fillable =[
        'name',
        'ingredients',
        'price',
        'available',
        'photo',
        'restaurant_id',
      ];

    protected $table = 'foods';

    protected $casts = [
        'available' => 'boolean',
        'price' => 'float',
    ];

    public function restaurant(){
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * @deprecated Use restaurant() relation.
     */
    public function restaurants(){
        return $this->restaurant();
    }

    public function orders(){
        return $this->belongsToMany(Order::class);
    }

}
