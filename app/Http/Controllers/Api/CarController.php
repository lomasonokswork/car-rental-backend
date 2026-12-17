<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'category' => 'nullable|integer|exists:categories,id',
            'available' => 'nullable|boolean',
        ]);

        $cars = Car::with('category')
            ->when($request->category, fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->boolean('available'), fn ($query) => $query->where('is_available', true))
            ->orderBy('brand')
            ->orderBy('model')
            ->get();

        return CarResource::collection($cars);
    }

    public function show(Car $car)
    {
        return new CarResource($car->load('category'));
    }
}