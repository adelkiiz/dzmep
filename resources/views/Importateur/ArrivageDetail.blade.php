@extends('user.layout.appImportateur')

@section('content')
 
<div class="container " style='min-height: 600px;'>
@if(Session::has('success'))
   <center> 
    <div style='margin-top:50px;' class="alert alert-success" role="alert">
      <i class="mdi mdi-check mr-1"></i>{{ Session::get('success') }}
    </div>
</center>
@endif
 
 @if(Session::has('error'))
   <center> 
    <div style='margin-top:50px;' class="alert alert-danger" role="alert">
      <i class="mdi mdi-check mr-1"></i>{{ Session::get('error') }}
    </div>
</center>
@endif

     <div class="jumbotron mt-5"> 
 

                
                                              
                    <h3 for="inputCity" class='mr-4' >Information de l'Arrivage  </h3>  
                                            <div class="form-row" id="demandeDetail" >
                                              <div class="jumbotron jumbotron-fluid  "> 
                                                        <div class="form-row  ">
                                                                    <div class="form-group col-md-4">
                                                                      <label for="inputState"> Réference Dérogation </label> 
                                                                    <input type='text' class='form-control  font-weight-bold '  disabled value='{{$derogation->referenceDemande}}'  disabled />
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                      <label for="inputState"> Produit </label> 
                                                                      <input type='text' class='form-control  font-weight-bold '  disabled value='{{$derogation->dempandeDerogation()->souche()->nom}} - {{$derogation->dempandeDerogation()->paysOrigine()->country_arName}}'  disabled />
                                                                    </div>
                                                                  <div class="form-group col-md-4">
                                                                      <label for="inputState">  Date d'Arrivée</label> 
                                                                      <input type='text' class='form-control  font-weight-bold '  disabled value='{{$Arrivages->date}}' disabled />
                                                                    </div>
          
                                                        </div>

                                                         <div class="form-row  ">
                                                                    <div class="form-group col-md-3">
                                                                      <label for="inputState"> Numero Lot </label> 
                                                                    <input type='text' class='form-control  font-weight-bold '  disabled value='{{$Arrivages->lotVendeur}}'  disabled />
                                                                    </div>
                                                                    <div class="form-group col-md-3">
                                                                      <label for="inputState"> Quantité Recue </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$Arrivages->quantite}}'  disabled />
                                                                    </div>
                                                                  <div class="form-group col-md-4">
                                                                      <label for="inputState"> Quantité Non Mise En Place </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-danger'  disabled value='{{$Arrivages->quantiteNMP}}'  disabled />
                                                                    </div>
                                                                    <div class="form-group col-md-2">
                                                                      <label for="inputState">  Date d'Arrivée</label> 
                                                                      <input type='text' class='form-control  font-weight-bold  '  disabled value='{{$Arrivages->date}}' disabled />
                                                                    </div>
          
                                                        </div>

                                                      <form  method="post" action="{{route('MiseEnPlace.add',$Arrivages->id)}}" enctype="multipart/form-data"   >
                                                    {{ csrf_field() }} 
                                                    @if( $Arrivages->quantiteNMP > 0 )
                                                        <div class="form-row "  >
                                                                  <div class="form-group font-weight-bold col-md-12 text-danger">  Ajouter Vos Mises En Places   </div>
                                                                  
                                                                    <div class="form-group col-md-4">
                                                                    <label for="inputState">  Quantite </label> 
                                                                    <input type='text' class='form-control  font-weight-bold text-success'  name='quantite'     />
                                                                    </div>

                                                                   <div class="form-group col-md-4">
                                                                      <label for="inputState"> Date de La mise En Place </label> 
                                                                    <input type='date' class='form-control  font-weight-bold text-success'   name='date'   />
                                                                    </div>  
                                                         </div> 
                                                        <div class="form-row  mb-3 "  >
                                                                        <div class="form-group col-md-12">
                                                                            <label for="inputState">Centre d'Elevage   <spane class='text-danger font-weight-bold'> ( si vous ne trouvez pas votre centre d'elevage ajouter le dans la barre a Gauche - Centres Elevages ) </spane> </label> 
                                                                             <select id="demande" class="form-control" name='centreElevage' required >
                                                                              @if(!empty($CentreElevages))
                                                                                  @foreach($CentreElevages as $CentreElevage)  
                                                                                  <option value="{{$CentreElevage->id}}">{{ $CentreElevage->nom }}  </option> 
                                                                                  @endforeach
                                                                              @endif
                                                                              </select>  
                                                                          </div> 

                                                        </div> 

                                                                          <div class="form-group col-md-3 mt-2">
                                                                            <button type="submit" id='addContrat'class="btn btn-lg btn-primary"    >Ajouter</button>
                                                                          </div>
                                                                         
                                                                          @endif 
                                                   </form>      


                                                        <table class="table ">
                                                          <thead>
                                                            <tr>
                                                              <th scope="col">#</th>
                                                              <th scope="col"> Date</th> 
                                                              <th scope="col">Quantité</th>
                                                               <th scope="col">Centre d'Elevage</th>
                                                              <th scope="col"> <center> Modifications</center></th>
                                                            </tr>
                                                          </thead>
                                                          <tbody>
                                                                              @if(!empty($MiseEnPlaces))
                                                                                  @foreach($MiseEnPlaces as $MiseEnPlace)
                                                                                  <tr>
                                                                                      <td scope="col">{{$MiseEnPlace->id}}</td>
                                                                                      <td scope="col" class='font-weight-bold text-success' >{{$MiseEnPlace->date }}</td>                                                                                       
                                                                                      <td scope="col">{{$MiseEnPlace->quantiteClient}}</td>
                                                                                      <td scope="col">{{$MiseEnPlace->centreElevage()->nom}}</td>
                                                                                      <td scope="col"> <center>  <a href="{{route('MEP.show',$MiseEnPlace->id)}}"><i class="mdi mdi-pen" style='color:green;'></i>  </a> </center> </td>
                                                                                  </tr>
                                                                                  @endforeach
                                                                                @endif
                                                            
                                                          </tbody>
                                                        </table>



                                               </div>
                                            </div>              
                           

  
  </div>
 





 

<div>
     

@endsection