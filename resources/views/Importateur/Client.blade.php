@extends('user.layout.appImportateur')

@section('content')
 
<div class="container " style='min-height: 600px;'>
@if(Session::has('success'))
   <center> <div style='margin-top:50px;' class="alert alert-success" role="alert"><i class="mdi mdi-check mr-1"></i>{{ Session::get('success') }}</div></center>
@endif
 
 
     <div class="jumbotron jumbotron-fluid mb-3 mt-5">
       <div class="container mt-5">
       <div class='form-row mb-4'> 
              <h3 for="inputCity" class='mr-4'  > Ajouter Un Utilisateur  </h3> 
        </div>
       <center> 
        <div style='margin-top:50px;' class="alert alert-warning" role="alert">
          En Créant un Nouveau Client Vous créerez Un nouveau Compte de Connexion pour Ce Client Avec Son Email Et le Mot de passe par défaut 
          pour la Connexion Sera    ( <spane class='text-dark font-weight-bold'>Dsv@ </spane>)

       </div></center>


                  <form  method="post" action="{{route('ImportateurClient.add')}}" enctype="multipart/form-data"  class="mt-2" >
                    {{ csrf_field() }}

                           

                                            <div class="form-row" id="demandeDetail" >
                                              <div class="jumbotron jumbotron-fluid mb-3 ">
                                            
                                            <div class="form-row border border-info">
                                                      <div class="form-group col-md-12 font-weight-bold">
                                                        <label for="inputState "> Société  </label> 
                                                      </div>
                                                     <div class="form-group col-md-3">
                                                        <label for="inputState">Type de l'Utilisateur    </label> 
                                                      <select id="demande" class="form-control" name='typeFiliere' required  onchange="handleChange(this);" >
                                                          @if(!empty($TypesF))
                                                              @foreach($TypesF as $Types) 
                                                              <option value="{{$Types->id}}">{{ $Types->nom }}  </option> 
                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div>
                                                      
                                                      
                                                     <div class="form-group col-md-3">
                                                        <label for="inputState">Nom de la Société FR   </label>
                                                      <input type='text' class='form-control' name='societe' required /> 
                                                      </div>
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Nom de la Société AR   </label>
                                                      <input type='text' class='form-control' name='societeAr' required  /> 
                                                      </div>
                                                        <div class="form-group col-md-3">
                                                        <label for="inputState"> Adresse de la Société  </label>
                                                      <input type='text' class='form-control' name='adresse' required /> 
                                                      </div>
                                                       
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Wilaya    </label> 
                                                      <select id="demande" class="form-control" name='wilaya' required  >
                                                          @if(!empty($Wilayas))
                                                              @foreach($Wilayas as $Wilaya) 
                                                              <option value="{{$Wilaya->code}}">{{ $Wilaya->nom }}  </option> 
                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div>  
                                                      
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Email</label>
                                                        <input type='email' class='form-control' name='email' required  /> 
                                                      </div>
                                                       
                                                     <div class="form-group col-md-3">
                                                        <label for="inputState">Telephone </label>
                                                      <input type='text' class='form-control' name='telephone' required  /> 
                                                      </div>
                                                        <div class="form-group col-md-3">
                                                        <label for="inputState">N Agrement </label>
                                                      <input type='text' class='form-control' name='agrement' required  /> 
                                                      </div>
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState"> N du Registre ou Carte Agriculteur</label>
                                                      <input type='text' class='form-control' name='registre' required  /> 
                                                      </div>
                                                    </div>



                                                    <div class="form-row border border-success mt-2">
                                                      <div class="form-group col-md-12 font-weight-bold">
                                                        <label for="inputState "> Gérant  </label> 
                                                      </div>


                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Nom du Gérant FR </label>
                                                      <input type='text' class='form-control' name='nom' required /> 
                                                      </div>
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Nom du Gérant AR </label>
                                                      <input type='text' class='form-control' name='nomAr' required /> 
                                                      </div>

                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">NIN Gérant</label>
                                                      <input type='text' class='form-control' name='nin' required /> 
                                                      </div>
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Adresse du Gérant</label>
                                                      <input type='text' class='form-control' name='adresseG' required /> 
                                                      </div>
                                                    </div>
                                                    <div class="form-row  mt-3">
                                                      <div class="form-group col-md-12"> 
                                                         <label for="formFile" class="form-label font-weight-bold">Position GPS de La Société </label>
                                                         <div id="map" style="height: 500px; width: 100%; margin-bottom: 20px;"></div>
                                                      </div> 
                                                      <input type="text" id="latitude" name="latitude" placeholder="Latitude" hidden>
                                                      <input type="text" id="longitude" name="longitude" placeholder="Longitude" hidden>
                                            
                                            </div>
                                           
                                           
                                            <div class="form-group col-md-3 mt-2">
                                            <button type="submit" id='addContrat'class="btn btn-lg btn-primary"    >Ajouter</button>
                                            </div>

                                             
        <script>
 
       /*   function handleChange(src) {
           console.log(src.value) ;
          if (src.value == "3") {
           
             document.getElementById('reference').disabled = false;
             document.getElementById('datedebut').disabled = false;
             document.getElementById('datefin').disabled = false; 
             document.getElementById('reference').disabled = false;
             document.getElementById('datedebut').disabled = false;
             document.getElementById('datefin').disabled = false; 
             document.getElementById('reference').disabled = false;
             document.getElementById('datedebut').disabled = false;
             document.getElementById('datefin').disabled = false; 

          }
          else {
            
            document.getElementById('reference').disabled = true;
             document.getElementById('datedebut').disabled = true;
              document.getElementById('datefin').disabled = true; 
          } 
            }*/
  
        </script>
                     



     <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // Initialisation de la carte centrée sur l’Algérie par exemple
        var map = L.map('map').setView([36.75, 3.05], 6); // Alger

        // Ajout d’une couche OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker;

        // Lors d’un clic sur la carte
        map.on('click', function(e) {
            var lat = e.latlng.lat.toFixed(6);
            var lng = e.latlng.lng.toFixed(6);

            // Mettre à jour les champs
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            // Ajouter ou déplacer un marqueur
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }
        });
    </script>              
                            </form>



      </div>
  </div>
 


 <h3>Importateur : </h3>
<table class="table mt-5 mb-3">
  <thead>
    <tr>
       <th scope="col">#</th>
       <th scope="col">Societe</th>
       <th scope="col">Nom et Prenom du Gérant</th> 
       <th scope="col">Téléphone</th>
       <th scope="col">Email</th>
       <th scope="col">N registre </th>  
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
                       @if(!empty($Importateurs)) 
                          @foreach($Importateurs as $Importateur) 
                          <tr>
                              <td>{{$Importateur->id}}</td>
                              <td>{{$Importateur->name}}</td>
                              <td>{{$Importateur->importateur()->nomGerantFr}}  </td>
                              <td> {{$Importateur->importateur()->telephone}} </td>
                              <td>{{$Importateur->email}}</td>
                              <td>{{$Importateur->importateur()->numeroRegistre}} </td>

                            <td>
                              <a href="{{route('client.carte', $Importateur->id)}}"> <i class="mdi mdi-eye" style='color:blue;'></i>  </a>
                            </td>
                          </tr>
                          @endforeach
                        @endif
    
  </tbody>
</table>

<h3>Clients : </h3>
<table class="table mt-5">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Societe</th>
     <th scope="col">Nom et Prenom du Gérant</th> 
      <th scope="col">Téléphone</th>
       <th scope="col">Email</th>
       <th scope="col">N registre </th>  
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
                       @if(!empty($Clients))
                       
                          @foreach($Clients as $Client) 
                          <tr>
                              <td>{{$Client->id}}</td>
                              <td>{{$Client->societe}}</td>
                              <td>{{$Client->nom}} {{$Client->prenom}}</td>
                              <td>{{$Client->telephone}}</td>
                              <td>{{$Client->email}}</td>
                              <td>{{$Client->registre}}</td>

                            <td>
                              <a href="{{route('client.carte', $Client->userId)}}"> <i class="mdi mdi-eye" style='color:blue;'></i>  </a>
                            </td>
                          </tr>
                          @endforeach
                        @endif
    
  </tbody>
</table>

<div>
     

@endsection