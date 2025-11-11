
<style>
.notif-derog {
    background: red;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    border-radius: 50%;
    padding: 4px 6px;
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2000;

    /* Animation style WhatsApp */
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 0, 0, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(255, 0, 0, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 0, 0, 0);
    }
}

 
</style>


dd{{ $derogCount}}
<aside class="left-sidebar bg-sidebar">
    <div id="sidebar" class="sidebar">
        <!-- Application Brand -->
        <div class="app-brand text-center py-3" style="background-color:#9ACD32;">
            <a href="#" style="color:#051230;font-weight:bold; text-decoration:none;">
                TABLEAU DE BORD
            </a>
        </div>

        <!-- Sidebar content -->
        <div class="sidebar-scrollbar" style="background-color:#051230;">
            <ul class="nav sidebar-inner mt-0" id="sidebar-menu">

                <!-- Demande de Dérogations -->
              <li class="has-sub" style="position: relative;">
                <a class="sidenav-item-link d-flex align-items-center" 
                href="{{ route('Dsv.demande') }}" style="font-size:12px; position: relative;">

                    @if(!empty($derogCount) && $derogCount > 0)
                        <span class="notif-derog">{{ $derogCount }}</span>
                    @endif

                    <i class="mdi mdi-format-align-left"></i>
                    <span class="nav-text" style="color:white;">Demande de Dérogations</span>
                </a>
            </li>



                <!-- Dérogation -->
                <li class="has-sub">
                    <a class="sidenav-item-link" href="{{ route('Dsv.Derogation') }}">
                        <i class="mdi mdi-book-open"></i>
                        <span class="nav-text" style="font-size:12px; color:white;">Dérogation</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</aside>
