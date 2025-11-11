<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Agrolog') }}</title>
    @component('user.components.head')
    @endcomponent
</head>
<body class="sidebar-fixed sidebar-dark header-light header-fixed" id="body">

 
<div class="mobile-sticky-body-overlay"></div>
    <div class="wrapper">
    @component('user.components.sidebarDsa')
        @endcomponent
        <div class="page-wrapper">
            @component('user.components.headerDsa')
            @endcomponent
            @yield('content')
            
        </div>
        
    </div>

@component('user.components.script')
@endcomponent
</body>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
</html>
