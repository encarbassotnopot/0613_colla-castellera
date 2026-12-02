<?php

use App\Models\FakeStore;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('token', function () {
    $user = User::first();
    $user->tokens()->where('name', 'like', 'cli')->delete();
    $this->comment($user->createToken('cli')->plainTextToken);
})->purpose('Creates a token for the first (and only) user. Revokes existing tokens created this way.');

Artisan::command('ImportarProductesExterns', function () {
    $response = Http::get('https://fakestoreapi.com/products');

    if ($response->failed()) {
        $this->comment("Error rebent dades de l'API externa");
    } else {
        collect($response->json())->map(
            function (array $product) {
                $product['rate'] = $product['rating']['rate'];
                $product['count'] = $product['rating']['count'];
                unset($product['rating']);
                FakeStore::create($product);
            }
        );

    }
})->purpose('Fetches products from the fakestore api and stores it to the DB.');
