<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable =[
        'customer_name',
        'customer_surname',
        'customer_address',
        'customer_phone_number',
        'customer_email',
        'total',
        'restaurant_id',
        
    ];

    protected $casts = [
        'total' => 'float',
    ];

    public function foods(){
        return $this->belongsToMany(Food::class, 'order_food', 'order_id', 'food_id');
    }

    public function restaurant(){
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * @deprecated Use restaurant() relation.
     */
    public function restaurants(){
        return $this->restaurant();
    }
}
