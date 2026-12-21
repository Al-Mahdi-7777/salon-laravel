<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('salon');
});

Route::get('/services', function () {
    $services = [
        ['name' => 'Haircut', 'price' => 1000],
        ['name' => 'Manicure', 'price' => 800],
        ['name' => 'Facial', 'price' => 1500],
        ['name' => 'Hair Coloring', 'price' => 2500],
    ];
    return view('services', ['services' => $services]);
});

Route::get('/book', function () {
    return view('book');
});

Route::post('/book', function () {
    \App\Models\Booking::create([
        'name' => request('name'),
        'service' => request('service'),
        'date' => request('date'),
    ]);
    return "Thank you " . request('name') . "! Your booking is SAVED in the database 💾";
});

Route::get('/bookings', function () {
    $bookings = \App\Models\Booking::all();
    return view('bookings', ['bookings' => $bookings]);
});

Route::get('/bookings/{id}/delete', function ($id) {
    \App\Models\Booking::find($id)->delete();
    return redirect('/bookings');
});