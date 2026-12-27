<h1>Welcome to My Salon 💇‍♀️</h1>
<p>Book your appointment easily!</p>
<a href="/services">See Services</a>
<br><br>
<a href="/book">Book Appointment</a>
<br><br>
@auth
  <a href="/bookings">Bookings</a> |
  <a href="/dashboard">Dashboard</a>
    |
  <form method="POST" action="/logout" style="display:inline">
    @csrf
    <button type="submit">Logout</button>
  </form>
@endauth

@guest
  <a href="/login">Admin Login</a>
@endguest