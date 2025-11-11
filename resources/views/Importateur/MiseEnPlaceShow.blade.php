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
 

                  

                                                        <table class="table ">
                                                          <thead>
                                                            <tr>
                                                              <th scope="col">#</th>
                                                              <th scope="col">Numero Lot </th>
                                                              <th scope="col">Date</th>
                                                              <th scope="col">Souche</th>
                                                              <th scope="col">Cycle Actuel</th>
                                                              <th scope="col">Quantite (J1)</th>  
                                                              <th scope="col">Quantite Vivante </th>  
                                                              <th scope="col"> <center> Ajouter Suivi </center></th>
                                                            </tr>
                                                          </thead>
                                                          <tbody>
                                                                              @if(!empty($MiseEnPlaces))
                                                                                  @foreach($MiseEnPlaces as $Arrivage)
                                                                                  <tr>
                                                                                      <td scope="col"><center>{{$Arrivage->id}}</center></td>
                                                                                      <td scope="col" class='font-weight-bold text-success' ><center>{{$Arrivage->arrivage()->lotVendeur }} </center></td> 
                                                                                      <td scope="col" class=" font-weight-bold text-dark"><center>{{$Arrivage->date}} </center></td>    
                                                                                      <td scope="col" class='font-weight-bold text-success' ><center>{{$Arrivage->arrivage()->derogation()->dempandeDerogation()->souche()->nom }} </center></td> 
                                                                                      <td scope="col" class=" font-weight-bold text-dark"><center>{{$Arrivage->etat()->nom}} </center></td>
                                                                                      <td scope="col " class=" font-weight-bold text-info"><center>{{$Arrivage->quantite}}</center></td>
                                                                                      <td scope="col " class=" font-weight-bold text-warning" ><center>{{$Arrivage->quantiteRestante}}</center></td>
                                                                                      <td scope="col"> <center>  <a href="{{route('Suivi.add',$Arrivage->id)}}"><i class="mdi mdi-pen" style='color:green;'></i>  </a> </center> </td>
                                                                                  </tr>
                                                                                  @endforeach
                                                                                @endif
                                                            
                                                          </tbody>
                                                        </table>


 
                       

  
  </div>
 





 

<div>
     

@endsection