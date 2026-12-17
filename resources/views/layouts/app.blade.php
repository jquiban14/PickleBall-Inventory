
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Pickleball Inventory')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid px-4">

        <!-- Brand and Navigation Links -->
        <div class="d-flex align-items-center gap-4">

            <a class="navbar-brand fw-bold mb-0"
               href="{{ route('dashboard') }}">
                Pickleball Inventory
            </a>

            <a href="{{ route('dashboard') }}"
               class="text-white text-decoration-none">
                Dashboard
            </a>

            <a href="{{ route('equipment.index') }}"
               class="text-white text-decoration-none">
                Equipment
            </a>

            <a href="{{ route('reports.index') }}"
               class="text-white text-decoration-none">
                Reports
            </a>

        </div>

        <!-- Administrator Controls -->
        <div class="d-flex align-items-center gap-3">

            <span class="text-white">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>

        </div>

    </div>
</nav>

    <!-- Main Content -->
    <main class="container py-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
