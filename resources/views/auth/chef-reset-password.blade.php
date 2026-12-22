
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f4f5f7;
            font-family: Arial, sans-serif;
        }

        .card {
            background: white;
            width: min(420px, 92%);
            padding: 32px;
            border-radius: 14px;
            box-shadow: 0 8px 30px #00000012;
        }

        label {
            display: block;
            margin: 16px 0 7px;
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            width: 100%;
            padding: 12px 45px 12px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 4px;
            width: auto;
            color: #555;
            cursor: pointer;
            font-size: 19px;
        }

        .submit-btn {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            background: #202b25;
            color: white;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .error {
            color: #b42318;
        }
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
        <input
            type="email"
            name="email"
            value="{{ $email }}"
            required
        >

        <label>New Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                name="password"
                id="newPassword"
                required
            >

            <button
                type="button"
                class="toggle-password"
                onclick="togglePassword('newPassword', this)"
                aria-label="Show password"
            >👁</button>
        </div>

        <label>Confirm New Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                name="password_confirmation"
                id="confirmPassword"
                required
            >

            <button
                type="button"
                class="toggle-password"
                onclick="togglePassword('confirmPassword', this)"
                aria-label="Show password"
            >👁</button>
        </div>

        <button type="submit" class="submit-btn">
            Reset Password
        </button>

    </form>
</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = '🙈';
            button.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            button.textContent = '👁';
            button.setAttribute('aria-label', 'Show password');
        }
    }
</script>

</body>
</html>
