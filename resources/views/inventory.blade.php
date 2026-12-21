
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurant Inventory</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, Arial, sans-serif;
            background: #f5f8f5;
            color: #26372c;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e7ede8;
            padding: 17px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 18px;
            font-weight: 750;
            color: #185c35;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: #e7f4e9;
            display: grid;
            place-items: center;
            font-size: 21px;
        }

        .admin-link {
            text-decoration: none;
            color: #38664a;
            border: 1px solid #dce8de;
            border-radius: 9px;
            padding: 10px 15px;
            font-size: 13px;
            font-weight: 650;
        }

        .page-container {
            width: min(760px, 92%);
            margin: 48px auto;
        }

        .hero {
            margin-bottom: 25px;
        }

        .eyebrow {
            color: #23804a;
            font-size: 12px;
            font-weight: 750;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(27px, 5vw, 36px);
            letter-spacing: -1px;
            margin: 10px 0;
            color: #20372a;
        }

        .hero p {
            color: #7a8a7f;
            line-height: 1.7;
            font-size: 14px;
            margin: 0;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: #e9f7ed;
            color: #176438;
            border: 1px solid #ccebd4;
        }

        .error {
            background: #fff0ef;
            color: #a52d27;
            border: 1px solid #f4d0cd;
        }

        .footer {
            text-align: center;
            color: #96a198;
            font-size: 12px;
            padding: 15px 10px 30px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 13px 4%;
            }

            .brand {
                font-size: 15px;
            }

            .admin-link {
                padding: 9px 11px;
                font-size: 12px;
            }

            .page-container {
                margin: 30px auto;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">
            <div class="brand-icon">🥬</div>
            <span>Restaurant Inventory</span>
        </div>

        <a href="{{ route('login') }}" class="admin-link">
            Admin Login →
        </a>
    </nav>

    <main class="page-container">

        <div class="hero">
            <div class="eyebrow">Inventory Management</div>

            <h1>Ingredient Usage Entry</h1>

            <p>
                Record ingredients taken by chefs quickly and accurately.
                Search for an ingredient or scan it using your camera.
            </p>
        </div>

        @if(session('success'))
            <div class="alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <strong>Please check the following:</strong>

                <ul style="margin-bottom:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('partials.usage-form')

    </main>

    <footer class="footer">
        Restaurant Inventory Management System
    </footer>

</body>
</html>