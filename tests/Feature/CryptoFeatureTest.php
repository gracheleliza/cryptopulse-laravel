<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;

class CryptoFeatureTest extends TestCase
{
    public function test_crypto_page_loads()
    {
        $response = $this->get('/crypto');

        $response->assertStatus(200);
        $response->assertSee('CryptoPulse');
    }

    public function test_fetch_route_returns_success()
    {
        $response = $this->get('/crypto/fetch');

        $response->assertStatus(200);
    }

    public function test_search_valid_coin()
    {
        $response = $this->post('/crypto/search', [
            'coin' => 'bitcoin'
        ]);

        $response->assertStatus(200);
        $response->assertSee('Bitcoin');
    }

    public function test_search_invalid_coin()
    {
        $response = $this->post('/crypto/search', [
            'coin' => 'invalidcoin'
        ]);

        $response->assertStatus(200);
    }
}