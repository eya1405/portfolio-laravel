<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    {{-- Bootstrap via Vite --}}
    @vite(['resources/js/app.js'])
</head>
<body>

   @include('admin.layout.navbar')

    {{-- Page Content --}}
    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>