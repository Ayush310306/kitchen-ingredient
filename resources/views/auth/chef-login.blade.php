
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Login</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid;
            place-items: center; background: #f4f5f7;
            font-family: Arial, sans-serif;
        }
        .card {
            background: white; width: min(420px, 92%);
            padding: 32px; border-radius: 14px;
            box-shadow: 0 8px 30px #00000012;
        }
        h2 { margin-top: 0; }
        label { display: block; margin: 16px 0 7px; }
        input {
            width: 100%; padding: 12px; border: 1px solid #ddd;
            border-radius: 7px; font-size: 15px;
        }
        button {
            width: 100%; margin-top: 22px; padding: 13px;
            background: #202b25; color: white; border: 0;
            border-radius: 7px; cursor: pointer;
        }
        a { color: #28734b; }
        .error { color: #b42318; }
        .success { color: #18794e; }
    </style>
</head>
<body>
<div class="card">
    <h2>Chef Login</h2>
    <p>Login to record ingredient usage.</p>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('chef.login.submit') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <p>
            <label style="display:inline;">
                <input type="checkbox" name="remember" value="1" style="width:auto;">
                Remember me
            </label>
        </p>

        <button type="submit">Login</button>
    </form>

    <p><a href="{{ route('chef.password.request') }}">Forgot Password?</a></p>
    <p>New chef? <a href="{{ route('chef.register') }}">Create an account</a></p>
</div>
</body>
</html>
