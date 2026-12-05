<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="min-vh-100 w-100 d-flex align-items-center justify-content-center">

        <div class="d-flex flex-column align-items-center w-auto">

            <div class="w-100 text-start px-3">
                <h1 class="auth-main-text">@yield('mainText')</h1>
                <p>@yield('description')</p>
            </div>

            <div class="w-100 px-3 border-soft rounded-3 p-3">
                @yield('content')
            </div>

        </div>

    </div>
    @stack('scripts')
</body>
</html>