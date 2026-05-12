<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — SAA Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
                <div style="font-size:20px;font-weight:700">Forgot Password</div>
                <div class="logo-box">CUBE<br>WORKS<br>SAA</div>
            </div>

            <div style="font-size:13px;color:#555;margin-bottom:14px;font-family:sans-serif;">
                Enter your email address and we will send you a link to reset your password.
            </div>

            @if(session('status'))
            <div style="margin-bottom:14px;color:#080;font-size:13px;font-family:sans-serif;background:#e8f5e9;padding:6px;border:1px solid #080;">
                {{ session('status') }}
            </div>
            @endif

            @if($errors->any())
            <div style="margin-bottom:14px;color:#b00;font-size:13px;font-family:sans-serif;background:#fdf0f0;padding:6px;border:1px solid #b00;">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div style="margin-bottom:14px">
                    <div style="font-size:14px;margin-bottom:3px">Email Address</div>
                    <input name="email" class="finput" style="width:100%" placeholder="name@firm.com" value="{{ old('email') }}" required autofocus>
                </div>
                
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <a href="{{ route('login') }}" style="font-size:13px;text-decoration:underline;color:#555;cursor:pointer">← Back to login</a>
                    <button type="submit" class="btn">Send Link</button>
                </div>
            </form>

        </div>
    </div>
</body>
</html>
