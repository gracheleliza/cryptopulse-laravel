<?php

namespace App\Modules\CryptoPulse\Services;

use Illuminate\Support\Facades\Http;

class CryptoService
{
    private $filePath;

    public function __construct()
    {
        $this->filePath = storage_path('app/crypto_data.csv');
    }

    public function fetchPrices()
    {
        try {

            $response = Http::get(
                'https://api.coingecko.com/api/v3/simple/price',
                [
                    'ids' => 'bitcoin,ethereum,solana',
                    'vs_currencies' => 'usd'
                ]
            );

            $data = $response->json();

            return [
                ['coin' => 'bitcoin', 'price' => $data['bitcoin']['usd'] ?? 0],
                ['coin' => 'ethereum', 'price' => $data['ethereum']['usd'] ?? 0],
                ['coin' => 'solana', 'price' => $data['solana']['usd'] ?? 0],
            ];

        } catch (\Exception $e) {
            return [];
        }
    }

    public function bubbleSort()
    {
        $coins = $this->fetchPrices(); // get fresh data

        $n = count($coins);

        // Bubble Sort (ascending by price)
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {

                if ($coins[$j]['price'] > $coins[$j + 1]['price']) {

                    // swap
                    $temp = $coins[$j];
                    $coins[$j] = $coins[$j + 1];
                    $coins[$j + 1] = $temp;
                }
            }
        }

        return $coins;
    }
}