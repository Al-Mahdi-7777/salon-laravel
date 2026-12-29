<!DOCTYPE html>
<html>
<head>
    <title>Login - Salon</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f5; display:flex; justify-content:center; padding:80px 24px; margin:0; }
        .box { background:white; padding:36px 32px; border-radius:16px; width:100%; max-width:400px; box-shadow:0 4px 20px rgba(0,0,0,0.08); box-sizing:border-box; }
        label { display:block; font-weight:bold; margin:16px 0 6px; }
        input { width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; font-size:15px; box-sizing:border-box; }
        button { width:100%; padding:14px; background:#111; color:white; border:none; border-radius:10px; font-size:16px; font-weight:bold; cursor:pointer; margin-top:24px; }
        .error { background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; font-size:14px; }
        a { color:#666; font-size:14px; text-decoration:none; }
    </style>
</head>
<body>
    <div class="box">
        <h1 style="margin:0; text-align:center;">Login 🔐</h1>
        <p style="color:#666; text-align:center;">Admin only, to see bookings</p>

        @if($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="/login">
            @csrf
            <label>Email</label>
            <input type="email" name="email" placeholder="Email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>

        <p style="text-align:center; margin-top:20px;"><a href="/">← Back to Home</a></p>
    </div>
</body>
</html>