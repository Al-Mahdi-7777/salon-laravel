<h1>All Bookings 📋</h1>
<form method="POST" action="/logout" style="text-align: right;">
    @csrf
    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Logout</button>
</form>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<ul>
  @foreach ($bookings as $b)
    <li>
        {{ $b->name }} ({{ $b->phone }}) - {{ $b->service }} on {{ $b->date }}
        <form method="POST" action="/bookings/{{ $b->id }}" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background: none; border: none; color: red; cursor: pointer;">Delete ❌</button>
        </form>
    </li>
  @endforeach
</ul>
<a href="/">Back Home</a>