<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // Menampilkan daftar properti favorit buyer
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'buyer') {
            return response()->json([
                'message' => 'Hanya buyer yang dapat melihat daftar favorit.'
            ], 403);
        }

        $favorites = Favorite::with([
            'property.user',
            'property.category',
            'property.images'
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);

        return response()->json($favorites);
    }

    // Menambahkan properti ke favorit
    public function store(Request $request, $propertyId)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'buyer') {
            return response()->json([
                'message' => 'Hanya buyer yang dapat menambahkan favorit.'
            ], 403);
        }

        $property = Property::where('listing_status', 'published')
            ->where('verification_status', 'approved')
            ->findOrFail($propertyId);

        $favorite = Favorite::firstOrCreate([
            'user_id' => $user->id,
            'property_id' => $property->id
        ]);

        return response()->json([
            'message' => $favorite->wasRecentlyCreated
                ? 'Properti berhasil ditambahkan ke favorit.'
                : 'Properti sudah ada di daftar favorit.',
            'data' => $favorite
        ], $favorite->wasRecentlyCreated ? 201 : 200);
    }

    // Menghapus properti dari favorit
    public function destroy(Request $request, $propertyId)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'buyer') {
            return response()->json([
                'message' => 'Hanya buyer yang dapat menghapus favorit.'
            ], 403);
        }

        $favorite = Favorite::where('user_id', $user->id)
            ->where('property_id', $propertyId)
            ->firstOrFail();

        $favorite->delete();

        return response()->json([
            'message' => 'Properti berhasil dihapus dari favorit.'
        ]);
    }
}
