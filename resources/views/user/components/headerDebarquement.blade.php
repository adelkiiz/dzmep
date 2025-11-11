


<nav class="app-header navbar navbar-expand bg-body fixed " id="navigation" tabindex="-1">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav" role="navigation" aria-label="Navigation 1">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
  
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto  " role="navigation" aria-label="Navigation 2">
          <!-- NOTIFICATIONS DEMANDES DE DEROGATION -->
                <div class="navbar-right float-right ml-auto">
                    <ul class="nav navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="derogDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-bell-fill" id="derog-bell"
                                style="font-size:25px; color: black"></i>
                                <span class="badge badge-danger d-none" id="derog-count"></span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="derogDropdown" id="derog-list">
                                <span class="dropdown-item text-muted">Aucune Notification ...</span>
                            </div>
                        </li>
                    </ul>
                </div>
 

            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="{{ asset('storage/user.png') }}" class="user-image rounded-circle shadow" alt="User Image">
                <span class="d-none d-md-inline"> {{Auth::user()->name}}</span>
              </a>
 

               <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end  " data-bs-popper="static">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img src="{{ asset('storage/user.png') }}" class="rounded-circle shadow" alt="User Image">
                  <p>
                   {{Auth::user()->name}}
                    <small> {{Auth::user()->email}}</small>
                  </p>
                </li>
                <!--end::User Image-->
                <!--begin::Menu Body-->
                <li class="user-body">
                  <!--begin::Row-->
                  <div class="row">
                    <div class="col-6 text-center font-weight-bold "   >
                      <a href="#"   >Compte</a>
                    </div>
                     
                    <div class="col-6 text-center  font-weight-bold">
                      <a href="#"   >Profile</a>
                    </div>
                  </div>
                  <!--end::Row-->
                </li>
                <!--end::Menu Body-->
                <!--begin::Menu Footer-->
                <li class="user-footer"> 
                  
                    <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type='submit' class='btn btn-success form-group' >  Déconnecter </button>
                            </form> 
                </li>
                <!--end::Menu Footer-->
              </ul>

 
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>


 

    <!-- 🔔 Script notifications -->


<script>

  function marquerVueEtRediriger(id) {
    fetch("{{ url('Debarquement/Derogations') }}/" + id + "/vue", {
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
            window.location.href = "{{ url('Debarquement/Derogation') }}/" + id;
        }
    })
    .catch(err => console.error("Erreur mise à jour statut :", err));
}


    function refreshDemandeDerogations() {
        fetch("{{ url('/Debarquement/Derogations') }}")
            .then(response => response.json())
            .then(data => {
                const bell = document.getElementById('derog-bell');
                const countBadge = document.getElementById('derog-count');
                const notifList = document.getElementById('derog-list');

                    const derogations = data.derogations || data.demandes || [];
                    const count = data.count ?? derogations.length;
               
                // Couleur et badge
                if (count > 0) {
                    bell.style.color = 'orange';
                    countBadge.innerText = count;
                    countBadge.classList.remove("d-none");
                } else {
                    bell.style.color = 'black';
                    countBadge.classList.add("d-none");
                }

                // Liste
                notifList.innerHTML = "";
                if (derogations.length > 0) {
                    derogations.forEach(derogation => {
                        notifList.innerHTML += `
                             <a class="dropdown-item" href="#" onclick="marquerVueEtRediriger(${derogation.id})">
                                    Demande #${derogation.id} - ${new Date(derogation.created_at).toLocaleDateString()}
                             </a>
                        `;
                    });
                } else {
                    notifList.innerHTML = `<span class="dropdown-item text-muted">Aucune derogation en attente</span>`;
                }
            })
            .catch(error => console.error("Erreur API Dérogations :", error));
    }

    document.addEventListener("DOMContentLoaded", function () {
        refreshDemandeDerogations();
        setInterval(refreshDemandeDerogations, 30000);
    });
</script>



</header>