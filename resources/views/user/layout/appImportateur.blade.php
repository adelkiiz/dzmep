<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Agrolog') }}</title>
    @component('user.components.head')
    @endcomponent
</head>
<body class="sidebar-fixed sidebar-dark header-light header-fixed" id="body">
<div class="mobile-sticky-body-overlay"></div>
    <div class="wrapper">
        @component('user.components.sidebarImportateur')
        @endcomponent

        <div class="page-wrapper">
            @component('user.components.headerImportateur')
            @endcomponent
            @yield('content')
        </div>
    </div>
 
    @component('user.components.script')
    @endcomponent
 

</body>
</html>
