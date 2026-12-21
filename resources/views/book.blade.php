<h1>Book Appointment 📅</h1>
<form method="POST" action="/book">
  @csrf
  <p>Name: <input type="text" name="name" required></p>
  <p>Service:
    <select name="service">
      <option>Haircut</option>
      <option>Manicure</option>
      <option>Facial</option>
    </select>
  </p>
  <p>Date: <input type="date" name="date" required></p>
  <button type="submit">Book Now</button>
</form>
<a href="/">Back Home</a>