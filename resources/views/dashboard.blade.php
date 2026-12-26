<h1>Dashboard 📊</h1>
<p>Welcome, {{ auth()->user()->name }}</p>

<h2>Total Bookings: {{ $total }}</h2>
<h2>Today's Bookings: {{ $today }}</h2>
<h3>By Status:</h3>
<p>⏳ Pending: {{ $pending }}</p>
<p>✅ Confirmed: {{ $confirmed }}</p>
<p>🚫 Cancelled: {{ $cancelled }}</p>
<h3>By Service:</h3>
<p>💇 Haircut: {{ $haircut }}</p>
<p>💅 Manicure: {{ $manicure }}</p>
<p>✨ Facial: {{ $facial }}</p>

<h2>💰 Estimated Revenue: {{ number_format($revenue) }} Lek</h2>
<br>
<a href="/bookings">See All Bookings</a> |
<a href="/">Home</a>

<br><br>
<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>