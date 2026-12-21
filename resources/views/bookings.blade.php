<h1>All Bookings 📋</h1>
<ul>
  @foreach ($bookings as $b)
    <li>{{ $b->name }} - {{ $b->service }} on {{ $b->date }} <a href="/bookings/{{ $b->id }}/delete">Delete ❌</a></li>
  @endforeach
</ul>
<a href="/">Back Home</a>