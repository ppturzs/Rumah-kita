<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    // Menampilkan daftar pesan masuk milik seller/developer
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['seller', 'developer'], true)) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin melihat pesan masuk.'
            ], 403);
        }

        $inquiries = Inquiry::with(['property', 'buyer'])
            ->whereHas('property', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(12);

        return response()->json($inquiries);
    }

    // Mengirim pesan kepada penjual
    public function store(Request $request, $propertyId)
    {
        $user = $request->user();

        // Jika login, hanya buyer yang boleh mengirim inquiry
        if ($user && $user->role !== 'buyer') {
            return response()->json([
                'message' => 'Hanya buyer yang dapat mengirim inquiry.'
            ], 403);
        }

        $property = Property::where('listing_status', 'published')
            ->where('verification_status', 'approved')
            ->findOrFail($propertyId);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'nullable|string|max:2000',
        ]);

        $validated['property_id'] = $property->id;
        $validated['buyer_id'] = $user?->id;

        $inquiry = Inquiry::create($validated);

        return response()->json([
            'message' => 'Pesan berhasil dikirim kepada penjual.',
            'data' => $inquiry
        ], 201);
    }

    // Mengubah status pesan
    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['seller', 'developer'], true)) {
            return response()->json([
                'message' => 'Anda tidak memiliki izin mengubah status pesan.'
            ], 403);
        }

        $inquiry = Inquiry::whereHas('property', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:new,contacted,closed',
        ]);

        $inquiry->update($validated);

        return response()->json([
            'message' => 'Status pesan berhasil diperbarui.',
            'data' => $inquiry
        ]);
    }
}
