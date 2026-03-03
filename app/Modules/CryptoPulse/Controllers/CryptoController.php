<?php

namespace App\Modules\CryptoPulse\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\CryptoPulse\Services\CryptoService;

class CryptoController extends Controller
{
    private $service;

    public function __construct(CryptoService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $coins = $this->service->fetchPrices();

        return view('crypto.index', compact('coins'));
    }

    public function fetch()
    {
        $coins = $this->service->fetchPrices();

        return view('crypto.index', compact('coins'));
    }

    public function search(\Illuminate\Http\Request $request)
    {
        $selectedCoin = $request->coin;

        $coins = $this->service->fetchPrices();

        $result = null;

        // Linear Search
        foreach ($coins as $coin) {
            if ($coin['coin'] === $selectedCoin) {
                $result = $coin;
                break;
            }
        }

        return view('crypto.index', [
            'coins' => $coins,
            'coin' => $result
        ]);
    }

    public function sort()
    {
        $coins = $this->service->bubbleSort();
        return view('crypto.index', compact('coins'));
    }
}