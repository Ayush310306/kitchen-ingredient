
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Restaurant Inventory</title>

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

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: #173e2a;
            color: #fff;
            padding: 27px 19px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 17px;
            font-weight: 750;
            padding: 0 7px 35px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: #285b3e;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .nav-label {
            color: #9eb8a6;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 700;
            margin: 10px 9px 12px;
        }

        .nav-item {
            display: block;
            color: #e4eee6;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .sidebar form {
    margin-top: 25px;
}

.sidebar form button.nav-item {
    width: 100%;
    border: none;
    background: transparent;
    color: #e4eee6;
    text-align: left;
    font-family: inherit;
    cursor: pointer;
}

.sidebar form button.nav-item:hover {
    background: #2b6844;
}

        .nav-item.active {
            background: #2b6844;
            color: #fff;
        }

        .sidebar-bottom {
            margin-top: 35px;
            padding: 15px 10px;
            border-top: 1px solid #345d43;
            color: #b7cbbd;
            font-size: 12px;
            line-height: 1.6;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 36px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 34px;
        }

        .topbar h1 {
            font-size: 25px;
            margin: 0 0 6px;
            letter-spacing: -.5px;
        }

        .topbar p {
            margin: 0;
            color: #849188;
            font-size: 13px;
        }

        .admin-badge {
            background: #e7f4e9;
            color: #17643a;
            padding: 9px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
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

        .section-heading {
            margin: 34px 0 17px;
        }

        .section-heading h2 {
            margin: 0 0 6px;
            font-size: 20px;
        }

        .section-heading p {
            color: #849188;
            font-size: 13px;
            margin: 0;
        }

        .activity-card {
            background: white;
            border: 1px solid #e7ece8;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(20, 50, 35, .04);
        }

        .table-scroll {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f6f9f6;
            color: #68796e;
            font-size: 11px;
            letter-spacing: .6px;
            text-transform: uppercase;
            text-align: left;
            padding: 16px;
            white-space: nowrap;
        }

        td {
            border-top: 1px solid #edf1ed;
            padding: 16px;
            font-size: 13px;
            color: #45574b;
        }

        .ingredient-name {
            font-weight: 650;
            color: #26372c;
        }

        .quantity-badge {
            background: #edf6ef;
            color: #17643a;
            padding: 6px 9px;
            border-radius: 7px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty-state {
            padding: 35px 20px;
            text-align: center;
            color: #839187;
            font-size: 14px;
        }

        .public-link {
            color: #d5e9da;
            text-decoration: none;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                padding: 25px 20px;
            }
        }

        @media (max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 12px 16px;
            }

            .brand {
                padding: 0;
            }

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .sidebar nav {
                display: flex;
                gap: 8px;
                margin-top: 12px;
            }

            .nav-item {
                margin: 0;
                padding: 10px 12px;
                font-size: 12px;
            }

            .main {
                padding: 23px 15px;
            }

            .topbar {
                align-items: flex-start;
                margin-bottom: 25px;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .admin-badge {
                font-size: 10px;
                white-space: nowrap;
            }

            .section-heading h2 {
                font-size: 18px;
            }

            .activity-card {
                border-radius: 12px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">🥬</div>
            <span>Inventory Admin</span>
        </div>

        <div class="nav-label">MAIN MENU</div>

        <nav>
            <a href="{{ route('dashboard') }}" class="nav-item active">
                ▦ &nbsp; Dashboard
            </a>

            <a href="{{ route('inventory.public') }}" class="nav-item">
                ＋ &nbsp; Public Entry Page
            </a>
        </nav>

        <div class="sidebar-bottom">
            <strong>Restaurant Inventory</strong><br>
            Admin management panel
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="nav-item">
                ↪ Logout
            </button>
        </form>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Manage ingredient usage and monitor daily activity.</p>
            </div>

            <div class="admin-badge">
                ● Admin Access
            </div>
        </header>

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

        <section>
            @include('partials.usage-form')
        </section>

        <section>

            <div class="section-heading">
                <h2>Today's Ingredient Activity</h2>
                <p>All ingredient usage records for today.</p>
            </div>

            <div class="activity-card">

                @if($recentUsages->isNotEmpty())

                    <div class="table-scroll">

                        <table>
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Chef</th>
                                    <th>Ingredient</th>
                                    <th>Quantity</th>
                                    <th>Unit</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($recentUsages as $usage)

                                    <tr>
                                        <td>
                                            {{ $usage->created_at->format('d-m-Y h:i A') }}
                                        </td>

                                        <td>
                                            {{ $usage->chef_name }}
                                        </td>

                                        <td class="ingredient-name">
                                            {{ $usage->ingredient_name }}
                                        </td>

                                        <td>
                                            <span class="quantity-badge">
                                                {{ $usage->quantity }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $usage->unit }}
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>

                    </div>

                @else

                    <div class="empty-state">
                        <div style="font-size: 30px; margin-bottom: 10px;">📋</div>
                        <strong>No activity recorded today</strong>
                        <p style="margin-bottom:0;">
                            Ingredient usage entries will appear here.
                        </p>
                    </div>

                @endif

            </div>

        </section>

    </main>

</div>

</body>
</html>