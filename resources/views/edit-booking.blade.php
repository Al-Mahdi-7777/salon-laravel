<h1>Edit Booking ✏️</h1>

<form method="POST" action="/bookings/{{ $booking->id }}">
    @csrf
    @method('PUT')

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ $booking->name }}" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" value="{{ $booking->phone }}" required><br><br>

    <label>Service:</label><br>
    <select name="service" required>
    <option value="Haircut" {{ $booking->service == 'Haircut' ? 'selected' : '' }}>Haircut</option>
    <option value="Manicure" {{ $booking->service == 'Manicure' ? 'selected' : '' }}>Manicure</option>
    <option value="Facial" {{ $booking->service == 'Facial' ? 'selected' : '' }}>Facial</option>
    </select><br><br>

    <label>Date:</label><br>
    <input type="date" name="date" value="{{ $booking->date }}" required><br><br>

    <button type="submit">Save Changes</button>
</form>

<br><a href="/bookings">Cancel</a>