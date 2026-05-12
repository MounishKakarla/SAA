<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — SAA Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            
            <div style="display:flex;justify-content:center;align-items:center;margin-bottom:24px;background:#f3f4f6;padding:16px;border-radius:8px;border:1px solid #e5e7eb">
                <img src="{{ asset('images/logo.png') }}" alt="CubeWorks SAA" style="height:48px;width:auto">
            </div>

            @if(session('status'))
            <div style="margin-bottom:14px;color:#080;font-size:14px;font-family:sans-serif;">
                {{ session('status') }}
            </div>
            @endif

            @if($errors->any())
            <div style="margin-bottom:14px;color:#b00;font-size:14px;font-family:sans-serif;">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div style="margin-bottom:10px">
                    <div style="font-size:14px;margin-bottom:3px">Email / Username</div>
                    <input name="email" class="finput" style="width:100%" placeholder="name@firm.com" value="{{ old('email') }}" required autofocus>
                </div>
                
                <div style="margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:3px">
                        <div style="font-size:14px">Password</div>
                    </div>
                    <input name="password" class="finput" style="width:100%" type="password" placeholder="••••••••" required>
                </div>
                
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
                    <label style="font-size:13px;display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <input type="checkbox" name="remember" style="width:12px;height:12px;"> Remember me
                    </label>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center">
                    <a href="{{ route('password.request') }}" style="font-size:13px;text-decoration:underline;color:#555;cursor:pointer">Forgot password?</a>
                    <button type="submit" class="btn">Log in</button>
                </div>
            </form>

        </div>
    </div>
</body>
</html>
