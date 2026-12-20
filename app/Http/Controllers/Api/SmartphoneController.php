<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSmartphoneRequest;
use App\Http\Requests\UpdateSmartphoneRequest;
use App\Http\Resources\SmartphoneResource;
use App\Models\Smartphone;

class SmartphoneController extends Controller
{
    public function index()
    {
        return SmartphoneResource::collection(Smartphone::all());
    }

    public function store(StoreSmartphoneRequest $request)
    {
        $smartphone = Smartphone::create($request->validated());

        return (new SmartphoneResource($smartphone))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $smartphone = Smartphone::find($id);

        if (!$smartphone) {
            return response()->json([
                'message' => 'Data smartphone tidak ditemukan',
            ], 404);
        }

        return new SmartphoneResource($smartphone);
    }

    public function update(UpdateSmartphoneRequest $request, $id)
    {
        $smartphone = Smartphone::find($id);

        if (!$smartphone) {
            return response()->json([
                'message' => 'Data smartphone tidak ditemukan',
            ], 404);
        }

        $smartphone->update($request->validated());

        return new SmartphoneResource($smartphone);
    }

    public function destroy($id)
    {
        $smartphone = Smartphone::find($id);

        if (!$smartphone) {
            return response()->json([
                'message' => 'Data smartphone tidak ditemukan',
            ], 404);
        }

        $smartphone->delete();

        return response()->noContent();
    }
}