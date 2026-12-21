
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        body {
            margin: 0; min-height: 100vh; display: grid;
            place-items: center; background: #f4f5f7;
            font-family: Arial, sans-serif;
        }
        .card {
            background: white; width: min(420px, 92%);
            padding: 32px; border-radius: 14px;
        }
        input {
            width: 100%; padding: 12px; margin: 12px 0;
            border: 1px solid #ddd; border-radius: 7px;
        }
        button {
            width: 100%; padding: 13px; background: #202b25;
            color: white; border: 0; border-radius: 7px;
        }
        .error { color: #b42318; }
        .success { color: #18794e; }
    </style>
</head>
<body>
<div class="card">
    <h2>Forgot Password?</h2>
    <p>Enter your registered email address. We'll send you a reset link.</p>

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

    <form method="POST" action="{{ route('chef.password.email') }}">
        @csrf
        <input type="email" name="email" placeholder="Email address"
               value="{{ old('email') }}" required>
        <button type="submit">Send Reset Link</button>
    </form>

    <p><a href="{{ route('chef.login') }}">Back to Login</a></p>
</div>
</body>
</html>
