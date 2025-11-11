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


<div class="container mt-5" style='min-height: 600px;'>
  <div class="jumbotron col-12 mb-3 mt-5"> 

@if(!empty($MiseEnPlaces))
 
 
            

                                              <form  method="post" action="{{route('cycle.update', $MiseEnPlaces->id)}}" enctype="multipart/form-data"   >
                                               {{ csrf_field() }}
                                        
                                             
                                               <div class='form-row col-md-12 mt-2 mb-3  border border-info '> 
                                                  <div class="form-group col-md-12 text-info mt-2 font-weight-bold">  <h6 for="inputState">  Votre Déclaration </h6> </div> 
                                                          <div class="form-group col-md-2">
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold'> Quantité Recue</label> 
                                                          <input type='number' class='form-control  font-weight-bold  text-dark' name='quantite' id='importateur' disabled value='{{$MiseEnPlaces->quantiteClient}}'   />
                                                          </div>
                                                          <div class="form-group col-md-2">
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold' >   Date Reception </label> 
                                                          <input type='date' class='form-control  font-weight-bold ' name='date' id='date' value='{{$MiseEnPlaces->dateClient}}'  disabled />
                                                          </div>
                                                          <div class="form-group col-md-4">
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Couvoir d'Affectation   </label> 
                                                                <select id="demande" class="form-control" name='centreElevage' disabled >
                                                                  @if(!empty($CentreElevages))
                                                                      @foreach($CentreElevages as $Couvoir) 
                                                                      @if($Couvoir->id == $MiseEnPlaces->couvoirId )
                                                                      <option value="{{$Couvoir->id}}" selected>{{ $Couvoir->nom }}  </option> 
                                                                      @else
                                                                      <option value="{{$Couvoir->id}}"  >{{ $Couvoir->nom }}  </option> 
                                                                      @endif
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                            </div> 
                                                          
                                                            <div class="form-group col-md-4">
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Cycle  </label> 
                                                                <select id="demande" class="form-control" name='cycle'   >
                                                                  @if(!empty($Cycles))
                                                                      @foreach($Cycles as $Cycle) 
                                                                      @if($Cycle->id == $MiseEnPlaces->etatId )
                                                                      <option value="{{$Cycle->id}}" selected>{{ $Cycle->nom }}  </option> 
                                                                      @else
                                                                      <option value="{{$Cycle->id}}" >{{ $Cycle->nom }}  </option> 
                                                                      @endif
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                            </div> 



                                                          <div class="form-group col-md-12"> 
                                                          <button type='submit'  class='btn btn-lg btn-info  font-weight-bold '  > Valider </button>
                                                          </div>

                                                      </div>
                                                 
                                          
                                            
                            </form>




@endif



<div>
<div>
     

@endsection