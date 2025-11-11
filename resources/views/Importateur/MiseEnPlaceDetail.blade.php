@extends('user.layout.appImportateur')

@section('content')
 
<div class="container mt-5" style='min-height: 600px;'>
  <div class="jumbotron col-12 mb-3 mt-5"> 

@if(!empty($MiseEnPlaces))
 

<div class="form-row col-12 border border-success ">
   <div class="form-group col-md-12 text-success mt-2 font-weight-bold">  <h6 for="inputState"> Declaration de Votre Importateur</h6> </div>   
                                                        
                                                          
                                                          <div class="form-group col-md-12">
                                                            <label for="inputState"> N Lot </label> 


                                                            @isset( ($MiseEnPlaces->arrivage()->lotVendeur))
                                                            <input type='text' class='form-control  font-weight-bold  text-dark' disabled   value='{{$MiseEnPlaces->arrivage()->lotVendeur}}'  />
                                                            @else
                                                            <input type='text' class='form-control  font-weight-bold  text-dark' disabled   value='Reproduction Locale'  />
                                                            @endisset
                                                           
                                                          </div>
                                                          <div class="form-group col-md-6">
                                                            <label for="inputState"> Quantité Recue</label> 
                                                            <input type='number' class='form-control  font-weight-bold  text-dark' disabled  value='{{$MiseEnPlaces->quantite}}'  />
                                                          </div>
                                                          <div class="form-group col-md-6">
                                                            <label for="inputState">   Date Reception </label> 
                                                            <input type='date' class='form-control  font-weight-bold 'disabled id='date'  value='{{$MiseEnPlaces->date}}'  />
                                                          </div>
                                                           
 </div>

                                              <form  method="post" action="{{route('MEP.update', $MiseEnPlaces->id)}}" enctype="multipart/form-data"   >
                                                      {{ csrf_field() }}
                                        
                                             
                                               <div class='form-row col-md-12 mt-2 mb-3  border border-info '> 
                                                  <div class="form-group col-md-12 text-info mt-2 font-weight-bold">  <h6 for="inputState">  Votre Déclaration </h6> </div> 
                                                          <div class="form-group col-md-2">
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold'> Quantité Recue</label> 
                                                          <input type='number' class='form-control  font-weight-bold  text-dark' name='quantite' id='importateur' value='{{$MiseEnPlaces->quantiteClient}}' required  />
                                                          </div>
                                                          <div class="form-group col-md-2">
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold' >   Date Reception </label> 
                                                          <input type='date' class='form-control  font-weight-bold ' name='date' id='date' value='{{$MiseEnPlaces->dateClient}}'  required />
                                                          </div>
                                                          <div class="form-group col-md-8">
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Couvoir d'Affectation <spane class='text-danger' style='font-size:12px;'>  si vous ne Trouvez pas votre Couvoir veillez l'Ajouter dans la bare de gauche (Mes Couvoirs)</spane></label> 
                                                                <select id="demande" class="form-control" name='centreElevage' required >
                                                                  @if(!empty($CentreElevages))
                                                                      @foreach($CentreElevages as $Couvoir) 
                                                                      @if($Couvoir->id == $MiseEnPlaces->couvoirId )
                                                                      <option value="{{$Couvoir->id}}" selected>{{ $Couvoir->nom }}  </option> 
                                                                      @else
                                                                      <option value="{{$Couvoir->id}}" selected>{{ $Couvoir->nom }}  </option> 
                                                                      @endif
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                            </div> 
                                                          
                                                          <div class="form-group col-md-12"> 
                                                          <button type='submit'  class='btn btn-lg btn-info  font-weight-bold '  > Valider </button>
                                                          </div>

                                                      </div>
                                                 
                                               </div>
                                            </div>
                                            
                            </form>




@endif



<div>
<div>
     

@endsection