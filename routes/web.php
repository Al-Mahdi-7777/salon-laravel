<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Booking;
use Illuminate\Http\Request;

// Home
Route::get('/', function () {
    return view('salon');
});

// Services
Route::get('/services', function () {
    $services = [
        ['name' => 'Haircut', 'price' => 1000],
        ['name' => 'Manicure', 'price' => 1500],
        ['name' => 'Facial', 'price' => 2500],
    ];

    return view('services', ['services' => $services]);
});

// Book form
Route::get('/book', function () {
    return view('book', ['selected' => request('service')]);
});

// Save booking
Route::post('/book', function (Request $request) {
    $request->validate([
        'name' => 'required|min:2',
        'phone' => 'required|min:8',
        'service' => 'required|in:Haircut,Manicure,Facial',
        'date' => 'required|date|after_or_equal:today',
        'time' => 'required|date_format:H:i',
    ], [
        'time.required' => 'Please choose a future time.',
    ]);

    if (\Carbon\Carbon::parse($request->date . ' ' . $request->time)->lte(now())) {
        return back()->withErrors(['time' => 'That time has already passed. Please choose another time.'])->withInput();
    }

    $openTime = config('salon.open_time');
    $closeTime = config('salon.close_time');
    $closedDay = config('salon.closed_day');

    if (\Carbon\Carbon::parse($request->date)->dayOfWeek == $closedDay) {
        return back()->withErrors(['date' => 'We are closed on Fridays. Please choose another day.'])->withInput();
    }

    if ($request->time < $openTime || $request->time >= $closeTime) {
        return back()->withErrors(['time' => 'We are open 09:00 to 21:00. Please choose a time in working hours.'])->withInput();
    }

    // only 2 services in the same time
    $maxPerTime = config('salon.max_per_time');

    $count = Booking::where('date', $request->date)
        ->where('time', $request->time)
        ->where('status', '!=', 'cancelled')
        ->count();

    if ($count >= $maxPerTime) {
        return back()->withErrors(['time' => 'That time is fully booked. Please choose another time.'])->withInput();
    }

    Booking::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'service' => $request->service,
        'date' => $request->date,
        'time' => $request->time,
    ]);

    return redirect('/book')->with('success', "Booking saved! {$request->service} on {$request->date} at {$request->time}. We will confirm soon.");
})->middleware('throttle:5,1');

// LOGIN - show form
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// LOGIN - check password
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
// LOGOUT
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/booked-times', function (Request $request) {
    return Booking::where('service', $request->service)
        ->where('date', $request->date)
        ->where('status', '!=', 'cancelled')
        ->when($request->exclude, function ($query, $exclude) {
            $query->where('id', '!=', $exclude);
        })
        ->pluck('time');
});

// Bookings - ONLY if logged in
Route::get('/bookings', function () {
    $search = request('search');
    $filter = request('filter');
    $status = request('status');

    $bookings = Booking::when($search, function ($query, $search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
        })
        ->when($filter == 'today', function ($query) {
            $query->where('date', date('Y-m-d'));
        })
        ->when($filter == 'tomorrow', function ($query) {
            $query->where('date', date('Y-m-d', strtotime('+1 day')));
        })
        ->when($filter == 'upcoming', function ($query) {
            $query->where('date', '>=', date('Y-m-d'));
        })
        ->when($filter == 'past', function ($query) {
            $query->where('date', '<', date('Y-m-d'));
        })
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->orderBy('date', 'asc')
        ->orderBy('time', 'asc')
        ->get();

    $counts = [
        'all' => Booking::count(),
        'today' => Booking::where('date', date('Y-m-d'))->count(),
        'tomorrow' => Booking::where('date', date('Y-m-d', strtotime('+1 day')))->count(),
        'upcoming' => Booking::where('date', '>=', date('Y-m-d'))->count(),
        'past' => Booking::where('date', '<', date('Y-m-d'))->count(),
    ];

    return view('bookings', ['bookings' => $bookings, 'search' => $search, 'filter' => $filter, 'status' => $status, 'counts' => $counts]);
})->middleware('auth');

// Show edit form
Route::get('/bookings/{booking}/edit', function (Booking $booking) {
    return view('edit-booking', ['booking' => $booking]);
})->middleware('auth');

// Save edit
Route::put('/bookings/{booking}', function (Request $request, Booking $booking) {
    $request->validate([
        'name' => 'required|min:2',
        'phone' => 'required|min:8',
        'service' => 'required|in:Haircut,Manicure,Facial',
        'date' => 'required|date|after_or_equal:today',
        'time' => 'required|date_format:H:i',
    ], [
        'time.required' => 'Please choose a future time.',
    ]);

    if (\Carbon\Carbon::parse($request->date . ' ' . $request->time)->lte(now())) {
        return back()->withErrors(['time' => 'That time has already passed. Please choose another time.'])->withInput();
    }

    $openTime = config('salon.open_time');
    $closeTime = config('salon.close_time');
    $closedDay = config('salon.closed_day');

    if (\Carbon\Carbon::parse($request->date)->dayOfWeek == $closedDay) {
        return back()->withErrors(['date' => 'We are closed on Fridays. Please choose another day.'])->withInput();
    }

    if ($request->time < $openTime || $request->time >= $closeTime) {
        return back()->withErrors(['time' => 'We are open 09:00 to 21:00. Please choose a time in working hours.'])->withInput();
    }

    $maxPerTime = config('salon.max_per_time');

    $count = Booking::where('date', $request->date)
        ->where('time', $request->time)
        ->where('status', '!=', 'cancelled')
        ->where('id', '!=', $booking->id)
        ->count();

    if ($booking->status != 'cancelled' && $count >= $maxPerTime) {
        return back()->withErrors(['time' => 'That time is fully booked. Please choose another time.'])->withInput();
    }

    $booking->update([
        'name' => $request->name,
        'phone' => $request->phone,
        'service' => $request->service,
        'date' => $request->date,
        'time' => $request->time,
    ]);
    return redirect('/bookings')->with('success', 'Booking updated!');
})->middleware('auth');

// Change status
Route::post('/bookings/{booking}/status', function (Request $request, Booking $booking) {
    $booking->update(['status' => $request->status]);
    return redirect('/bookings')->with('success', 'Booking ' . $request->status . '!');
})->middleware('auth');

// Delete - ONLY if logged in
Route::delete('/bookings/{id}', function ($id) {
    Booking::findOrFail($id)->delete();
    return redirect('/bookings')->with('success', 'Booking deleted!');
})->middleware('auth');

// Dashboard
Route::get('/dashboard', function () {
    $total = \App\Models\Booking::count();
    $today = \App\Models\Booking::where('date', date('Y-m-d'))->count();
    $pending = \App\Models\Booking::where('status', 'pending')->count();
    $confirmed = \App\Models\Booking::where('status', 'confirmed')->count();
    $cancelled = \App\Models\Booking::where('status', 'cancelled')->count();
    $haircut = \App\Models\Booking::where('service', 'Haircut')->where('status', '!=', 'cancelled')->count();
    $manicure = \App\Models\Booking::where('service', 'Manicure')->where('status', '!=', 'cancelled')->count();
    $facial = \App\Models\Booking::where('service', 'Facial')->where('status', '!=', 'cancelled')->count();
    $revenue = ($haircut * 1000) + ($manicure * 1500) + ($facial * 2500);

    $upcoming = \App\Models\Booking::where('date', '>=', date('Y-m-d'))
        ->where('status', '!=', 'cancelled')
        ->orderBy('date')
        ->orderBy('time')
        ->take(5)
        ->get();

    return view('dashboard', compact('total', 'today', 'pending', 'confirmed', 'cancelled', 'haircut', 'manicure', 'facial', 'revenue', 'upcoming'));
})->middleware('auth');