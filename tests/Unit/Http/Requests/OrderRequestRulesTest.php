<?php

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\Orders\OrderRequest;
use App\Http\Requests\Orders\StoreOrderRequest;
use PHPUnit\Framework\TestCase;

class OrderRequestRulesTest extends TestCase
{
    /**
     * @return void
     */
    public function testStoreOrderRequestContainsCriticalRules()
    {
        $request = new StoreOrderRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('customer_name', $rules);
        $this->assertArrayHasKey('customer_email', $rules);
        $this->assertArrayHasKey('total', $rules);
        $this->assertArrayHasKey('food_ids', $rules);
        $this->assertArrayHasKey('food_ids.*', $rules);
    }

    /**
     * @return void
     */
    public function testOrderPaymentRequestContainsAmountAndNonceRules()
    {
        $request = new OrderRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('amount', $rules);
        $this->assertArrayHasKey('token', $rules);
        $this->assertArrayHasKey('payment_method_nonce', $rules);
    }
}
