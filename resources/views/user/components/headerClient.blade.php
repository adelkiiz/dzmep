<header class="main-header " id="header">
    <nav class="navbar navbar-static-top navbar-expand-lg f-flex justify-content-between">
        <!-- Sidebar toggle button -->
        <button id="sidebar-toggler" class="sidebar-toggle">
            <span class="sr-only">Toggle navigation</span>
        </button>

        <div class="position-absolute w-100 d-flex justify-content-center">
            <a class="nav-link" href="{{ route('dashboardC') }}">
                <img src="{{ asset('storage/logo.png') }}" alt="Logo"
                    style="max-height:50px; max-width:70px;" class="mt-2">
            </a>
        </div>
        <div class="navbar-right float-right ml-auto " >
            <ul class="nav navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button"
                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="mdi mdi-bell" id="notif-bell"
                           style="font-size:25px; color: {{ $count > 0 ? 'red' : 'black' }}">
                        </i>
                        @if($count > 0)
                            <span class="badge badge-danger" id="notif-count">{{ $count }}</span>
                        @endif
                    </a>

                    <div class="dropdown-menu" aria-labelledby="notifDropdown" id="notif-list">
                        @forelse($MEPs as $mise)
                            <a class="dropdown-item" href="{{ route('MEP.show', $mise->id) }}">
                                MiseEnPlace #{{ $mise->id }} - {{ $mise->created_at->format('d/m/Y') }}
                            </a>
                        @empty
                            <span class="dropdown-item text-muted">Aucune nouvelle mise en place</span>
                        @endforelse
                    </div>
                </li>
            </ul>
        </div>

        <div class="navbar-right ">
            <ul class="nav navbar-nav">
                <!-- User Account -->
                @auth    
                <li class="dropdown user-menu">
                    <button href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                        <span class="d-none d-lg-inline-block">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <!-- User image -->
                        <li class="dropdown-header">
                            <center>{{ Auth::user()->name }}</center>
                            <div class="d-inline-block">
                                <small class="pt-1"></small>
                            </div>
                        </li>

                        <li>
                            <a href="{{route('profile.edit')}}"> <i class="mdi mdi-user"></i> Mon Profile </a>
                        </li>
                        <li>
                            <a href="#"> <i class="mdi mdi-settings"></i> Configuration du compte </a>
                        </li>
                        <li class="dropdown-footer mt-1"> 
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-responsive-nav-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-responsive-nav-link>
                            </form>
                        </li>     
                    </ul>
                </li>
                @endauth 
            </ul>
        </div>
    </nav>

    <!-- 🔔 Script notifications -->


<script>

     function marquerVueEtRediriger(id) {
    fetch("{{ url('Client/misenEnPlace') }}/" + id + "/vue", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Redirection après maj du statut
            window.location.href = "{{ url('Client/MiseEnPlace') }}/" + id;
        }
    })
    .catch(err => console.error("Erreur mise à jour statut :", err));
}




function refreshNotifications() {
    fetch("{{ url('api/miseenplaces') }}")
        .then(response => response.json())
        .then(data => {
            const bell = document.getElementById('notif-bell');
            const countBadge = document.getElementById('notif-count');
            const notifList = document.getElementById('notif-list');
              
            const products = data.products; // <- nouveau tableau
            const count = products.length;

            // Mise à jour du badge
            if (count > 0) {
                bell.style.color = 'red';
                if (countBadge) {
                    countBadge.innerText = count;
                } else {
                    let badge = document.createElement('span');
                    badge.id = "notif-count";
                    badge.classList.add("badge","badge-danger");
                    badge.innerText = count;
                    bell.parentNode.appendChild(badge);
                }
            } else {
                bell.style.color = 'black';
                if (countBadge) countBadge.remove();
            }

            // Mise à jour du menu
            notifList.innerHTML = "";
            if (count > 0) {
                products.forEach(mise => {
                          notifList.innerHTML +=
                             `<a class="dropdown-item" href="#" onclick="marquerVueEtRediriger(${mise.id})">
                                   MiseEnPlace #${mise.id} - ${new Date(mise.created_at).toLocaleDateString()}
                             </a>` 
                });
            } else {
                notifList.innerHTML = `<span class="dropdown-item text-muted">Aucun en attente</span>`;
            }
        })
        .catch(error => {
            console.error("Erreur API :", error);
        });
}

// Vérification toutes les 30 secondes
setInterval(refreshNotifications, 30000);

// Lancement dès le chargement
document.addEventListener("DOMContentLoaded", function () {
    refreshNotifications();

    // Gestion des clics (event delegation)
    document.getElementById("notif-list").addEventListener("click", function(e) {
        if (e.target && e.target.tagName === "A" && e.target.classList.contains("dropdown-item")) {
            e.preventDefault();
            window.location.href = e.target.href;
        }
    });
});
</script>



</header>
