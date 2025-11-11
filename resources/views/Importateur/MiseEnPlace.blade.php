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
 
 

<table class="table mt-5">
  <thead>
    <tr>
      <th scope="col">Dérogation</th>
      <th scope="col">Client</th>
      <th scope="col">Date</th>
      <th scope="col">Produit</th>
      <th scope="col">Quantite (J1)</th>   
      <th scope="col"><center>Ajouter Un Arrivage</center></th>
    </tr>
  </thead>
  <tbody>
                       @if(!empty($Derogations))
                          @foreach($Derogations as $Derogation)
                          <tr>
                       <td scope="col">{{$Derogation->referenceDemande}}</td>
                              <td scope="col"> {{$Derogation->dempandeDerogation()->importateur()->nomSocieteFr}} </td>
                              <td scope="col">{{$Derogation->dempandeDerogation()->date}}</td>
                              <td scope="col"> {{$Derogation->dempandeDerogation()->souche()->nom}} </td>
                              <td scope="col">{{$Derogation->quantite}}</td>
                          
                              <td scope="col">  <center><a href="{{route('MEP.add',$Derogation->id)}}"> <i class="mdi mdi-plus-circle-outline" style='color:green;font-size:18px;'></i>  </a> </center></td>
                          </tr>
                          @endforeach
                        @endif
    
  </tbody>
</table>

<div>
     

@endsection