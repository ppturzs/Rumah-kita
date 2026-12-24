<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    // Memastikan pengguna adalah admin
    private function checkAdmin(Request $request)
    {
        abort_unless(
            $request->user() && $request->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses sebagai admin.'
        );
    }

    // Menampilkan properti yang menunggu verifikasi
    public function index(Request $request)
    {
        $this->checkAdmin($request);

        $properties = Property::with(['user', 'category', 'images'])
            ->where('verification_status', 'pending')
            ->latest()
            ->paginate(12);

        return response()->json($properties);
    }

    // Menyetujui properti
    public function approve(Request $request, $id)
    {
        $this->checkAdmin($request);

        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $result = DB::transaction(function () use ($id, $request, $validated) {

            $property = Property::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($property->verification_status !== 'pending') {
                return false;
            }

            $property->update([
                'verification_status' => 'approved',
                'listing_status' => 'published',
                'rejection_reason' => null,
                'published_at' => now(),
            ]);

            PropertyVerification::create([
                'property_id' => $property->id,
                'admin_id' => $request->user()->id,
                'status' => 'approved',
                'notes' => $validated['notes'] ?? null,
                'verified_at' => now(),
            ]);

            return true;
        });

        if (!$result) {
            return response()->json([
                'message' => 'Properti ini sudah diproses sebelumnya.'
            ], 422);
        }

        return response()->json([
            'message' => 'Properti berhasil disetujui dan dipublikasikan.'
        ]);
    }

    // Menolak properti
    public function reject(Request $request, $id)
    {
        $this->checkAdmin($request);

        $validated = $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        $result = DB::transaction(function () use ($id, $request, $validated) {

            $property = Property::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($property->verification_status !== 'pending') {
                return false;
            }

            $property->update([
                'verification_status' => 'rejected',
                'listing_status' => 'draft',
                'rejection_reason' => $validated['notes'],
                'published_at' => null,
            ]);

            PropertyVerification::create([
                'property_id' => $property->id,
                'admin_id' => $request->user()->id,
                'status' => 'rejected',
                'notes' => $validated['notes'],
                'verified_at' => now(),
            ]);

            return true;
        });

        if (!$result) {
            return response()->json([
                'message' => 'Properti ini sudah diproses sebelumnya.'
            ], 422);
        }

        return response()->json([
            'message' => 'Properti berhasil ditolak.'
        ]);
    }
}
