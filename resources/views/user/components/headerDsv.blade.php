
<header class="main-header " id="header">
    <nav class="navbar navbar-static-top navbar-expand-lg f-flex justify-content-between">
        <!-- Sidebar toggle button -->
        <button id="sidebar-toggler" class="sidebar-toggle">
            <span class="sr-only">Toggle navigation</span>
        </button>
        <div class="  d-flex mx-auto justify-content-center">
            <a class="nav-link" href="{{ route('dashboardDsv') }}">
                <img src="{{ asset('storage/logo.png') }}" alt="Logo"
                    style="max-height:50px; max-width:70px;" class="mt-2">
            </a>
        </div>
 


 <!-- NOTIFICATIONS DEMANDES DE DEROGATION -->
<div class="navbar-right float-right ml-auto">
    <ul class="nav navbar-nav">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="derogDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="mdi mdi-bell" id="derog-bell"
                   style="font-size:25px; color: black"></i>
                <span class="badge badge-danger d-none" id="derog-count"></span>
            </a>

            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="derogDropdown" id="derog-list">
                <span class="dropdown-item text-muted">Aucune Notification...</span>
            </div>
        </li>
    </ul>
</div>


        
        <div class="navbar-right ">
            <ul class="nav navbar-nav">
                <!-- User Account -->
                @Auth    
                <li class="dropdown user-menu">
                    <button href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
 
                        <span class="d-none d-lg-inline-block">     {{ Auth::user()->name}} </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <!-- User image -->
                        <li class="dropdown-header">
                            <center>   {{ Auth::user()->name}}  <center> 
                               
                            <div class="d-inline-block">
                            <small class="pt-1"> </small>
                            </div>
                        </li>

                        <li>
                            <a href="{{route('profile.edit')}}"> <i class="mdi mdi-user"></i> Mon Profile  </a>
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

<script>
  // ✅ Marquer comme vue et rediriger vers la page détail
  function marquerVueEtRediriger(id) {
      fetch("{{ url('DSV/demandesDerogations') }}/" + id + "/vue", {
          method: "POST",
          headers: {
              "X-CSRF-TOKEN": "{{ csrf_token() }}",
              "Content-Type": "application/json"
          }
      })
      .then(res => res.json())
      .then(data => {
          if (data.success) {
              // Redirection après mise à jour
              window.location.href = "{{ url('DSV/Demande') }}/" + id;
          }
      })
      .catch(err => console.error("❌ Erreur mise à jour statut :", err));
  }

  // ✅ Rafraîchir les notifications toutes les 30s
  function refreshDemandeDerogations() {
      fetch("{{ url('DSV/demandesDerogations') }}")
          .then(response => response.json())
          .then(data => {
              const bell = document.getElementById('derog-bell');
              const countBadge = document.getElementById('derog-count');
              const notifList = document.getElementById('derog-list');

              const derogations = data.demandes || [];
              const count = data.count ?? derogations.length;

              // Couleur + badge
              if (count > 0) {
                  bell.style.color = 'orange';
                  countBadge.innerText = count;
                  countBadge.classList.remove("d-none");
              } else {
                  bell.style.color = 'black';
                  countBadge.classList.add("d-none");
              }

              // Liste déroulante
              notifList.innerHTML = "";
              if (derogations.length > 0) {
                  derogations.forEach(derogation => {
                      notifList.innerHTML += `
                          <a class="dropdown-item" href="#"
                             onclick="marquerVueEtRediriger(${derogation.id})">
                              Demande #${derogation.id} - 
                              ${new Date(derogation.created_at).toLocaleDateString()}
                          </a>
                      `;
                  });
              }  
          })
          .catch(error => console.error("❌ Erreur API Dérogations :", error));
  }

  document.addEventListener("DOMContentLoaded", function () {
      refreshDemandeDerogations();
      setInterval(refreshDemandeDerogations, 30000);
  });
</script>
 
<script>
document.addEventListener("DOMContentLoaded", function () {
    const burger = document.querySelector(".toggle-sidebar"); // ton bouton burger
    const sidebar = document.querySelector(".left-sidebar");
    const overlay = document.querySelector(".sidebar-overlay");

    if (burger && sidebar && overlay) {
        // Ouvrir / Fermer
        burger.addEventListener("click", function () {
            sidebar.classList.toggle("active");
            overlay.classList.toggle("active");
        });

        // Quand on clique sur l’overlay => fermer
        overlay.addEventListener("click", function () {
            sidebar.classList.remove("active");
            overlay.classList.remove("active");
        });
    }
});
</script>

<style>
.left-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100%;
    background-color: #051230; /* ton bleu nuit */
    z-index: 1050;
    overflow-y: auto;
    box-shadow: 2px 0 8px rgba(0,0,0,0.3);
}

/* Liens sidebar */
.sidebar-inner .nav {
    list-style: none;
    padding: 0;
    margin: 0;
}
.sidebar-inner .nav li a {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: white;
    font-size: 14px;
    text-decoration: none;
    transition: background 0.3s ease, color 0.3s ease;
}
.sidebar-inner .nav li a:hover {
    background: #9ACD32; /* ton vert clair */
    color: #051230;       /* ton bleu nuit */
    font-weight: bold;
    border-radius: 0 25px 25px 0;
}

/* Overlay par défaut */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1040;
    display: none; /* masqué par défaut */
}

/* En responsive : overlay actif */
@media (max-width: 991px) {
    .sidebar-overlay.active {
        display: block;
    }
}

/* En desktop : jamais d’overlay */
@media (min-width: 992px) {
    .sidebar-overlay {
        display: none !important;
    }
}


</style>
</header>