<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Modules\CryptoPulse\Services\CryptoService;

class CryptoServiceTest extends TestCase
{
    public function test_bubble_sort_sorts_array_correctly()
    {
        $service = new CryptoService();

        $data = [
            ['coin' => 'btc', 'price' => 50000],
            ['coin' => 'eth', 'price' => 3000],
            ['coin' => 'sol', 'price' => 100],
        ];

        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('bubbleSort');
        $method->setAccessible(true);

        $sorted = $method->invoke($service, $data);

        $this->assertEquals('sol', $sorted[0]['coin']);
        $this->assertEquals('eth', $sorted[1]['coin']);
        $this->assertEquals('btc', $sorted[2]['coin']);
    }
    

    public function test_linear_search_finds_coin()
    {
        $service = new CryptoService();

        $data = [
            ['coin' => 'bitcoin', 'price' => 50000],
            ['coin' => 'ethereum', 'price' => 3000],
        ];

        $result = $service->searchCoin($data, 'bitcoin');

        $this->assertEquals('bitcoin', $result['coin']);
    }


    public function test_search_returns_null_if_not_found()
    {
        $service = new CryptoService();

        $data = [
            ['coin' => 'bitcoin', 'price' => 50000],
        ];

        $result = $service->searchCoin($data, 'invalid');

        $this->assertNull($result);
    }
}