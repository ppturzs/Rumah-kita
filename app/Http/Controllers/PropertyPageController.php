<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyPageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'land_area' => 'nullable|numeric|min:0',
            'building_area' => 'nullable|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'floors' => 'nullable|integer|min:0',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'nullable|string',
            'images.*' => 'nullable|image|max:5120',
        ]);

        unset($validated['images']);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(6);
        $validated['listing_status'] = 'draft';
        $validated['verification_status'] = 'pending';

        $property = Property::create($validated);

        foreach ($request->file('images', []) as $image) {
            $path = $image->store('properties', 'public');

            $property->images()->create([
                'image_path' => $path,
                'is_primary' => $property->images()->count() === 0,
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Properti berhasil ditambahkan dan menunggu verifikasi.');
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        abort_unless($property->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'land_area' => 'nullable|numeric|min:0',
            'building_area' => 'nullable|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'floors' => 'nullable|integer|min:0',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'nullable|string',
            'images.*' => 'nullable|image|max:5120',
        ]);

        unset($validated['images']);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(6);
        $validated['listing_status'] = 'draft';
        $validated['verification_status'] = 'pending';
        $validated['rejection_reason'] = null;
        $validated['published_at'] = null;

        $property->update($validated);

        foreach ($request->file('images', []) as $image) {
            $path = $image->store('properties', 'public');

            $property->images()->create([
                'image_path' => $path,
                'is_primary' => $property->images()->count() === 0,
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Properti berhasil diperbarui dan menunggu verifikasi ulang.');
    }
}
