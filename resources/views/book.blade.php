@if(session('success'))
  <p style="color: green;">{{ session('success') }}</p>
@endif

<h1>Book Appointment 📅</h1>

@if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="/book">
  @csrf
  <p>Name: <input type="text" name="name" value="{{ old('name') }}" required></p>
  <p>Phone: <input type="text" name="phone" value="{{ old('phone') }}" required></p>
    <p>Service:
    <select name="service" id="service">
      <option value="Haircut" {{ old('service', $selected) == 'Haircut' ? 'selected' : '' }}>Haircut</option>
      <option value="Manicure" {{ old('service', $selected) == 'Manicure' ? 'selected' : '' }}>Manicure</option>
      <option value="Facial" {{ old('service', $selected) == 'Facial' ? 'selected' : '' }}>Facial</option>
    </select>
  </p>
  <p>Date: <input type="date" name="date" id="date" value="{{ old('date') }}" required></p>
  <p>Time:
    <select name="time" id="time" required>
      @foreach(['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00'] as $t)
        <option value="{{ $t }}" {{ old('time') == $t ? 'selected' : '' }}>{{ $t }}</option>
      @endforeach
    </select>
  </p>
  <button type="submit">Book Now</button>
</form>
<a href="/">Back Home</a>

<script>
const service = document.getElementById('service');
const date = document.getElementById('date');
const time = document.getElementById('time');

async function checkTimes() {
    if (!date.value) return;
    const res = await fetch(`/booked-times?service=${service.value}&date=${date.value}`);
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