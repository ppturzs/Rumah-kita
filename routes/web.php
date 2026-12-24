<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyPageController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Property;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Detail properti
Route::get('/properties/{id}', function ($id) {
    $property = Property::with(['user', 'category', 'images'])
        ->where('listing_status', 'published')
        ->where('verification_status', 'approved')
        ->findOrFail($id);

    return view('properties.show', compact('property'));
})->name('properties.show');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route seller dan developer
Route::middleware(['auth', 'role:seller,developer'])->group(function () {

    // Form tambah properti
    Route::get('/properties/create', function () {
        $categories = Category::where('is_active', true)->get();
        return view('properties.create', compact('categories'));
    })->name('properties.create');

    // Simpan properti
    Route::post('/properties', [PropertyPageController::class, 'store'])
        ->name('properties.store');

    // Form edit properti
    Route::get('/properties/{id}/edit', function ($id) {
        $property = Property::findOrFail($id);

        abort_unless($property->user_id === auth()->id(), 403);

        $categories = Category::where('is_active', true)->get();

        return view('properties.edit', compact('property', 'categories'));
    })->name('properties.edit');

    // Update properti
    Route::put('/properties/{id}', [PropertyPageController::class, 'update'])
        ->name('properties.update');
});

// Halaman favorit buyer
Route::get('/favorites', function () {
    $favorites = Favorite::with(['property.images', 'property.category'])
        ->where('user_id', auth()->id())
        ->get();

    return view('buyer.favorites', compact('favorites'));
})->middleware(['auth', 'role:buyer'])->name('buyer.favorites');

// Halaman inquiry seller
Route::get('/seller/inquiries', function () {
    $inquiries = Inquiry::with('property')
        ->whereHas('property', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->latest()
        ->get();

    return view('seller.inquiries', compact('inquiries'));
})->middleware(['auth', 'role:seller,developer'])->name('seller.inquiries');

// Pengaturan profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Routing admin
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Verifikasi properti
        Route::get('/verifications', function () {
            $properties = Property::with(['user', 'category', 'images'])
                ->where('verification_status', 'pending')
                ->latest()
                ->get();

            return view('admin.verifications', compact('properties'));
        })->name('verifications.index');

        Route::patch('/verifications/{propertyId}/approve', [VerificationController::class, 'approve'])
            ->name('verifications.approve');

        Route::patch('/verifications/{propertyId}/reject', [VerificationController::class, 'reject'])
            ->name('verifications.reject');

        // Manajemen pengguna
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{userId}', [UserController::class, 'show'])
            ->name('users.show');

        Route::patch('/users/{userId}/role', [UserController::class, 'updateRole'])
            ->name('users.updateRole');
    });

// Autentikasi Breeze
require __DIR__.'/auth.php';
