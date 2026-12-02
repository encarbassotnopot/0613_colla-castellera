<?php

namespace App\Http\Controllers;

use App\Http\Resources\CastellResource;
use App\Models\Castell;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
        $val = Validator::make($request->all(), (([
            'nom' => 'required',
            'pisos' => 'required|numeric|min:1',
        ])));

        if ($val->fails()) {
            return response()->json($val->errors(), 422);
        }
        
        return Castell::create($request->all());
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $castell = Castell::find($id);
        if (!$castell) {
            return response()->json(
                 ['message' => 'Castell no trobat'],
                 404
            );
        }

        return new CastellResource($castell);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $castell = Castell::find($id);
        if (!$castell) {
            return response()->json(
                 ['message' => 'Castell no trobat'],
                 404
            );
        }

        $val = Validator::make($request->all(), (([
            'nom' => 'required',
            'pisos' => 'required|numeric|min:1',
        ])));

        if ($val->fails()) {
            return response()->json($val->errors(), 422);
        }
        $castell->update($request->all());

        return new CastellResource($castell);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $castell = Castell::find($id);
        if (!$castell) {
            return response()->json(
                 ['message' => 'Castell no trobat'],
                 404
            );
        }
        $castell->delete();

        return response()->noContent();
    }
}
