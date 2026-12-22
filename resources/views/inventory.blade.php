
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Inventory | Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, Arial, sans-serif;
            background: #f6f8f5;
            color: #23352a;
        }

        /* NAVBAR */

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e7ece7;
            padding: 15px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 19px;
            font-weight: 800;
            color: #185b36;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #e9f4eb;
            font-size: 22px;
        }

        .brand small {
            display: block;
            font-size: 10px;
            color: #829087;
            font-weight: 600;
            letter-spacing: 1.2px;
            margin-top: 3px;
            text-transform: uppercase;
        }

        /* DESKTOP MENU */

        .desktop-menu {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .chef-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chef-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e8f3e9;
            color: #176b3b;
            font-weight: 800;
        }

        .chef-details small {
            display: block;
            font-size: 11px;
            color: #8a968d;
            margin-bottom: 3px;
        }

        .chef-details strong {
            font-size: 13px;
            color: #304437;
        }

        .logout-button {
            border: 1px solid #e5eae5;
            background: #fff;
            color: #526459;
            padding: 10px 15px;
            border-radius: 9px;
            font-weight: 650;
            font-size: 13px;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #fff1ef;
            color: #b33d34;
            border-color: #f0d1cd;
        }

        /* MOBILE MENU */

        .menu-wrapper {
            display: none;
            position: relative;
        }

        .menu-toggle {
            width: 44px;
            height: 44px;
            border: 1px solid #e3ebe4;
            border-radius: 11px;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            cursor: pointer;
        }

        .menu-toggle span {
            display: block;
            width: 19px;
            height: 2px;
            background: #176b3b;
            border-radius: 5px;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 54px;
            right: 0;
            width: 230px;
            background: white;
            border: 1px solid #e6ece7;
            border-radius: 13px;
            padding: 15px;
            box-shadow: 0 12px 30px rgba(20, 50, 35, .13);
            z-index: 2000;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .dropdown-profile strong {
            display: block;
            font-size: 13px;
            color: #26372c;
        }

        .dropdown-profile small {
            display: block;
            font-size: 11px;
            color: #89968d;
            margin-top: 4px;
        }

        .dropdown-divider {
            height: 1px;
            background: #edf0ed;
            margin: 13px 0;
        }

        .dropdown-logout {
            width: 100%;
            border: 0;
            background: #fff3f1;
            color: #b33d34;
            padding: 12px;
            border-radius: 9px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
        }

        .dropdown-menu form {
            width: 100%;
            margin: 0;
        }

        /* PAGE */

        .page-container {
            width: min(820px, 92%);
            margin: 48px auto;
        }

        .hero {
            margin-bottom: 28px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #23804a;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .eyebrow::before {
            content: "";
            width: 19px;
            height: 2px;
            background: #23804a;
        }

        .hero h1 {
            font-size: clamp(28px, 5vw, 38px);
            letter-spacing: -1.3px;
            margin: 0 0 11px;
            color: #20372a;
        }

        .hero p {
            color: #78877d;
            line-height: 1.8;
            font-size: 14px;
            margin: 0;
            max-width: 570px;
        }

        .alert {
            padding: 15px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .success {
            background: #eaf7ed;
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
            color: #9aa59d;
            font-size: 12px;
            padding: 18px 10px 30px;
        }

        /* MOBILE RESPONSIVENESS */

        @media (max-width: 600px) {
            .navbar {
                padding: 12px 4%;
            }

            .brand {
                font-size: 16px;
                gap: 8px;
                white-space: nowrap;
            }

            .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 19px;
            }

            .brand small {
                display: none;
            }

            .desktop-menu {
                display: none;
            }

            .menu-wrapper {
                display: block;
            }

            .page-container {
                margin: 30px auto;
            }
        }

        @media (max-width: 360px) {
            .brand {
                font-size: 14px;
                gap: 6px;
            }

            .brand-icon {
                width: 33px;
                height: 33px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">

    <!-- BRAND -->
    <div class="brand">
        <div class="brand-icon">🍃</div>
        <div>
            Kitchen Inventory
            <small>Restaurant Management</small>
        </div>
    </div>

    <!-- DESKTOP MENU -->
    <div class="desktop-menu">

        <div class="chef-profile">
            <div class="chef-avatar">
                {{ strtoupper(substr(Auth::guard('chef')->user()->name, 0, 1)) }}
            </div>

            <div class="chef-details">
                <small>Logged in as</small>
                <strong>{{ Auth::guard('chef')->user()->name }}</strong>
            </div>
        </div>

        <form method="POST" action="{{ route('chef.logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>

    </div>

    <!-- MOBILE HAMBURGER -->
    <div class="menu-wrapper">

        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Open menu"
            aria-expanded="false"
            aria-controls="dropdownMenu">

            <span></span>
            <span></span>
            <span></span>

        </button>

        <div class="dropdown-menu" id="dropdownMenu">

            <div class="dropdown-profile">

                <div class="chef-avatar">
                    {{ strtoupper(substr(Auth::guard('chef')->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ Auth::guard('chef')->user()->name }}</strong>
                    <small>Chef Account</small>
                </div>

            </div>

            <div class="dropdown-divider"></div>

            <form method="POST" action="{{ route('chef.logout') }}">
                @csrf
                <button type="submit" class="dropdown-logout">
                    ↪ Logout
                </button>
            </form>

        </div>

    </div>

</nav>

<main class="page-container">

    <section class="hero">
        <div class="eyebrow">Inventory Management</div>

        <h1>Ingredient Usage Entry</h1>

        <p>
            Welcome back! Record the ingredients you've taken from
            the kitchen inventory. Search manually or scan multiple
            ingredients using your camera.
        </p>
    </section>

   

    @include('partials.usage-form')

</main>

<footer class="footer">
    Kitchen Inventory Management System · Made for better kitchen operations
</footer>

<!-- MOBILE MENU JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuToggle = document.getElementById('menuToggle');
    const dropdownMenu = document.getElementById('dropdownMenu');

    if (!menuToggle || !dropdownMenu) {
        return;
    }

    menuToggle.addEventListener('click', function () {

        const isOpen = dropdownMenu.classList.toggle('show');

        menuToggle.setAttribute('aria-expanded', String(isOpen));

    });

    document.addEventListener('click', function (event) {

        if (
            !menuToggle.contains(event.target) &&
            !dropdownMenu.contains(event.target)
        ) {
            dropdownMenu.classList.remove('show');
            menuToggle.setAttribute('aria-expanded', 'false');
        }

    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            dropdownMenu.classList.remove('show');
            menuToggle.setAttribute('aria-expanded', 'false');
        }
    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Successfully Saved!',
            text: @json(session('success')),
            confirmButtonColor: '#246b42',
            confirmButtonText: 'Great!',
            timer: 3500,
            timerProgressBar: true
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Please Check!',
            html: @json(implode('<br>', $errors->all())),
            confirmButtonColor: '#a52d27',
            confirmButtonText: 'Okay'
        });
    @endif

});
</script>
</body>
</html>
