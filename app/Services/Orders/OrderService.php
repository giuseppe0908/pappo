<?php

namespace App\Services\Orders;

use App\Food;
use App\Order;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * @param array<string, mixed> $payload
     * @return Order
     * @throws ValidationException
     */
    public function create(array $payload)
    {
        $foodIds = $this->sanitizeFoodIds((array) ($payload['food_ids'] ?? []));

        if ($foodIds->isEmpty()) {
            throw ValidationException::withMessages([
                'food_ids' => 'Inserisci almeno un piatto valido.',
            ]);
        }

        $requestedRestaurantId = $this->resolveRequestedRestaurantId($payload);

        $restaurantIdsFromFoods = Food::query()
            ->whereIn('id', $foodIds->unique()->values()->all())
            ->pluck('restaurant_id')
            ->filter()
            ->unique()
            ->values();

        if ($restaurantIdsFromFoods->count() !== 1) {
            throw ValidationException::withMessages([
                'food_ids' => 'I piatti selezionati devono appartenere allo stesso ristorante.',
            ]);
        }

        $resolvedRestaurantId = (int) $restaurantIdsFromFoods->first();

        if ($requestedRestaurantId !== null && $requestedRestaurantId !== $resolvedRestaurantId) {
            throw ValidationException::withMessages([
                'restaurant_id' => 'Il ristorante selezionato non corrisponde ai piatti inviati.',
            ]);
        }

        $order = Order::create(array_merge(
            Arr::only($payload, [
                'customer_name',
                'customer_surname',
                'customer_address',
                'customer_phone_number',
                'customer_email',
                'total',
            ]),
            ['restaurant_id' => $resolvedRestaurantId]
        ));

        // Keep duplicate ids to preserve item quantities represented on the pivot table.
        $foodIds->each(function (int $foodId) use ($order): void {
            $order->foods()->attach($foodId);
        });

        return $order->load(['foods', 'restaurant']);
    }

    /**
     * @param array<int|string, mixed> $foodIds
     * @return Collection<int, int>
     */
    public function sanitizeFoodIds(array $foodIds)
    {
        return collect($foodIds)
            ->map(function ($foodId): int {
                return (int) $foodId;
            })
            ->filter(function (int $foodId): bool {
                return $foodId > 0;
            })
            ->values();
    }

    /**
     * @param array<string, mixed> $payload
     * @return int|null
     * @throws ValidationException
     */
    private function resolveRequestedRestaurantId(array $payload)
    {
        $restaurantId = array_key_exists('restaurant_id', $payload) ? (int) $payload['restaurant_id'] : null;
        $restaurantIds = array_key_exists('restaurant_ids', $payload) ? (int) $payload['restaurant_ids'] : null;

        if ($restaurantId !== null && $restaurantId <= 0) {
            $restaurantId = null;
        }

        if ($restaurantIds !== null && $restaurantIds <= 0) {
            $restaurantIds = null;
        }

        if ($restaurantId !== null && $restaurantIds !== null && $restaurantId !== $restaurantIds) {
            throw ValidationException::withMessages([
                'restaurant_id' => 'Sono stati inviati due ristoranti differenti.',
            ]);
        }

        return $restaurantId ?? $restaurantIds;
    }
}
