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
    @component('user.components.sidebarDsv')
        @endcomponent
        <div class="page-wrapper">
            @component('user.components.headerDsv')
            @endcomponent
            @yield('content')
            
        </div>
        
    </div>

@component('user.components.script')
@endcomponent
</body>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>

<script>
function refreshSidebarDerogations() {
    fetch("{{ url('/DSV/demandesDerogations') }}")
        .then(response => response.json())
        .then(data => {
            const sidebarBadge = document.getElementById('sidebar-derog-count');
            const count = data.count ?? (data.demandes ? data.demandes.length : 0);

            if (sidebarBadge) {
                if (count > 0) {
                    sidebarBadge.innerText = count;
                    sidebarBadge.classList.remove("d-none"); // afficher le badge
                } else {
                    sidebarBadge.classList.add("d-none"); // masquer si rien
                }
            }
        })
        .catch(error => console.error("Erreur API Dérogations (Sidebar):", error));
}

document.addEventListener("DOMContentLoaded", function () {
    refreshSidebarDerogations();
    setInterval(refreshSidebarDerogations, 30000); // toutes les 30s
});
</script>




</html>
