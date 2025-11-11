
 


<aside class="left-sidebar bg-sidebar">
    <div id="sidebar" class="sidebar">
        <!-- Aplication Brand -->
        <div class="app-brand" style="background-color:#9ACD32;" >
            <a href="{{route('dashboard')}}" class="d-flex justify-content-center px-4" style="color:#051230;font-weight:bold;" >
                TABLEAU DE BORD
            </a>
        </div>

        <!-- begin sidebar scrollbar -->
        <div class="sidebar-scrollbar" style="background-color:#051230;">

            <!-- sidebar menu -->
            <ul class="nav sidebar-inner mt-0" id="sidebar-menu">
                 
                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('ImportateurDerogation')}}"  style='font-size:12px;'>
                        <i class="mdi mdi-file-plus"></i>
                        <span class="nav-text" style=" color:white;">Mes Derogations</span> 
                    </a>
                </li>
               

                <li class="has-sub">
                        <a class="sidenav-item-link d-flex justify-content-between align-items-center" 
                            href="{{route('MEP')}}" style="font-size:12px; position: relative;">
                            <div>
                                <i class="mdi mdi-arrow-right-bold"></i>
                                <span class="nav-text" style="color:white;">Arrivages et mise en places</span>
                            </div> 
                            </span>
                        </a>
                </li>

                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('CentreElevage')}}"  style='font-size:12px;'>
                        <i class="mdi mdi-bank"></i>
                        <span class="nav-text" style=" color:white;">Mes Centres D'Elevages</span> 
                    </a>
                </li>



                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('Client')}}"  style='font-size:12px;'>
                        <i class="mdi mdi-account-plus"></i>
                        <span class="nav-text" style=" color:white;">Mes Clients</span> 
                    </a>
                </li>



                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('Arrivage')}}"  style='font-size:12px;'>
                        <i class="mdi mdi-step-forward-2"></i>
                        <span class="nav-text" style=" color:white;">Mes Arrivages</span> 
                    </a>
                </li>

               <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('MiseEnPlace')}}"  style='font-size:12px;'>
                        <i class="mdi mdi-content-paste"></i>
                        <span class="nav-text" style=" color:white;">Mes Mises En Places</span> 
                    </a>
                </li>
               <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('MiseEnPlaceSuivi')}}"  style='font-size:12px;'>
                        <i class="mdi mdi-calendar-multiple-check"></i>
                        <span class="nav-text" style=" color:white;">Suivi Hebdomadaire</span> 
                    </a>
                </li>

                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('statistique')}}"  style='font-size:12px;'>
                        <i class="mdi mdi-trending-up"></i>
                        <span class="nav-text" style=" color:white;"> Rapports et Statistiques</span> 
                    </a>
                </li>


            </ul>
        </div>
    </div>
</aside>
