<?php

namespace Tests\Unit\Services;

use App\Services\Orders\OrderService;
use PHPUnit\Framework\TestCase;

class OrderServiceTest extends TestCase
{
    /**
     * @return void
     */
    public function testSanitizeFoodIdsRemovesInvalidValuesAndKeepsQuantities()
    {
        $service = new OrderService();

        $result = $service->sanitizeFoodIds([1, '2', '0', -8, 'abc', 2, '5']);

        $this->assertSame([1, 2, 2, 5], $result->all());
    }
}
