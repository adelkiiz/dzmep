<style>


.notif-badge {
    background: red;
    color: white;
    font-size: 11px;
    font-weight: bold;
    border-radius: 50%;
    padding: 4px 7px;
    position: absolute;
    top: 50%;
    right: 50px;
    transform: translateY(-50%);
    animation: pulse 1.5s infinite;
    pointer-events: none; /* important */
}

/* Effet WhatsApp style pulsation */
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(255,0,0, 0.7); }
  70% { box-shadow: 0 0 0 10px rgba(255,0,0, 0); }
  100% { box-shadow: 0 0 0 0 rgba(255,0,0, 0); }
}

 

</style>
  
<aside class="left-sidebar bg-sidebar">
    <div id="sidebar" class="sidebar">
        <!-- Aplication Brand -->
        <div class="app-brand" style="background-color:#9ACD32;" >
            <a href="{{route('dashboardC')}}" class="d-flex justify-content-center px-4" style="color:#051230;font-weight:bold;" >
                TABLEAU DE BORD
            </a>
        </div>

        <!-- begin sidebar scrollbar -->
        <div class="sidebar-scrollbar" style="background-color:#051230;">

            <!-- sidebar menu -->
            <ul class="nav sidebar-inner mt-0" id="sidebar-menu">
                <li class="has-sub">
                    <a class="sidenav-item-link d-flex justify-content-between align-items-center" 
                    href="{{route('MEP')}}" style="position: relative;">
                        <div>
                            <i class="mdi mdi-account"></i>
                            <span class="nav-text" style="font-size:15px; color:white;">Mise En Place</span>
                        </div>
                        @if(isset($miseCountClient) && $miseCountClient > 0)
                            <span class="notif-badge">{{$miseCountClient}}</span>
                        @endif
                    </a>
                </li>

                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('SuiviQ')}}">
                        <i class="mdi mdi-calendar "></i>
                        <span class="nav-text" style="font-size:15px; color:white;">Suivi Quotidien</span> 
                        <b class="caret"></b>
                    </a>
                </li> 

                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('couvoir')}}">
                        <i class="mdi mdi-office-building"></i>
                        <span class="nav-text" style="font-size:15px; color:white;">Mes Couvoirs</span> 
                        <b class="caret"></b>
                    </a>
                </li> 

                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{route('transfert')}}">
                       <i class="mdi mdi-arrow-expand"></i>
                        <span class="nav-text" style="font-size:15px; color:white;">Transferts / Ventes</span> 
                        <b class="caret"></b>
                    </a>
                </li> 


            </ul>
        </div>
    </div>
</aside>


