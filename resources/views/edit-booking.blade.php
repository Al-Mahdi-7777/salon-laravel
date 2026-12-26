<h1>Edit Booking ✏️</h1>

@if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="/bookings/{{ $booking->id }}">
    @csrf
    @method('PUT')

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ old('name', $booking->name) }}" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" value="{{ old('phone', $booking->phone) }}" required><br><br>

    <label>Service:</label><br>
    <select name="service" required>
    <option value="Haircut" {{ old('service', $booking->service) == 'Haircut' ? 'selected' : '' }}>Haircut</option>
    <option value="Manicure" {{ old('service', $booking->service) == 'Manicure' ? 'selected' : '' }}>Manicure</option>
    <option value="Facial" {{ old('service', $booking->service) == 'Facial' ? 'selected' : '' }}>Facial</option>
    </select><br><br>

    <label>Date:</label><br>
    <input type="date" name="date" value="{{ old('date', $booking->date) }}" required><br><br>

    <label>Time:</label><br>
    <input type="time" name="time" value="{{ old('time', $booking->time ? substr($booking->time, 0, 5) : '') }}" required><br><br>

    <button type="submit">Save Changes</button>
</form>

<br><a href="/bookings">Cancel</a>