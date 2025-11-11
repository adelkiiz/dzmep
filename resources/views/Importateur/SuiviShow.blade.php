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
 

                  


                                                                              @if(!empty($MiseEnPlaces))
                                                                                                                                      <table class="table ">
                                                          <thead>
                                                            <tr> 
                                                              <th scope="col">Numero Lot </th>
                                                              <th scope="col">Date</th>
                                                              <th scope="col">Souche</th>
                                                              <th scope="col">Origine </th>
                                                              <th scope="col"> Generation</th>
                                                              <th scope="col">Quantite Restante</th>  
                                                              <th scope="col"> <center> Ajouter Suivi </center></th>
                                                            </tr>
                                                          </thead>
                                                          <tbody>
                                                                               
                                                                                  @foreach($MiseEnPlaces as $Arrivage)
                                                                                   
                                                                                  <tr> 
                                                                                      <td scope="col" class='font-weight-bold  ' >{{  $Arrivage->arrivage()->lotVendeur  }}</td> 
                                                                                      <td scope="col">{{$Arrivage->date}}</td>    
                                                                                      <td scope="col" class='font-weight-bold ' >{{$Arrivage->arrivage()->derogation()->dempandeDerogation()->souche()->nom }}</td> 
                                                                                      @if (  isset($Arrivage->repro) )
                                                                                      <td scope="col" class='font-weight-bold text-primary' >Reproduction  DZ </td> 
                                                                                      <td scope="col" class='font-weight-bold  ' > {{$Arrivage->generation()->nom }}</td> 
                                                                                      @else
                                                                                      <td scope="col" class='font-weight-bold text-info' >Importation </td> 
                                                                                      <td scope="col" class='font-weight-bold  ' > {{$Arrivage->generation()->nom }}</td> 
                                                                                      @endif
                                                                                      <td scope="col">{{$Arrivage->quantiteRestante}}</td>
                                                          
                                                                                      <td scope="col"> <center>  <a href="{{route('Suivi.add',$Arrivage->id)}}"><i class="mdi mdi-plus font-weight-bold" style='color:green ;'></i>  </a> </center> </td>
                                                                                  </tr>


                                                                                  @endforeach
                                                        </tbody>
                                                        </table>
                                                                                @endif
                                                            
                                                         


 
                       

  
  </div>
 





 

<div>
     

@endsection