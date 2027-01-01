<style>
    body { font-family: Arial, sans-serif; background: #f4f4f5; max-width: 1100px; margin: 0 auto; padding: 24px; }
    a { color: #111; }
</style>

<div style="display:flex; justify-content:space-between; align-items:center;">
    <h1 style="margin:0;">All Bookings 📋</h1>
    <div style="display:flex; gap:8px; align-items:center;">
        <a href="/dashboard" style="background:white; padding:8px 14px; border-radius:8px; text-decoration:none; box-shadow:0 2px 6px rgba(0,0,0,0.08);">📊 Dashboard</a>
        <a href="/" style="background:white; padding:8px 14px; border-radius:8px; text-decoration:none; box-shadow:0 2px 6px rgba(0,0,0,0.08);">Home</a>
        <form method="POST" action="/logout" style="margin:0;">
            @csrf
            <button type="submit" style="background:#dc2626; color:white; border:none; padding:8px 14px; border-radius:8px; cursor:pointer;">Logout</button>
        </form>
    </div>
</div>

<form method="GET" action="/bookings" style="display:flex; gap:8px; margin:20px 0;">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name or phone..." style="flex:1; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-size:15px;">
    <button type="submit" style="background:#111; color:white; border:none; padding:10px 16px; border-radius:8px; cursor:pointer;">Search 🔍</button>
    <a href="/bookings" style="background:white; padding:10px 14px; border-radius:8px; text-decoration:none;">Clear</a>
</form>

<div style="display:flex; gap:8px; flex-wrap:wrap; margin:10px 0;">
    <a href="/bookings" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:{{ !$filter ? '#111' : 'white' }}; color:{{ !$filter ? 'white' : '#111' }};">All ({{ $counts['all'] }})</a>
    <a href="/bookings?filter=today" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:{{ $filter == 'today' ? '#ffc107' : 'white' }}; color:#111;">Today ({{ $counts['today'] }})</a>
    <a href="/bookings?filter=tomorrow" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:{{ $filter == 'tomorrow' ? '#0d6efd' : 'white' }}; color:{{ $filter == 'tomorrow' ? 'white' : '#111' }};">Tomorrow 🔜 ({{ $counts['tomorrow'] }})</a>
    <a href="/bookings?filter=upcoming" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:{{ $filter == 'upcoming' ? '#16a34a' : 'white' }}; color:{{ $filter == 'upcoming' ? 'white' : '#111' }};">Upcoming ({{ $counts['upcoming'] }})</a>
    <a href="/bookings?filter=past" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:{{ $filter == 'past' ? '#6b7280' : 'white' }}; color:{{ $filter == 'past' ? 'white' : '#111' }};">Past ({{ $counts['past'] }})</a>
</div>

<div style="display:flex; gap:8px; flex-wrap:wrap; margin:10px 0 20px;">
    <a href="/bookings?status=pending" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:white;">Pending ⏳</a>
    <a href="/bookings?status=confirmed" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:white;">Confirmed ✅</a>
    <a href="/bookings?status=cancelled" style="padding:7px 14px; border-radius:20px; text-decoration:none; background:white;">Cancelled 🚫</a>
</div>

@if(session('success'))
    <p style="background:#d1e7dd; color:#14532d; padding:12px; border-radius:8px;">✅ {{ session('success') }}</p>
@endif

<p>Showing <b>{{ $bookings->count() }}</b> booking(s)</p>

@if($bookings->isEmpty())
    <p style="background:#f8d7da; padding:12px; border-radius:8px;">😢 No bookings found. Try another search.</p>
@endif
<ul style="list-style:none; padding:0; margin:0;">
  @foreach ($bookings as $b)
    <li style="padding:14px; margin:10px 0; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); display:flex; justify-content:space-between; align-items:center; background:white; @if($b->date < date('Y-m-d')) background:#eee; opacity:0.6; @elseif($b->date == date('Y-m-d')) background:#fff3cd; border:2px solid #ffc107; @elseif($b->date == date('Y-m-d', strtotime('+1 day'))) background:#cfe2ff; border:2px solid #0d6efd; @endif">
        @if($b->date < date('Y-m-d')) <b>⏪ PAST</b>
        @elseif($b->date == date('Y-m-d')) <b>⭐ TODAY</b>
        @elseif($b->date == date('Y-m-d', strtotime('+1 day'))) <b>🔜 TOMORROW</b>
        @endif
        {{ $b->name }} ({{ $b->phone }})
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $b->phone) }}?text={{ urlencode('Hello ' . $b->name . ', your ' . $b->service . ' booking on ' . $b->date . ' at ' . ($b->time ? substr($b->time, 0, 5) : '--:--') . ' is ' . $b->status . '.') }}" target="_blank" style="background:#25D366; color:white; padding:2px 8px; border-radius:10px; text-decoration:none; font-size:12px;">💬 WhatsApp</a>
        - {{ $b->service }} on {{ \Carbon\Carbon::parse($b->date)->format('d/m/Y') }} at {{ $b->time ? substr($b->time, 0, 5) : '--:--' }} - 
        <span style="background:{{ $b->status == 'confirmed' ? '#dcfce7' : ($b->status == 'cancelled' ? '#fee2e2' : '#fef3c7') }}; color:{{ $b->status == 'confirmed' ? '#166534' : ($b->status == 'cancelled' ? '#991b1b' : '#92400e') }}; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold;">{{ $b->status }}</span>
        <div style="display:flex; gap:6px; align-items:center;">
            <a href="/bookings/{{ $b->id }}/edit" style="background:#111; color:white; padding:6px 10px; border-radius:8px; text-decoration:none; font-size:13px;">Edit ✏️</a>

            <form method="POST" action="/bookings/{{ $b->id }}/status" style="display:inline; margin:0;">
                @csrf
                <input type="hidden" name="status" value="confirmed">
                <button type="submit" style="background:#16a34a; color:white; border:none; padding:6px 10px; border-radius:8px; cursor:pointer; font-size:13px;">Confirm ✅</button>
            </form>

            <form method="POST" action="/bookings/{{ $b->id }}/status" style="display:inline; margin:0;">
                @csrf
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" style="background:#f59e0b; color:white; border:none; padding:6px 10px; border-radius:8px; cursor:pointer; font-size:13px;">Cancel 🚫</button>
            </form>

            <form method="POST" action="/bookings/{{ $b->id }}" style="display:inline; margin:0;" onsubmit="return confirm('Delete booking for {{ $b->name }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="background:#dc2626; color:white; border:none; padding:6px 10px; border-radius:8px; cursor:pointer; font-size:13px;">Delete ❌</button>
            </form>
        </div>
    </li>
  @endforeach
</ul>

<a href="/">Back Home</a>