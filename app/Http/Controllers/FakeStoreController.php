<?php

namespace App\Http\Controllers;

use App\Models\FakeStore;

class FakeStoreController extends Controller
{
    public function index()
    {
        $productes = FakeStore::all();

        return view('store.index', compact('productes'));
    }
}
