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
                <img src="./assets/img/user.png" class="user-image rounded-circle shadow" alt="User Image">
                <span class="d-none d-md-inline"> {{Auth::user()->name}}</span>
              </a>



               <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end  " data-bs-popper="static">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img src="./assets/img/user.png" class="rounded-circle shadow" alt="User Image">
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