<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resource;

class ResourceController extends Controller
{
    public function index()
    {
        return response()->json(Resource::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $resource = Resource::create($data);

        return response()->json($resource, 201);
    }

    public function show(Resource $resource)
    {
        return response()->json($resource->load('reservations'));
    }

    public function update(Request $request, Resource $resource)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'capacity' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $resource->update($data);

        return response()->json($resource);
    }

    public function destroy(Resource $resource)
    {
        $resource->delete();

        return response()->json(null, 204);
    }
}
