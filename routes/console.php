<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('token', function () {
    $user = User::first();
    $user->tokens()->where('name', 'like', 'cli')->delete();
    $this->comment($user->createToken('cli')->plainTextToken);
})->purpose('Creates a token for the first (and only) user. Revokes existing tokens created this way.');
