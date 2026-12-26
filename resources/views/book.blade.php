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
    <select name="service">
      <option value="Haircut" {{ old('service', $selected) == 'Haircut' ? 'selected' : '' }}>Haircut</option>
      <option value="Manicure" {{ old('service', $selected) == 'Manicure' ? 'selected' : '' }}>Manicure</option>
      <option value="Facial" {{ old('service', $selected) == 'Facial' ? 'selected' : '' }}>Facial</option>
    </select>
  </p>
  <p>Date: <input type="date" name="date" value="{{ old('date') }}" required></p>
  <p>Time: <input type="time" name="time" value="{{ old('time') }}" required></p>
  <button type="submit">Book Now</button>
</form>
<a href="/">Back Home</a>