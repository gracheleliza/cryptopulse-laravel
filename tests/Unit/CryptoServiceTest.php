<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Modules\CryptoPulse\Services\CryptoService;

class CryptoServiceTest extends TestCase
{
    public function test_bubble_sort_sorts_correctly()
    {
        $service = new CryptoService();

        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('bubbleSort');
        $method->setAccessible(true);

        $sorted = $service->bubbleSort();

        $prices = array_column($sorted, 'price');

        $sortedCopy = $prices;
        sort($sortedCopy);

        $this->assertEquals($sortedCopy, $prices);
    }
}