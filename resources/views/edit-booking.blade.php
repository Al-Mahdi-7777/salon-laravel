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
    <select name="service" id="service" required>
    <option value="Haircut" {{ old('service', $booking->service) == 'Haircut' ? 'selected' : '' }}>Haircut</option>
    <option value="Manicure" {{ old('service', $booking->service) == 'Manicure' ? 'selected' : '' }}>Manicure</option>
    <option value="Facial" {{ old('service', $booking->service) == 'Facial' ? 'selected' : '' }}>Facial</option>
    </select><br><br>

    <label>Date:</label><br>
    <input type="date" name="date" id="date" value="{{ old('date', $booking->date) }}" required><br><br>

    <label>Time:</label><br>
    <select name="time" id="time" required>
        @foreach(['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00'] as $t)
        <option value="{{ $t }}" {{ old('time', substr($booking->time,0,5)) == $t ? 'selected' : '' }}>{{ $t }}</option>
        @endforeach
    </select><br><br>

    <button type="submit">Save Changes</button>
</form>

<br><a href="/bookings">Cancel</a>

<script>
const service = document.getElementById('service');
const date = document.getElementById('date');
const time = document.getElementById('time');

async function checkTimes() {
    if (!date.value) return;
    const res = await fetch(`/booked-times?service=${service.value}&date=${date.value}&exclude={{ $booking->id }}`);
    const booked = await res.json();

    for (let option of time.options) {
        option.disabled = booked.includes(option.value);
        option.text = option.value + (option.disabled ? ' (booked)' : '');
    }
}

service.addEventListener('change', checkTimes);
date.addEventListener('change', checkTimes);
checkTimes();
</script>