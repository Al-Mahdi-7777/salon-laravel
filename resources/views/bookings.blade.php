<h1>All Bookings 📋</h1>

<a href="/dashboard">📊 Dashboard</a> |
<a href="/">Home</a>
<br><br>

<form method="GET" action="/bookings" style="display: inline;">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name or phone...">
    <button type="submit">Search 🔍</button>
    <a href="/bookings">Clear</a>
</form>

<form method="POST" action="/logout" style="display: inline;">
    @csrf
    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Logout</button>
</form>

<br><br>
<a href="/bookings" style="{{ !$filter ? 'font-weight:bold; background:#ddd; padding:2px 8px; border-radius:10px;' : '' }}">All ({{ $counts['all'] }})</a> |
<a href="/bookings?filter=today" style="{{ $filter == 'today' ? 'font-weight:bold; background:#fff3cd; padding:2px 8px; border-radius:10px;' : '' }}">Today ({{ $counts['today'] }})</a> |
<a href="/bookings?filter=tomorrow" style="{{ $filter == 'tomorrow' ? 'font-weight:bold; background:#cfe2ff; padding:2px 8px; border-radius:10px;' : '' }}">Tomorrow 🔜 ({{ $counts['tomorrow'] }})</a> |
<a href="/bookings?filter=upcoming" style="{{ $filter == 'upcoming' ? 'font-weight:bold; background:#d1e7dd; padding:2px 8px; border-radius:10px;' : '' }}">Upcoming ({{ $counts['upcoming'] }})</a> | 
<a href="/bookings?filter=past" style="{{ $filter == 'past' ? 'font-weight:bold; background:#e2e3e5; padding:2px 8px; border-radius:10px;' : '' }}">Past ({{ $counts['past'] }})</a>
<br>
<br>
<a href="/bookings?status=pending">Pending ⏳</a> |
<a href="/bookings?status=confirmed">Confirmed ✅</a> |
<a href="/bookings?status=cancelled">Cancelled 🚫</a>
<br>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<p>Showing <b>{{ $bookings->count() }}</b> booking(s)</p>

@if($bookings->isEmpty())
    <p style="background: #f8d7da; padding: 10px; border-radius: 6px;">😢 No bookings found. Try another search.</p>
@endif

<ul>
  @foreach ($bookings as $b)
    <li style="padding: 8px; margin: 4px 0; border-radius: 6px; @if($b->date < date('Y-m-d')) background: #eee; opacity: 0.6; @elseif($b->date == date('Y-m-d')) background: #fff3cd; border: 1px solid #ffc107; @elseif($b->date == date('Y-m-d', strtotime('+1 day'))) background: #cfe2ff; border: 1px solid #0d6efd; @endif">
        @if($b->date < date('Y-m-d')) <b>⏪ PAST</b>
        @elseif($b->date == date('Y-m-d')) <b>⭐ TODAY</b>
        @elseif($b->date == date('Y-m-d', strtotime('+1 day'))) <b>🔜 TOMORROW</b>
        @endif
        {{ $b->name }} ({{ $b->phone }})
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $b->phone) }}?text={{ urlencode('Hello ' . $b->name . ', your ' . $b->service . ' booking on ' . $b->date . ' at ' . ($b->time ? substr($b->time, 0, 5) : '--:--') . ' is ' . $b->status . '.') }}" target="_blank" style="background:#25D366; color:white; padding:2px 8px; border-radius:10px; text-decoration:none; font-size:12px;">💬 WhatsApp</a>
        - {{ $b->service }} on {{ $b->date }} at {{ $b->time ? substr($b->time, 0, 5) : '--:--' }} - 
        <span style="color: {{ $b->status == 'confirmed' ? 'green' : ($b->status == 'cancelled' ? 'red' : 'orange') }}; font-weight: bold;">[{{ $b->status }}]</span>
        <a href="/bookings/{{ $b->id }}/edit">Edit ✏️</a>
        <form method="POST" action="/bookings/{{ $b->id }}/status" style="display: inline;">
            @csrf
            <input type="hidden" name="status" value="confirmed">
            <button type="submit">Confirm ✅</button>
        </form>
        <form method="POST" action="/bookings/{{ $b->id }}/status" style="display: inline;">
            @csrf
            <input type="hidden" name="status" value="cancelled">
            <button type="submit">Cancel 🚫</button>
        </form>
        <form method="POST" action="/bookings/{{ $b->id }}" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background: none; border: none; color: red; cursor: pointer;">Delete ❌</button>
        </form>
    </li>
  @endforeach
</ul>

<a href="/">Back Home</a>