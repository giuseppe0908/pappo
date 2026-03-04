<?php

namespace App\Http\Controllers;

use App\Category;
use App\Food;
use App\Http\Resources\RestaurantResource;
use App\Restaurant;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $restaurants = Restaurant::query()
            ->with('categories')
            ->orderBy('name')
            ->get();

        return response()->json([
          'data' => RestaurantResource::collection($restaurants),
          'success' => true
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Restaurant  $restaurant
     * @return \Illuminate\Http\Response
     */
    public function show(string $slug)
    {
		$restaurant = Restaurant::query()
            ->with('categories')
            ->where('slug', $slug)
            ->firstOrFail();

        $foods = Food::query()
            ->where('restaurant_id', $restaurant->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        if ($foods->isEmpty()) {
          abort(404);
        }
        
        return view('guests.restaurants.show', compact('restaurant', 'foods'));
    }

    public function restaurantByCategory($categoryIndex)
    {
      $category = Category::query()
        ->with('restaurants.categories')
        ->where('id', '=', $categoryIndex)
        ->firstOrFail();
  
      return response()->json([
        'data' => RestaurantResource::collection($category->restaurants),
        'success' => true,
      ]);
    }
}
