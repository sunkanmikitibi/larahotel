<?php

use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Guest portal routes (for room booking)
Route::get('/book', function () {
    return view('frontend.book');
})->name('book');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Guest dashboard
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('guest')) {
            return view('guest.dashboard');
        }

        // Redirect staff/admin to their respective dashboards
        if (auth()->user()->isAdmin() || auth()->user()->isStaff()) {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    // Admin and Staff routes
    Route::middleware(['role:admin,receptionist,restaurant_staff,laundry_staff,kitchen_staff,housekeeping_staff'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Room Management
        Route::get('/room-types', function () {
            return view('admin.room-types');
        })->name('room-types')->middleware('role:admin,receptionist');

        Route::get('/rooms', function () {
            return view('admin.rooms');
        })->name('rooms')->middleware('role:admin,receptionist');

        // Booking Management
        Route::get('/bookings', function () {
            return view('admin.bookings');
        })->name('bookings')->middleware('role:admin,receptionist');

        // Guest Management
        Route::get('/guests', function () {
            return view('admin.guests');
        })->name('guests')->middleware('role:admin,receptionist');

        // Employee Management
        Route::get('/employees', function () {
            return view('admin.employees');
        })->name('employees')->middleware('role:admin');

        // Restaurant Module
        Route::get('/restaurant/menu', function () {
            return view('admin.restaurant.menu');
        })->name('restaurant.menu')->middleware('role:admin,restaurant_staff');

        Route::get('/restaurant/orders', function () {
            return view('admin.restaurant.orders');
        })->name('restaurant.orders')->middleware('role:admin,restaurant_staff');

        // Laundry Module
        Route::get('/laundry/services', function () {
            return view('admin.laundry.services');
        })->name('laundry.services')->middleware('role:admin,laundry_staff');

        Route::get('/laundry/orders', function () {
            return view('admin.laundry.orders');
        })->name('laundry.orders')->middleware('role:admin,laundry_staff');

        // Kitchen Module
        Route::get('/kitchen/queue', function () {
            return view('admin.kitchen.queue');
        })->name('kitchen.queue')->middleware('role:admin,kitchen_staff');

        // Housekeeping Module
        Route::get('/housekeeping/tasks', function () {
            return view('admin.housekeeping.tasks');
        })->name('housekeeping.tasks')->middleware('role:admin,housekeeping_staff');

        // Reports
        Route::get('/reports', function () {
            return view('admin.reports');
        })->name('reports')->middleware('role:admin');
    });
});

require __DIR__.'/settings.php';
