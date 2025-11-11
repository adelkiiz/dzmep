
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


</header>