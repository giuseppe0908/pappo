<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = [
        'id',
        'name',
        'description',
        'user_id',
        'slug',
        'address',
        'telephone_number',
        'photo',
      ];
      
      public function user(){
        return $this->belongsTo(User::class);
      }

      public function categories(){
        return $this->belongsToMany(Category::class, 'category_restaurant');
      } 

      public function foods(){
        return $this->hasMany(Food::class, 'restaurant_id');
      }

      public function orders(){
        return $this->hasMany(Order::class);
      }

}
