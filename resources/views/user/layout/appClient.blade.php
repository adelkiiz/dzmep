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
    @component('user.components.sidebarClient')
        @endcomponent
        <div class="page-wrapper">
            @component('user.components.headerClient')
            @endcomponent
            @yield('content')
            
        </div>
        
    </div>

@component('user.components.script')
@endcomponent
<style>
/* ✅ Desktop uniquement */
@media (min-width: 992px) {
    #sidebar-toggler {
        position: relative;
        z-index: 2002; /* Le burger reste au-dessus */
        cursor: pointer;
        padding: 10px; /* élargit la zone cliquable */
    }

    header.main-header {
        position: relative;
        z-index: 2000; /* en dessous du burger */
    }
}

/* ✅ Mobile : on ne touche pas ton responsive */
@media (max-width: 991px) {
    #sidebar-toggler {
        z-index: 2002; /* reste devant en mobile aussi */
    }
}


</style>



</body>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
 

</html>
