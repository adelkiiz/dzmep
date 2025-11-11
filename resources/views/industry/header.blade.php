        <header class="header_02" id="fix_nav" style='height:100px;'>
           
                <div class="row">
                            <div class="col-xl-2 col-lg-2 col-md-12">
                                <div class="logo_02">
                                    <a href="{{route('home')}}" ><img src="{{asset('storage/photo/logo.png')}}" style='width:70%;margin-left:100px;' alt=""/></a>
                                </div>
                                <div class="mobileMenuBar">
                                    <a href="javascript: void(0);"><span>Menu</span><i class="fa fa-bars"></i></a>
                                </div>
                            </div>
                                            <div class="col-xl-7 col-lg-7 col-md-12">
                                                <nav class="mainmenu text-center">
                                                    <ul>
                                            
                                                        <li class=" menu-item-has-children">
                                                        <a href="javascript:void(0);" >FILIALES</a>
                                                            <ul class="sub_menu">
                                                                    <li><a href="{{route('onab')}}">ONAB</a></li>
                                                                    <li><a href="{{route('frigomedit')}}">FRIGOMEDIT</a></li>
                                                                    <li><a href="{{route('alviar')}}">ALVIAR</a></li>
                                                                    <li><a href="{{route('enact')}}">ENACT</a></li>
                                                                    
                                                            </ul>   
                                                        </li>
                                                        <li class=" menu-item-has-children">
                                                            <a href="javascript:void(0);">ACTIVITES</a>
                                                            <ul class="sub_menu">
                                                            
                                                                        <li><a href="service_1.html"> Végétale</a></li>
                                                                        <li><a href="service_2.html"> Animale</a></li>
                                                                        <li><a href="service_3.html"> Aliments de Bétail</a></li>
                                                                        <li><a href="service_1.html"> Stockage Sous Froid</a></li>
                                                                        <li><a href="service_2.html"> Agrégage</a></li>
                                                                        <li><a href="service_3.html"> Trading</a></li>
                                                                        <li><a href="service_2.html"> Produits Avicoles</a></li>
                                                                        <li><a href="service_3.html"> Mineraux et Vitamines</a></li>

                                                            </ul>
                                                        </li>
                                                        <li class=" menu-item-has-children">
                                                            <a href="{{route('avis_d_appel')}}">AVIS D'APPELS</a>
                                                        </li>
                                                                <li class=" menu-item-has-children">
                                                                    <a href="javascript:void(0);">ACTUALITE</a>
                                                                    <ul class="sub_menu">
                                                                        <li><a href="{{route('actualite')}}"> Actualités</a></li>
                                                                        <li><a href="{{route('presse')}}"> Presse</a></li>
                                                                    </ul>
                                                                </li>    
                                                        
                                                        <li class=" menu-item-has-children">
                                                            <a href="javascript:void(0);">MEDIA</a>
                                                            <ul class="sub_menu">
                                                                        <li><a href="{{route('album_photo')}}">Galerie Photos</a></li>
                                                                        <li><a href="{{route('video')}}">Vidéos</a></li>
                                                            </ul>
                                                        </li>
                                                        <li class=" menu-item-has-children">
                                                            <a href="{{route('contacte')}}" >CONTACT</a>  
                                                        </li>
                                                    
                                                    </ul>
                                                </nav>
                                            </div>


                        @auth('user')
                                    <div class="col-xl-1 col-lg-1 text-right col-md-12">
                                    <a href="javascript:;" class="ind_btn_2 text-center"  onclick="document.getElementById('logout-form').submit();"> <i class="mdi mdi-logout"></i> Deconnexion </a>
                                        </li>
                                        <form method="POST" action="{{ route('user.logout') }}" style='background-color:#9ACD32;' id="logout-form">
                                            @csrf
                                        </form>
                                  
                                    </div>
                        @endauth
                        @guest('user')
                                <div class="col-xl-1 col-lg-1 text-right col-md-12">
                                <a href="{{route('user.login')}}" class="ind_btn_2 text-center" style='background-color:#9ACD32;'><span>Connexion</span></a>
                                </div>
                        @endguest


                
             </div>
        </header>

        <section class="topbar_02">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 col-md-10">
                        <div class="topbar_left text-left ">
                            <div class="topbar_element info_element col-lg-2 col-md-2">
                                <i style='color:#9ACD32;'  class="fa fa-envelope"></i>
                                <h5>Email</h5>
                                <p><a href="mailto:contact@agrolog.dz">contact@agrolog.dz</a></p>
                            </div>
                            <div class="topbar_element info_element col-lg-2 col-md-2">
                                <i style='color:#9ACD32;'  class="fa fa-phone"></i>
                                <h5>Téléphone</h5>
                                <p>(+213)21.67.88.09</p>
                            </div>
                            <div class="topbar_element info_element col-lg-2 col-md-2">
                                <i style='color:#9ACD32;'  class="fa fa-fax"></i>
                                <h5>Fax</h5>
                                <p>(+213)21.67.40.14</p>
                            </div>
                            <div class="topbar_element info_element col-lg-4 col-md-4" >
                                <i style='color:#9ACD32;'  class="fa fa-address-card"></i>
                                <h5>Adresse</h5>
                                <p>22, rue des Fusillés,El Annassers, Alger - Algérie</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-2 col-md-2">
                        <div class="social_and_settings text-right clearfix">
                            <span>
                                <a href="https://www.facebook.com/Agrolog.dz/" class="socs" style='color:#9ACD32;' ><i class="fab fa-facebook-f"></i> </a>
                                <a href="#" style='color:#9ACD32;' class="socs"><i class="fab fa-twitter"></i> </a>
                                <a href="#" style='color:#9ACD32;' class="socs"><i class="fab fa-youtube"></i>  </a>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>