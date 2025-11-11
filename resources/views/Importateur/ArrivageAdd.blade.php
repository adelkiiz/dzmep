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
 

                  <form  method="post" action="{{route('Arrivage.add',$derogation->id)}}" enctype="multipart/form-data"    >
                    {{ csrf_field() }}
                    @if ( $derogation->quantiteRestante == 0)                          
                    <h3 for="inputCity" class='mr-4' >Information de la Dérogation  </h3>  
                                            <div class="form-row" id="demandeDetail" >
                                              <div class="jumbotron jumbotron-fluid  "> 
                                                        <div class="form-row  ">
                                                                    <div class="form-group col-md-4" >
                                                                      <label for="inputState"> Réference Dérogation </label> 
                                                                    <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$derogation->referenceDemande}}'  disabled />
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                      <label for="inputState"> Produit </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$derogation->dempandeDerogation()->souche()->nom}} - {{$derogation->dempandeDerogation()->paysOrigine()->country_arName}}'  disabled />
                                                                    </div>
                                                                  <div class="form-group col-md-4">
                                                                      <label for="inputState"> Quantité Restante </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$derogation->quantiteRestante}}' disabled />
                                                                    </div>
          
                                                      


                                                         
                                                        <h3 for="inputCity" class='mt-4' > Information des Arrivages  </h3>  


                                                        <table class="table ">
                                                          <thead>
                                                            <tr>
                                                              <th scope="col">#</th>
                                                              <th scope="col">Numero Lot </th>
                                                              <th scope="col">Date</th>
                                                              <th scope="col">Souche</th>
                                                              <th scope="col">Quantite</th>  
                                                              <th scope="col"> <center> Ajouter Une Mise en Place </center></th>
                                                            </tr>
                                                          </thead>
                                                          <tbody>
                                                                              @if(!empty($Arrivages))
                                                                                  @foreach($Arrivages as $Arrivage)
                                                                                  <tr>
                                                                                      <td scope="col">{{$Arrivage->id}}</td>
                                                                                      <td scope="col" class='font-weight-bold text-success' >{{$Arrivage->lotVendeur }}</td> 
                                                                                      <td scope="col">{{$Arrivage->date}}</td>  
                                                                                       <td scope="col">{{$derogation->dempandeDerogation()->souche()->nom }}</td>                                                                                    
                                                                                      <td scope="col">{{$Arrivage->quantite}}</td>
                                                          
                                                                                      <td scope="col"> <center>  <a href="{{route('Arrivage.detail',$Arrivage->id)}}"><i class="mdi mdi-pen" style='color:green;'></i>  </a> </center> </td>
                                                                                  </tr>
                                                                                  @endforeach
                                                                                @endif
                                                            
                                                          </tbody>
                                                        </table>



                                               </div>
                                            </div>    
                              @else
                                        <h3 for="inputCity" class='mr-4' >Information de la Dérogation  </h3>  
                                            <div class="form-row" id="demandeDetail" >
                                              <div class="jumbotron jumbotron-fluid  "> 
                                                        <div class="form-row  ">
                                                                    <div class="form-group col-md-4" >
                                                                      <label for="inputState"> Réference Dérogation </label> 
                                                                    <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$derogation->referenceDemande}}'  disabled />
                                                                    </div>
                                                                    <div class="form-group col-md-4">
                                                                      <label for="inputState"> Produit </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$derogation->dempandeDerogation()->souche()->nom}} - {{$derogation->dempandeDerogation()->paysOrigine()->country_arName}}'  disabled />
                                                                    </div>
                                                                  <div class="form-group col-md-4">
                                                                      <label for="inputState"> Quantité Restante </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$derogation->quantiteRestante}}' disabled />
                                                                    </div>
                                                                    <div class="form-group col-md-6">
                                                                      <label for="inputState"> Date Début </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-info'  disabled value='{{$derogation->dateDebut }}'  disabled />
                                                                    </div>
                                                                  <div class="form-group col-md-6">
                                                                      <label for="inputState"> Date Fin</label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-info'  disabled value='{{$derogation->dateFin}}' disabled />
                                                                    </div>

          
                                                        </div>


                                                        <div class="form-row  mb-3 "  >
                                                                  <div class="form-group font-weight-bold col-md-12 text-danger">  Ajouter Vos Arrivages   </div>
                                                                  
                                                                    <div class="form-group col-md-4">
                                                                    <label for="inputState" >  N Lot Origine </label> 
                                                                    <input type='text' class='form-control  font-weight-bold text-success'  name='lot'     />
                                                                    </div>

                                                                    <div class="form-group col-md-4">
                                                                      <label for="inputState">  Quantité Recue lors du Débarquement </label> 
                                                                    <input type='number' class='form-control  font-weight-bold text-success'   name='quantite'   />
                                                                    </div>   
                                                                   <div class="form-group col-md-4">
                                                                      <label for="inputState"> Date du Débarquement </label> 
                                                                    <input type='date' class='form-control  font-weight-bold text-success'   name='date'   />
                                                                    </div>  

                                                                          <div class="form-group col-md-3 mt-2">
                                                                            <button type="submit" id='addContrat'class="btn btn-lg btn-primary"    >Ajouter</button>
                                                                          </div>
                                                        </div> 


                                                        <table class="table ">
                                                          <thead>
                                                            <tr>
                                                              <th scope="col">#</th>
                                                              <th scope="col">Numero Lot </th>
                                                              <th scope="col">Date</th>
                                                              <th scope="col">Souche</th>
                                                              <th scope="col">Quantite</th>  
                                                              <th scope="col"> <center> Ajouter Une Mise en Place </center></th>
                                                            </tr>
                                                          </thead>
                                                          <tbody>
                                                                              @if(!empty($Arrivages))
                                                                                  @foreach($Arrivages as $Arrivage)
                                                                                  <tr>
                                                                                      <td scope="col">{{$Arrivage->id}}</td>
                                                                                      <td scope="col" class='font-weight-bold text-success' >{{$Arrivage->lotVendeur }}</td> 
                                                                                      <td scope="col">{{$Arrivage->date}}</td>  
                                                                                       <td scope="col">{{$derogation->dempandeDerogation()->souche()->nom }}</td>                                                                                    
                                                                                      <td scope="col">{{$Arrivage->quantite}}</td>
                                                          
                                                                                      <td scope="col"> <center>  <a href="{{route('Arrivage.detail',$Arrivage->id)}}"><i class="mdi mdi-pen" style='color:green;'></i>  </a> </center> </td>
                                                                                  </tr>
                                                                                  @endforeach
                                                                                @endif
                                                            
                                                          </tbody>
                                                        </table>



                                               </div>
                                            </div>    
                              @endif
                            </form>

  
  </div>
 





 

<div>
     

@endsection