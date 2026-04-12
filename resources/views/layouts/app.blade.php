<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
    @include('layouts.head')
    <body>
        <!-- Preloader (opsional) -->
        <div id="preloader"></div>

        <!-- Navbar -->
        @include('partials.navbar')

        <!-- Main Content -->
        @yield('content')

        <!-- Footer -->
        @include('layouts.footer')

        @stack('scripts')
    </body>
</html>
