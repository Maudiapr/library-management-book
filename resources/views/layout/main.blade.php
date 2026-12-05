
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="d-flex min-vh-100 w-100">
        <div class="sidebar d-flex flex-column justify-content-between p-3">
            <div class="d-flex flex-column gap-4">
                <h1 class="text-center title border-bottom border-2 pb-4">Kelola Buku</h1>

                <div class="d-flex flex-column">

                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <div class="d-flex gap-3 justify-content-start align-items-center text-center p-1">
                            <i class="bi bi-pie-chart-fill"></i>
                            <span>Dashboard</span>
                        </div>
                    </a>

                    <a href="{{ route('addbook') }}" class="sidebar-link">
                        <div class="d-flex gap-3 justify-content-start align-items-center text-center p-1">
                            <i class="bi bi-book"></i>
                            <span>Add Book</span>
                        </div>
                    </a>

                    <a href="{{ route('setting') }}" class="sidebar-link">
                        <div class="d-flex gap-3 justify-content-start align-items-center text-center p-1">
                            <i class="bi bi-gear"></i>
                            <span>Setting</span>
                        </div>
                    </a>

                </div>
            </div>

            <div class="footer-sidebar d-flex flex-column">
                <div class="d-flex align-items-center gap-3 mb-1">

                    <p
                        class="rounded-circle text-white d-flex align-items-center justify-content-center"
                        style="width: 35px; height: 35px; background-color: #2986cc;"
                    >
                        {{ Str::upper(Str::substr(auth()->user()->username, 0, 2)) }}
                    </p>

                    <p class="fw-bold fs-5">
                        {{ auth()->user()->username }}
                    </p>

                </div>

                <form action="{{ route('logout') }}" method="POST" class="w-100">
                    @csrf

                    <button type="submit" class="btn btn-outline-danger w-100">
                        Log Out
                    </button>
                </form>

            </div>
        </div>

        <div class="main-content main-content d-flex flex-grow-1 flex-column p-4 gap-3">
            <div class="deco-header d-flex justify-content-between align-items-center w-100 gap-3">
                <div>
                    @if (request()->routeIs('dashboard'))
                        <h1 class="fs-1 fw-bolder mb-1" style="color: #2986cc;">Dashboard</h1>
                        <p>Overview of your book collection, categories, and stock availability.</p>

                    @elseif (request()->routeIs('addbook'))
                        <h1 class="fs-1 fw-bolder mb-1" style="color: #2986cc;">Add Book</h1>
                        <p>Add a new book to the library catalog.</p>

                    @elseif (request()->routeIs('setting'))
                        <h1 class="fs-1 fw-bolder mb-1" style="color: #2986cc;">Setting</h1>
                        <p>Manage your profile details, email, and password.</p>
                    @endif
                </div>

                <div class="date-info">
                    {{ now()->translatedFormat('F, Y') }}
                </div>

            </div>

            <div class="d-flex flex-column flex-grow-1 w-100">
                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
