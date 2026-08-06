<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class OrderServiceTest extends TestCase
{
    public function test_order_service_class_exists(): void
    {
        $this->assertTrue(class_exists('\App\Services\OrderService'));
    }
}
