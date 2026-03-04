<?php

namespace App\Http\Controllers\Admin;

use App\Food;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFoodRequest;
use App\Http\Requests\Admin\UpdateFoodRequest;
use App\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return void
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function getRestaurant(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'exists:restaurants,id'],
        ]);

        $restaurant = Restaurant::query()
            ->where('id', $data['id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('admin.foods.create', compact('restaurant'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreFoodRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreFoodRequest $request)
    {
        $data = $request->validated();

        $food = new Food();
        $food->fill($data);
        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = Storage::put('uploads', $request->file('photo'));
        }

        if ($photo !== null) {
            $food->photo = 'storage/' . $photo;
        }

        $food->save();

        return redirect()
            ->route('admin.restaurants.index')
            ->with('success', 'Il piatto "' . $food->name . '" è stato creato correttamente');
    }

    /**
     * Display the specified resource.
     *
     * @param Food $food
     * @return void
     */
    public function show(Food $food)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Food $food
     * @return \Illuminate\Contracts\View\View
     */
    public function edit(Food $food)
    {
        $this->assertFoodOwner($food);

        return view('admin.foods.edit', compact('food'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateFoodRequest $request
     * @param Food $food
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateFoodRequest $request, Food $food)
    {
        $this->assertFoodOwner($food);

        $data = $request->validated();
        $data['restaurant_id'] = $data['restaurant_id'] ?? $food->restaurant_id;

        if ($request->hasFile('photo')) {
            if ($food->photo && str_starts_with($food->photo, 'storage/uploads/')) {
                Storage::delete(str_replace('storage/', '', $food->photo));
            }

            $photo = Storage::put('uploads', $request->file('photo'));
            $data['photo'] = 'storage/' . $photo;
        }

        $food->update($data);

        return redirect()
            ->route('admin.restaurants.index')
            ->with('success', 'Il piatto "' . $food->name . '" è stato modificato correttamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Food $food
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Food $food)
    {
        $this->assertFoodOwner($food);

        if ($food->photo && str_starts_with($food->photo, 'storage/uploads/')) {
            Storage::delete(str_replace('storage/', '', $food->photo));
        }

        $food->delete();

        return redirect()
            ->route('admin.restaurants.index')
            ->with('success', 'Il piatto "' . $food->name . '" è stato cancellato correttamente');
    }

    /**
     * @param Food $food
     * @return void
     */
    private function assertFoodOwner(Food $food)
    {
        abort_unless($food->restaurant !== null && (int) $food->restaurant->user_id === (int) Auth::id(), 403);
    }
}
