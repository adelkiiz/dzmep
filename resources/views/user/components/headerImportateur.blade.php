<header class="main-header " id="header">
    <nav class="navbar navbar-static-top navbar-expand-lg f-flex justify-content-between">
        <!-- Sidebar toggle button -->
        <button id="sidebar-toggler" class="sidebar-toggle">
            <span class="sr-only">Toggle navigation</span>
        </button>
        <!-- LOGO CENTRÉ -->
          <div class="  d-flex mx-auto justify-content-center">
                <a class="navbar-brand mx-auto" href=" ">
                    <img src="{{ asset('storage/logo.png') }}" alt="logo" style="max-height:50px; max-width:70px;">
                </a>
            </div>

        <!-- NOTIFICATIONS IMPORTATEUR -->
        <div class="navbar-right float-right ml-auto">
            <ul class="nav navbar-nav">
                 <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="arrivageDropdown" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="mdi mdi-bell" id="arrivage-bell"
                            style="font-size:25px; color: {{ (($count ?? 0) > 0) ? 'orange' : 'black' }}"></i>
                            <span class="badge badge-warning d-none" id="arrivage-count"></span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="arrivageDropdown" id="arrivage-list">
                            <span class="dropdown-item text-muted">Aucune Notification .</span>
                        </div>
                    </li>

            </ul>
        </div>

        <!-- USER MENU -->
        <div class="navbar-right">
            <ul class="nav navbar-nav">
                @auth
                <li class="dropdown user-menu">
                    <button href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                        <span class="d-none d-lg-inline-block">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li class="dropdown-header">
                            <center>{{ Auth::user()->name }}</center>
                            <div class="d-inline-block">
                                <small class="pt-1"></small>
                            </div>
                        </li>

                        <li>
                            <a href=" "><i class="mdi mdi-user"></i> Mon Profile</a>
                        </li>
                        <li>
                            <a href="#"><i class="mdi mdi-settings"></i> Configuration du compte</a>
                        </li>
                        <li class="dropdown-footer mt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-responsive-nav-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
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

     
 
</header>
