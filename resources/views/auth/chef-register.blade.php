
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Sign Up</title>

    <style>
        * { box-sizing: border-box; }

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

        h2 { margin-top: 0; }

        label {
            display: block;
            margin: 16px 0 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: auto;
            margin: 0;
            padding: 4px;
            background: transparent;
            color: #555;
            border: none;
            font-size: 19px;
            cursor: pointer;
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
        }

        a { color: #28734b; }

        .error {
            color: #b42318;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="card">

    <h2>Create Chef Account</h2>
    <p>Register to access the kitchen inventory.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('chef.register.submit') }}">
        @csrf

        <label>Full Name</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <label>Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                name="password"
                id="registerPassword"
                required
            >

            <button
                type="button"
                class="toggle-password"
                onclick="togglePassword('registerPassword', this)"
                aria-label="Show password"
            >👁</button>
        </div>

        <label>Confirm Password</label>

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
            Create Account
        </button>
    </form>

    <p>
        Already registered? <a href="{{ route('chef.login') }}">Login</a>
    </p>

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
