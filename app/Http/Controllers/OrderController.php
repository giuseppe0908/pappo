<?php

namespace App\Http\Controllers;

use App\Food;
use App\Http\Requests\Orders\OrderRequest;
use App\Http\Requests\Orders\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Order;
use App\Restaurant;
use App\Services\Orders\OrderService;
use Braintree\Gateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $restaurant = Restaurant::query()
            ->where('user_id', Auth::id())
            ->first();

        if ($restaurant === null) {
            return view('admin.order.show', [
                'orders' => collect(),
                'foods' => collect(),
            ]);
        }

        $foods = Food::query()
            ->where('restaurant_id', $restaurant->id)
            ->orderBy('name')
            ->get();

        $orders = Order::query()
            ->with('foods')
            ->where('restaurant_id', $restaurant->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.order.show', compact('orders', 'foods'));
    }

    /**
     * Store a newly created order.
     *
     * @param StoreOrderRequest $request
     * @param OrderService $orderService
     * @return \Illuminate\Http\Response
     */
    public function store(StoreOrderRequest $request, OrderService $orderService)
    {
        $order = $orderService->create($request->validated());

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'data' => new OrderResource($order),
                'message' => 'Ordine creato con successo.',
                'success' => true,
            ], 201);
        }

        return view('guests.checkout.index', compact('order'));
    }

    /**
     * Execute Braintree payment.
     *
     * @param OrderRequest $request
     * @param Gateway $gateway
     * @return JsonResponse
     */
    public function makePayment(OrderRequest $request, Gateway $gateway)
    {
        $validated = $request->validated();
        $nonce = $validated['payment_method_nonce'] ?? $validated['token'] ?? null;

        if ($nonce === null) {
            return response()->json([
                'message' => 'Nonce di pagamento mancante.',
                'success' => false,
            ], 422);
        }

        $result = $gateway->transaction()->sale([
            'amount' => number_format((float) $validated['amount'], 2, '.', ''),
            'paymentMethodNonce' => $nonce,
            'options' => [
                'submitForSettlement' => true,
            ],
        ]);

        if ($result->success) {
            return response()->json([
                'message' => 'Transazione eseguita con successo.',
                'success' => true,
                'transaction_id' => $result->transaction->id,
            ], 200);
        }

        return response()->json([
            'message' => 'Transazione fallita.',
            'success' => false,
            'errors' => collect($result->errors->deepAll())
                ->map(function ($error): string {
                    return (string) $error->message;
                })
                ->values(),
        ], 422);
    }
}
