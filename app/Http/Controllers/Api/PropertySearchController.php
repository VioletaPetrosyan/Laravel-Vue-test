<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertySearchController extends Controller
{
    /**
     * Search properties. All parameters are optional.
     * - name: partial match (LIKE)
     * - bedrooms, bathrooms, storeys, garages: exact match
     * - price_min, price_max: range (between)
     */
    public function __invoke(Request $request): JsonResponse
    {
        $query = Property::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', (int) $request->input('bedrooms'));
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', (int) $request->input('bathrooms'));
        }

        if ($request->filled('storeys')) {
            $query->where('storeys', (int) $request->input('storeys'));
        }

        if ($request->filled('garages')) {
            $query->where('garages', (int) $request->input('garages'));
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', (int) $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', (int) $request->input('price_max'));
        }

        $properties = $query->orderBy('name')->get();

        return response()->json([
            'data' => $properties->map(fn (Property $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'bedrooms' => $p->bedrooms,
                'bathrooms' => $p->bathrooms,
                'storeys' => $p->storeys,
                'garages' => $p->garages,
                'price' => $p->price,
            ]),
        ]);
    }
}
