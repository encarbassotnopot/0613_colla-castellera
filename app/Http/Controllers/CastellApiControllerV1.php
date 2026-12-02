<?php

namespace App\Http\Controllers;

use App\Http\Resources\CastellResource;
use App\Models\Castell;
use Illuminate\Http\Request;

class CastellApiControllerV1 extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Castell::query();
        if (request()->has('nom')) {
            $query->where('nom', 'like', '%'.request()->input('nom').'%');
        }
        if (request()->has('pisos')) {
            $query->where('pisos', '=', request()->input('pisos'));
        }
        if (request()->has('sort')) {
            if (request()->input('sort') == 'nom') {
                $query->orderBy('nom', 'asc');
            } elseif (request()->input('sort') == '-nom') {
                $query->orderBy('nom', 'desc');
            }
        }

        return CastellResource::collection($query->paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $val = $request->validate(([
            'nom' => 'required',
            'pisos' => 'required|numeric|min:1',
        ]));

        return Castell::create($val);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new CastellResource(Castell::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $castell = Castell::findOrFail($id);
        $val = $request->validate(([
            'nom' => 'required',
            'pisos' => 'required|numeric|min:1',
        ]));
        $castell->update($val);

        return $castell;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $castell = Castell::findOrFail($id);
        $castell->delete();

        return response()->noContent();
    }
}
