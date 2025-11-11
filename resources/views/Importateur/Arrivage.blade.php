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
                                                              <th scope="col">Quantite</th> 
                                                              <th scope="col">Etat</th>  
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
                                                                                       <td scope="col">{{$Arrivage->derogation()->dempandeDerogation()->souche()->nom }}</td>                                                                                    
                                                                                      <td scope="col">{{$Arrivage->quantite}}</td>
                                                                                       @if ( $Arrivage->quantite == $Arrivage->quantiteNMP)
                                                                                         <td scope="col">
                                                                                              <div   class="alert alert-danger" role="alert">
                                                                                                  Mise en Place Non Efectué
                                                                                              </div>
                                                                                          </td>
                                                                                       @elseif ( ($Arrivage->quantite >  $Arrivage->quantiteNMP)  && (  $Arrivage->quantiteNMP <> 0 ))
                                                                                         <td scope="col">
                                                                                              <div   class="alert alert-warning" role="alert">
                                                                                                  Mise en Place Non Terminer
                                                                                            </div>
                                                                                         </td>
                                                                                       @else
                                                                                         <td scope="col">
                                                                                              <div   class="alert alert-success" role="alert">
                                                                                                  Mise en Place Effectué
                                                                                            </div>
                                                                                         </td>
                                                                                       @endif
                                                                                      <td scope="col"> <center>  <a href="{{route('Arrivage.detail',$Arrivage->id)}}"><i class="mdi mdi-pen" style='color:green;'></i>  </a> </center> </td>
                                                                                  </tr>
                                                                                  @endforeach
                                                                                @endif
                                                            
                                                          </tbody>
                                                        </table>


 
                       

  
  </div>
 





 

<div>
     

@endsection