<style>
body { font-family: Arial, sans-serif; background:#f4f4f5; margin:0; padding:24px; }
a { color:#111; }
</style>

<div style="max-width:700px; margin:60px auto; background:white; padding:48px 32px; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.08); text-align:center;">
    <h1 style="font-size:42px; margin:0;">Welcome to My Salon 💇‍♀️</h1>
    <p style="color:#666; font-size:18px; margin:14px 0 32px;">Book your appointment easily!</p>

    <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
        <a href="/book" style="background:#111; color:white; padding:14px 24px; border-radius:10px; text-decoration:none; font-weight:bold;">Book Appointment 📅</a>
        <a href="/services" style="background:white; border:2px solid #111; padding:12px 24px; border-radius:10px; text-decoration:none; font-weight:bold;">See Services</a>
    </div>

    <div style="margin-top:36px; padding-top:24px; border-top:1px solid #eee; display:flex; gap:8px; justify-content:center; align-items:center; flex-wrap:wrap;">
        @auth
            <a href="/bookings" style="background:#f4f4f5; padding:8px 14px; border-radius:8px; text-decoration:none;">Bookings</a>
            <a href="/dashboard" style="background:#f4f4f5; padding:8px 14px; border-radius:8px; text-decoration:none;">📊 Dashboard</a>
            <form method="POST" action="/logout" style="margin:0;">
                @csrf
                <button type="submit" style="background:#dc2626; color:white; border:none; padding:8px 14px; border-radius:8px; cursor:pointer;">Logout</button>
            </form>
        @endauth

        @guest
            <a href="/login" style="color:#666; text-decoration:none;">Admin Login</a>
        @endguest
    </div>
</div>