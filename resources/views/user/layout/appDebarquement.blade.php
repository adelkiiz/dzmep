<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
@include('user.components.headAdmin')
<head>

 
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">
           
    {{-- Header --}}
    @include('user.components.headerDebarquement')

    {{-- Sidebar --}}
    @include('user.components.sidebarDebarquement')

    {{-- Content Wrapper --}}
    <main class="app-main">
        <div class="app-content">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="main-footer text-center">
        <strong>&copy; {{ date('Y') }} Mon AdminLTE.</strong>
    </footer>

</div>

<!-- Scripts -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
<script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>
</body>




</html>
