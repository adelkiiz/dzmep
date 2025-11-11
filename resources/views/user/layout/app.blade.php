<!DOCTYPE html>
<html lang="fr">
    
<head>
@include('user.components.headadmin')
<head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">
           
    {{-- Header --}}
    @include('user.components.headerAdmin')

    {{-- Sidebar --}}
    @include('user.components.sidebar')

    {{-- Content Wrapper --}}
    <main class="app-main">
        <div class="app-content">
            @yield('content')
        </div>
    </main>
  </div>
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
<script src="{{ asset('assets/js/jsvectormap.min.js') }}"></script>
<script src="{{ asset('assets/js/world.js') }}"></script>
</body>
</html>
