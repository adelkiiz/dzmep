@extends('user.layout.appImportateur')

@section('content')
 
<div class="container mt-5" style='min-height: 600px;'>

@if(Session::has('success'))
   <center> <div style='display: flex; align-items: center; justify-content: center; margin-top:50px;height:100px;' class="alert alert-success font-weight-bold" role="alert"><i class="mdi mdi-check mr-1"></i>{{ Session::get('success') }}</div></center>
@endif
@if(Session::has('error'))
   <center> <div style='display: flex; align-items: center; justify-content: center; height:100px;' class="alert alert-danger  font-weight-bold" role="alert"><i class="mdi mdi-check mr-1"></i>{{ Session::get('error') }}</div></center>
@endif
<div>

<div class="container mt-2">
    <h3> Localisation du client</h3>

 <div id="map" style="height: 500px; width: 100%; margin-bottom: 20px;"></div>



<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var lat = {{ $client->latitude ?? 36.75 }};
        var lng = {{ $client->longitude ?? 3.05 }};

        var map = L.map('map').setView([lat, lng], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker = L.marker([lat, lng], {draggable: true}).addTo(map);
            var popupContent = `
                <strong>{{ $client->nom }} {{ $client->prenom }}</strong><br>
                Société : {{ $client->societe ?? 'N/A' }}<br>
                Téléphone : {{ $client->telephone ?? 'N/A' }}<br>
                Adresse : {{ $client->adresse ?? 'N/A' }}<br><br>
                🟡 Déplacez le marqueur pour modifier la position
            `;

            marker.bindPopup(popupContent).openPopup();

        // Quand on déplace le marqueur
        marker.on('dragend', function (e) {
            var position = marker.getLatLng();
            document.getElementById('latitude').value = position.lat.toFixed(6);
            document.getElementById('longitude').value = position.lng.toFixed(6);
        });
    });
</script>
 

                <form  method="post" action="{{route('client.map.update',$client->id)}}" enctype="multipart/form-data"  class="mt-5 mr-2 ml-2" >
                    {{ csrf_field() }}

                          
                                            <div class="form-row" id="demandeDetail" >
                                              <div class="jumbotron jumbotron-fluid mb-3 ">
                                            
                                       
                                          
                                            <div class="form-row">
                                                                                         
                                                     <div class="form-group col-md-3">
                                                        <label for="inputState">Nom de la Société ( Si Existe ) </label>
                                                      <input type='text' class='form-control' name='societe' required value='{{$client->societe}}' /> 
                                                      </div>
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Nom du Gérant </label>
                                                      <input type='text' class='form-control' name='nom' required  value='{{$client->nom}}' /> 
                                                      </div>
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Prenom du Gérant</label>
                                                      <input type='text' class='form-control' name='prenom' required  value='{{$client->prenom}}'/> 
                                                      </div>
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState">Email</label>
                                                        <input type='email' class='form-control' name='email' required value='{{$client->email}}' /> 
                                                      </div>
                                                       
                                                          <div class="form-group col-md-4">
                                                        <label for="inputState">Telephone </label>
                                                      <input type='text' class='form-control' name='telephone' required  value='{{$client->telephone}}'/> 
                                                      </div>
                                                        <div class="form-group col-md-4">
                                                        <label for="inputState">N Agrement </label>
                                                      <input type='text' class='form-control' name='agrement' required value='{{$client->agrement}}'/> 
                                                      </div>
                                                      <div class="form-group col-md-4">
                                                        <label for="inputState"> N du Registre ou Carte Agriculteur</label>
                                                      <input type='text' class='form-control' name='registre' required value='{{$client->registre}}' /> 
                                                      </div>
                                                      <div class="form-group col-md-6">
                                                        <label for="inputState"> Adresse </label>
                                                      <input type='text' class='form-control' name='adresse' required value='{{$client->adresse}}'/> 
                                                      </div>
                                                       
                                                      <div class="form-group col-md-6">
                                                        <label for="inputState">Wilaya    </label> 
                                                      <select id="demande" class="form-control" name='wilaya' required >
                                                          @if(!empty($Wilayas))
                                                              @foreach($Wilayas as $Wilaya) 
                                                              @if( $Wilaya->code == $client->wilayaId)
                                                              <option value="{{$Wilaya->code}}" selected >{{ $Wilaya->nom }}  </option> 
                                                              @endif
                                                              <option value="{{$Wilaya->code}}">{{ $Wilaya->nom }}  </option> 
                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div> 
                                                     
                                                 
 
                                                      <input type="text" id="latitude" name="latitude" placeholder="Latitude" value='{{$client->latitude}}' hidden >
                                                      <input type="text" id="longitude" name="longitude" placeholder="Longitude" value='{{$client->longitude}}' hidden >
                                            
                                            </div>
                                           
                                           
                                            <div class="form-group col-md-3 mt-2">
                                            <button type="submit" id='addContrat'class="btn btn-lg btn-success"    >Modifier</button>
                                            </div>
                                           
                            </form>

 </div>
@endsection