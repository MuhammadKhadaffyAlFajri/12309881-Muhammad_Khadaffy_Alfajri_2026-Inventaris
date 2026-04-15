<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f9fafb;
        }

        /* NAVBAR SIMPLE */
        .topbar {
            height: 60px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-weight: 600;
        }

        /* LAYOUT */
        .layout {
            display: flex;
        }

        /* SIDEBAR SIMPLE */
        .sidebar {
            width: 220px;
            background: white;
            border-right: 1px solid #e5e7eb;
            min-height: calc(100vh - 60px);
            padding: 20px;
        }

        .sidebar a {
            display: block;
            padding: 10px 12px;
            border-radius: 8px;
            color: #374151;
            text-decoration: none;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: #f3f4f6;
        }


        /* CONTENT */
        .content {
            flex: 1;
            padding: 25px;
        }

        .card-simple {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
        }

        .title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- TOPBAR -->
<div class="topbar d-flex justify-content-between">
    <div class="logo">Inventaris</div>

    <div>
        <span class="me-3 text-muted small">
            {{ Auth::user()->name ?? 'User' }}
        </span>

        <form action="{{ url('/logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-sm btn-outline-dark">
                Logout
            </button>
        </form>
    </div>
</div>

<div class="layout">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}"
           class="{{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            <a href="{{ route('admin.items.index') }}">Items</a>
            <a href="{{ route('admin.users.index') }}">Users</a>
        @else
            <a href="{{ route('staff.items') }}">Items</a>
            <a href="{{ route('staff.lendings.index') }}">Lending</a>
        @endif

    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="title">
            @yield('title')
        </div>

        <div class="card-simple">
            @yield('content')
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>