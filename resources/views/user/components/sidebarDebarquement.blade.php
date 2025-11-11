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
    right: 30px;
    transform: translateY(-50%);
    animation: pulse 1.5s infinite;
    pointer-events: none; /* important */
}

/* Effet WhatsApp pulsation */
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(255,0,0, 0.7); }
  70% { box-shadow: 0 0 0 10px rgba(255,0,0, 0); }
  100% { box-shadow: 0 0 0 0 rgba(255,0,0, 0); }
}
</style>

 
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./index.html" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="{{ asset('storage/logo.png') }}"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">AdminLTE 4</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item">
                    <a class="nav-link" href="{{route('debarquementDerogation')}}" >
                         
                             <i class="nav-icon bi bi-tree-fill"></i>
                            <span class="nav-text" style=" color:white;">Dérogations</span>

                        @if(isset($derogCountDebarquement) && $derogCountDebarquement > 0)
                            <span class="notif-badge">{{$derogCountDebarquement}}</span>
                        @endif
                    </a>
                </li>


              <li class="nav-item">
                    <a class="nav-link" href="{{route('debarquementdArrivage')}}">
                         <i class="nav-icon bi bi-tree-fill"></i>
                        <span class="nav-text" style=" color:white;">Arrivages</span> 
                        <b class="caret"></b>
                    </a>
              </li>


              
              
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>