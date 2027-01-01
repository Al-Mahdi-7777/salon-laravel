<style>
body { font-family: Arial, sans-serif; background:#f4f4f5; margin:0; padding:24px; }
a { color:#111; }
label { display:block; font-weight:bold; margin:16px 0 6px; }
input, select { width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; font-size:15px; box-sizing:border-box; background:white; }
</style>

<div style="max-width:520px; margin:40px auto; background:white; padding:32px; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.08);">
    <h1 style="margin:0; text-align:center;">Edit Booking ✏️</h1>

    @if ($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-top:16px;">
            @foreach ($errors->all() as $error)
                <p style="margin:4px 0;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/bookings/{{ $booking->id }}">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $booking->name) }}" required>

        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $booking->phone) }}" required>

        <label>Service</label>
        <select name="service" id="service" required>
            <option value="Haircut" {{ old('service', $booking->service) == 'Haircut' ? 'selected' : '' }}>💇 Haircut</option>
            <option value="Manicure" {{ old('service', $booking->service) == 'Manicure' ? 'selected' : '' }}>💅 Manicure</option>
            <option value="Facial" {{ old('service', $booking->service) == 'Facial' ? 'selected' : '' }}>✨ Facial</option>
        </select>

        <label>Date</label>
        <input type="date" name="date" id="date" value="{{ old('date', $booking->date) }}" min="{{ date('Y-m-d') }}" required>

        <label>Time</label>
        <select name="time" id="time" required>
                        @foreach(['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00'] as $t)
                <option value="{{ $t }}" {{ old('time', substr($booking->time,0,5)) == $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>

        <div style="display:flex; gap:10px; margin-top:24px;">
            <button type="submit" style="flex:1; background:#111; color:white; border:none; padding:14px; border-radius:10px; font-size:16px; font-weight:bold; cursor:pointer;">Save Changes</button>
            <a href="/bookings" style="flex:1; text-align:center; background:#f4f4f5; padding:14px; border-radius:10px; text-decoration:none; font-weight:bold;">Cancel</a>
        </div>
    </form>
</div>

<script>
const service = document.getElementById('service');
const date = document.getElementById('date');
const time = document.getElementById('time');

async function checkTimes() {
    if (!date.value) return;
    const res = await fetch(`/booked-times?service=${service.value}&date=${date.value}&exclude={{ $booking->id }}`);
    const booked = await res.json();

    const now = new Date();
    const today = now.toLocaleDateString('en-CA');
    const currentTime = now.toTimeString().slice(0, 5);

    for (let option of time.options) {
        const isBooked = booked.includes(option.value);
        const isPast = date.value === today && option.value <= currentTime;

        option.disabled = isBooked || isPast;
        option.text = option.value + (isBooked ? ' (booked)' : isPast ? ' (past)' : '');
    }
}

service.addEventListener('change', checkTimes);
date.addEventListener('change', checkTimes);
checkTimes();
</script>