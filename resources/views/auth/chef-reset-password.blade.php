
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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
            width: 100%; padding: 12px; margin: 10px 0;
            border: 1px solid #ddd; border-radius: 7px;
        }
        button {
            width: 100%; padding: 13px; background: #202b25;
            color: white; border: 0; border-radius: 7px;
        }
        .error { color: #b42318; }
    </style>
</head>
<body>
<div class="card">
    <h2>Set a New Password</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('chef.password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ $email }}" required>

        <label>New Password</label>
        <input type="password" name="password" required>

        <label>Confirm New Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Reset Password</button>
    </form>
</div>
</body>
</html>
