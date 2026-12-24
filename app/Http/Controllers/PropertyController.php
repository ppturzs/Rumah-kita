<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    // Menampilkan katalog properti publik
    public function index(Request $request)
    {
        $properties = Property::with(['user', 'category', 'images'])
            ->where('listing_status', 'published')
            ->where('verification_status', 'approved')

            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('province', 'like', "%{$search}%");
                });
            })

            ->when($request->filled('min_price'), function ($query) use ($request) {
                $query->where('price', '>=', $request->min_price);
            })

            ->when($request->filled('max_price'), function ($query) use ($request) {
                $query->where('price', '<=', $request->max_price);
            })

            ->latest()
            ->paginate(12);

        return response()->json($properties);
    }

    // Menampilkan detail properti publik
    public function show($id)
    {
        $property = Property::with(['user', 'category', 'images'])
            ->where('listing_status', 'published')
            ->where('verification_status', 'approved')
            ->findOrFail($id);

        return response()->json($property);
    }

    // Menambahkan properti baru
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.'
            ], 401);
        }

        if (!in_array($user->role, ['seller', 'developer'], true)) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin menambahkan properti.'
            ], 403);
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:1',
            'land_area' => 'nullable|numeric|min:0',
            'building_area' => 'nullable|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'floors' => 'nullable|integer|min:0',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $validated['user_id'] = $user->id;
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['listing_status'] = 'draft';
        $validated['verification_status'] = 'pending';

        $property = Property::create($validated);

        return response()->json([
            'message' => 'Properti berhasil ditambahkan dan menunggu verifikasi.',
            'data' => $property
        ], 201);
    }

    // Mengubah data properti
    public function update(Request $request, $id)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.'
            ], 401);
        }

        $property = Property::findOrFail($id);

        if (
            !in_array($user->role, ['seller', 'developer'], true) ||
            (int) $property->user_id !== (int) $user->id
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin mengubah properti ini.'
            ], 403);
        }

        $validated = $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|integer|min:1',
            'land_area' => 'sometimes|nullable|numeric|min:0',
            'building_area' => 'sometimes|nullable|numeric|min:0',
            'bedrooms' => 'sometimes|nullable|integer|min:0',
            'bathrooms' => 'sometimes|nullable|integer|min:0',
            'floors' => 'sometimes|nullable|integer|min:0',
            'address' => 'sometimes|required|string',
            'city' => 'sometimes|required|string|max:100',
            'province' => 'sometimes|required|string|max:100',
            'postal_code' => 'sometimes|nullable|string|max:10',
            'latitude' => 'sometimes|nullable|numeric',
            'longitude' => 'sometimes|nullable|numeric',
        ]);

        if (empty($validated)) {
            return response()->json([
                'message' => 'Tidak ada data yang diperbarui.'
            ], 422);
        }

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        }

        // Perubahan data harus diverifikasi ulang oleh admin
        $validated['listing_status'] = 'draft';
        $validated['verification_status'] = 'pending';
        $validated['rejection_reason'] = null;
        $validated['published_at'] = null;

        $property->update($validated);

        return response()->json([
            'message' => 'Properti berhasil diperbarui dan menunggu verifikasi ulang.',
            'data' => $property->fresh()
        ]);
    }

    // Menghapus properti
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.'
            ], 401);
        }

        $property = Property::findOrFail($id);

        if (
            !in_array($user->role, ['seller', 'developer'], true) ||
            (int) $property->user_id !== (int) $user->id
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin menghapus properti ini.'
            ], 403);
        }

        $property->delete();

        return response()->json([
            'message' => 'Properti berhasil dihapus.'
        ]);
    }
}
