<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — SAA Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
                <div style="font-size:20px;font-weight:700">Reset Password</div>
                <div class="logo-box">CUBE<br>WORKS<br>SAA</div>
            </div>

            @if($errors->any())
            <div style="margin-bottom:14px;color:#b00;font-size:13px;font-family:sans-serif;background:#fdf0f0;padding:6px;border:1px solid #b00;">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div style="margin-bottom:10px">
                    <div style="font-size:14px;margin-bottom:3px">Email Address</div>
                    <input name="email" class="finput" style="width:100%" placeholder="name@firm.com" value="{{ old('email', $email) }}" required readonly style="background:#eee">
                </div>
                
                <div style="margin-bottom:10px">
                    <div style="font-size:14px;margin-bottom:3px">New Password</div>
                    <input name="password" class="finput" style="width:100%" type="password" required autofocus>
                </div>

                <div style="margin-bottom:14px">
                    <div style="font-size:14px;margin-bottom:3px">Confirm Password</div>
                    <input name="password_confirmation" class="finput" style="width:100%" type="password" required>
                </div>
                
                <div style="display:flex;justify-content:flex-end">
                    <button type="submit" class="btn">Update Password</button>
                </div>
            </form>

        </div>
    </div>
</body>
</html>
