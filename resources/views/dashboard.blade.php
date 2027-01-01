<style>
body { font-family: Arial, sans-serif; background: #f4f4f5; max-width: 1100px; margin: 0 auto; padding: 24px; }
a { color: #111; }
</style>

<div style="display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 style="margin:0;">Dashboard 📊</h1>
        <p style="color:#666; margin:6px 0 0;">Welcome, {{ auth()->user()->name }}</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="/bookings" style="background:#111; color:white; padding:8px 14px; border-radius:8px; text-decoration:none;">See All Bookings</a>
        <a href="/" style="background:white; padding:8px 14px; border-radius:8px; text-decoration:none; box-shadow:0 2px 6px rgba(0,0,0,0.08);">Home</a>
        <form method="POST" action="/logout" style="margin:0;">
            @csrf
            <button type="submit" style="background:#dc2626; color:white; border:none; padding:8px 14px; border-radius:8px; cursor:pointer;">Logout</button>
        </form>
    </div>
</div>

<div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin:24px 0;">
    <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        <p style="color:#666; margin:0;">Total Bookings</p>
        <h2 style="font-size:36px; margin:8px 0 0;">{{ $total }}</h2>
    </div>
    <div style="background:#fff3cd; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); border:2px solid #ffc107;">
        <p style="color:#666; margin:0;">⭐ Today's Bookings</p>
        <h2 style="font-size:36px; margin:8px 0 0;">{{ $today }}</h2>
    </div>
    <div style="background:#111; color:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        <p style="color:#ccc; margin:0;">💰 Estimated Revenue</p>
        <h2 style="font-size:32px; margin:8px 0 0;">{{ number_format($revenue) }} Lek</h2>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
    <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        <h3 style="margin-top:0;">By Status</h3>
        <p>⏳ Pending: <b>{{ $pending }}</b></p>
        <p>✅ Confirmed: <b>{{ $confirmed }}</b></p>
        <p>🚫 Cancelled: <b>{{ $cancelled }}</b></p>
    </div>
    <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
        <h3 style="margin-top:0;">By Service</h3>
        <p>💇 Haircut: <b>{{ $haircut }}</b></p>
        <p>💅 Manicure: <b>{{ $manicure }}</b></p>
        <p>✨ Facial: <b>{{ $facial }}</b></p>
    </div>
</div>

<div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); margin-top:16px;">
    <h3 style="margin-top:0;">📅 Upcoming Bookings</h3>

    @forelse($upcoming as $booking)
        <p style="display:flex; justify-content:space-between; border-bottom:1px solid #eee; padding-bottom:8px;">
            <span>{{ $booking->name }} - {{ $booking->service }}</span>
            <span>{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }} {{ substr($booking->time, 0, 5) }} ({{ $booking->status }})</span>
        </p>
    @empty
        <p>No upcoming bookings.</p>
    @endforelse
</div>