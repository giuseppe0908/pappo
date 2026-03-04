<?php

namespace App\Http\Controllers\Admin;

use App\Category;
use App\Food;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRestaurantRequest;
use App\Http\Requests\Admin\UpdateRestaurantRequest;
use App\Restaurant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $restaurants = Restaurant::query()
            ->with('categories')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.restaurants.index', compact('restaurants'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.restaurants.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreRestaurantRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRestaurantRequest $request)
    {
        $data = $request->validated();

        $photo = Storage::put('uploads', $request->file('photo'));

        $restaurant = new Restaurant();
        $restaurant->fill($data);
        $restaurant->user_id = Auth::id();
        $restaurant->slug = $this->generateSlug($restaurant->name);
        $restaurant->photo = 'storage/' . $photo;
        $restaurant->save();

        if (!empty($data['category_ids'])) {
            $restaurant->categories()->attach($data['category_ids']);
        }

        return redirect()
            ->route('admin.restaurants.index')
            ->with('success', 'Il ristorante "' . $restaurant->name . '" è stato creato correttamente');
    }

    /**
     * Display the specified resource.
     *
     * @param string $slug
     * @return \Illuminate\Contracts\View\View
     */
    public function show($slug)
    {
        $restaurant = Restaurant::query()
            ->with('categories')
            ->where('slug', $slug)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $foods = Food::query()
            ->where('restaurant_id', $restaurant->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.restaurants.show', compact('restaurant', 'foods'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Restaurant $restaurant
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Restaurant $restaurant)
    {
        $this->assertRestaurantOwner($restaurant);

        $categories = Category::query()->orderBy('name')->get();

        return view('admin.restaurants.edit', compact('restaurant', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateRestaurantRequest $request
     * @param Restaurant $restaurant
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRestaurantRequest $request, Restaurant $restaurant)
    {
        $this->assertRestaurantOwner($restaurant);

        $data = $request->validated();
        $data['slug'] = $this->generateSlug($data['name'], $restaurant->name !== $data['name'], $restaurant->slug);

        if ($request->hasFile('photo')) {
            if ($restaurant->photo && str_starts_with($restaurant->photo, 'storage/uploads/')) {
                Storage::delete(str_replace('storage/', '', $restaurant->photo));
            }

            $photo = Storage::put('uploads', $request->file('photo'));
            $data['photo'] = 'storage/' . $photo;
        }

        $restaurant->update($data);

        if (array_key_exists('category_ids', $data)) {
            $restaurant->categories()->sync($data['category_ids']);
        } else {
            $restaurant->categories()->detach();
        }

        return redirect()
            ->route('admin.restaurants.index')
            ->with('success', 'Il ristorante "' . $restaurant->name . '" è stato modificato correttamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Restaurant $restaurant
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Restaurant $restaurant)
    {
        $this->assertRestaurantOwner($restaurant);

        if ($restaurant->photo && str_starts_with($restaurant->photo, 'storage/uploads/')) {
            Storage::delete(str_replace('storage/', '', $restaurant->photo));
        }

        $restaurant->delete();

        return redirect()
            ->route('admin.restaurants.index')
            ->with('success', 'Il ristorante "' . $restaurant->name . '" è stato cancellato correttamente');
    }

    /**
     * @param string $name
     * @param bool $change
     * @param string $oldSlug
     * @return string
     */
    private function generateSlug(string $name, bool $change = true, string $oldSlug = '')
    {
        if (!$change) {
            return $oldSlug;
        }

        $slug = Str::slug($name, '-');
        $slugBase = $slug;
        $counter = 1;

        $restaurantWithSlug = Restaurant::query()->where('slug', '=', $slug)->first();
        while ($restaurantWithSlug) {
            $slug = $slugBase . '-' . $counter;
            $counter++;

            $restaurantWithSlug = Restaurant::query()->where('slug', '=', $slug)->first();
        }

        return $slug;
    }

    /**
     * @param Restaurant $restaurant
     * @return void
     */
    private function assertRestaurantOwner(Restaurant $restaurant)
    {
        abort_unless((int) $restaurant->user_id === (int) Auth::id(), 403);
    }
}
