<style>
body { font-family: Arial, sans-serif; background:#f4f4f5; margin:0; padding:24px; }
a { color:#111; }
</style>

<div style="max-width:900px; margin:40px auto; text-align:center;">
    <h1 style="font-size:40px; margin:0;">Our Services 💅</h1>
    <p style="color:#666; font-size:17px;">Choose a service and book in seconds</p>

    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin:32px 0;">
        @foreach ($services as $service)
            <div style="background:white; padding:32px 20px; border-radius:16px; box-shadow:0 4px 16px rgba(0,0,0,0.08);">
                <div style="font-size:44px;">
                    @if($service['name'] == 'Haircut') 💇
                    @elseif($service['name'] == 'Manicure') 💅
                    @else ✨
                    @endif
                </div>
                <h2 style="margin:14px 0 6px;">{{ $service['name'] }}</h2>
                <p style="color:#666; font-size:20px; font-weight:bold; margin:0 0 20px;">{{ number_format($service['price']) }} Lek</p>
                <a href="/book?service={{ $service['name'] }}" style="display:inline-block; background:#111; color:white; padding:11px 20px; border-radius:9px; text-decoration:none; font-weight:bold;">Book this</a>
            </div>
        @endforeach
    </div>

    <a href="/" style="color:#666; text-decoration:none;">← Back Home</a>
</div>