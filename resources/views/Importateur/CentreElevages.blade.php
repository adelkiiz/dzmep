@extends('user.layout.appImportateur')

@section('content')
 
<div class="container mt-4" style='min-height: 600px;'>
@if(Session::has('success'))
   <center> <div style='margin-top:50px;' class="alert alert-success" role="alert"><i class="mdi mdi-check mr-1"></i>{{ Session::get('success') }}</div></center>
@endif


@if(!empty($CentreElevages))
@if ($CentreElevages->count() > 0)
 <center><h3 class='mt-2 mb-2 text-info'>Mes Centres D'Elevages</h3> </center>
<table class="table ">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nom</th>
      <th scope="col">Adresse</th>
      <th scope="col">Wilaya</th>
      <th scope="col">Capacité</th> 

      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
                       @if(!empty($CentreElevages))
                          @foreach($CentreElevages as $couvoir)
                          <tr>
                              <td scope="col">{{$couvoir->id}}</td>
                              <th scope="col">{{$couvoir->nom}}</th> 
                               <td scope="col">{{$couvoir->adresse}} </td>
                              <td scope="col">{{$couvoir->wilayas()->nom}} </td>
                              <td scope="col">{{$couvoir->capacite}}</td> 
                              <td scope="col">  <a href="#"> <i class="mdi mdi-pen" style='color:green;'></i>  </a> </td>
                          </tr>
                          @endforeach
                        @endif
    
  </tbody>
</table>
@endif 
@endif 
<div class="jumbotron col-12  "> 
   

                            <form  method="post" action="{{route('centre.add')}}" enctype="multipart/form-data"   >
                            {{ csrf_field() }}
                                                                
                                            
                                               <div class='form-row col-md-12    border border-info '> 
                                                       <div class="form-group col-md-12 text-info mt-2 font-weight-bold">  <h6 for="inputState">  Nouveau Centre d'Elevage </h6> </div> 
                                                          <div class="form-group col-md-4">
                                                            <label for="inputState"> Nom</label> 
                                                          <input type='text' class='form-control  font-weight-bold  text-dark' name='nom' id='importateur'   required  />
                                                          </div>
                                                          <div class="form-group col-md-4">
                                                            <label for="inputState">adresse</label> 
                                                          <input type='text' class='form-control  font-weight-bold ' name='adresse' id='date'    required />
                                                          </div>
                                                             <div class="form-group col-md-4">
                                                              <label for="inputState">Wilaya  </label> 
                                                                <select id="demande" class="form-control" name='wilaya' required >
                                                                  @if(!empty($Wilayas))
                                                                      @foreach($Wilayas as $Wilaya) 
                                                                      <option value="{{$Wilaya->code}}">{{ $Wilaya->nom }}  </option> 
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                             </div> 

                                                          <div class="form-group col-md-4">
                                                            <label for="inputState"> Capacité</label> 
                                                            <input type='number' class='form-control  font-weight-bold  text-dark' name='capacite'   required  />
                                                          </div>

                                                          <div class="form-group col-md-4">
                                                            <label for="inputState"> N Agrement</label> 
                                                            <input type='text' class='form-control  font-weight-bold  text-dark' name='agrement'   required  />
                                                          </div>

                                                          <div class="form-group col-md-4">
                                                            <label for="inputState"> Nombre de Batiment</label> 
                                                            <input type='number' class='form-control  font-weight-bold  text-dark' name='batiment'   required  />
                                                          </div>

                                                           <div class="form-group col-md-12"> 
                                                              <label for="formFile" class="form-label font-weight-bold">Position GPS </label>
                                                                <div id="map" style="height: 300px; width: 100%; margin-bottom: 20px;"></div>
                                                           </div> 
                                                      <input type="text" id="latitude" name="latitude" placeholder="Latitude" hidden>
                                                      <input type="text" id="longitude" name="longitude" placeholder="Longitude" hidden>
                                                          <div class="form-group col-md-12"> 
                                                          <button type='submit'  class='btn btn-lg btn-info  font-weight-bold '  > Valider </button>
                                                          </div>

                                                    
                                            </div>
                                            
                            </form>

 </div>



</div>
</div>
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


@endsection