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

   
                                      <h3 for="inputCity" class='mr-4' >Information de la Mise En Place  </h3>  
                                            <div class="form-row" id="demandeDetail" >
                                              <div class="jumbotron jumbotron-fluid  "> 
                                                        <div class="form-row  ">
                                                                    <div class="form-group col-md-4">
                                                                      <label for="inputState"> Réference Dérogation </label> 
                                                                    <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$MiseEnPlaces->arrivage()->derogation()->referenceDemande}}'  disabled />
                                                                    </div>
                                                                      <div class="form-group col-md-4">
                                                                      <label for="inputState">  N Lot Origine </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  value='{{$MiseEnPlaces->arrivage()->lotVendeur}}'  disabled     />
                                                                      </div>  
                                                                    <div class="form-group col-md-4">
                                                                      <label for="inputState"> Produit </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$MiseEnPlaces->arrivage()->derogation()->dempandeDerogation()->souche()->nom}} - {{$MiseEnPlaces->arrivage()->derogation()->dempandeDerogation()->paysOrigine()->country_arName}}'  disabled />
                                                                    </div>
                                                                  <div class="form-group col-md-3">
                                                                      <label for="inputState"> Quantité Vivante </label> 
                                                                      <input type='text' class='form-control  font-weight-bold text-success'  disabled value='{{$MiseEnPlaces->quantiteRestante}}'  />
                                                                    </div> 
                                                                   <div class="form-group col-md-3">
                                                                      <label for="inputState"> Date de la Mise en Place </label> 
                                                                    <input type='date' class='form-control  font-weight-bold text-success'   disabled value='{{$MiseEnPlaces->dateClient}}' disabled  />
                                                                    </div>  
                                                                    <div class="form-group col-md-3" >
                                                                    <label for="inputState">Cycle </label> 
                                                                        <div  style='  display: flex;justify-content: center;'>
                                                                            <input type='text' class='form-control  font-weight-bold text-success'   value='{{$MiseEnPlaces->etat()->nom}}' disabled  />
                                                                            <a href='{{route("cycle",$MiseEnPlaces->id)}}'class='text-primary' style='margin-left:-100px;'>  Modifier Le Cycle </a> 
                                                                      </div>
                                                                    </div>  
                                                                   <div class="form-group col-md-3">
                                                                      <label for="inputState">Jours Restant dans ce Cycle </label> 
                                                                    <input type='date' class='form-control  font-weight-bold text-success'   disabled value='{{$MiseEnPlaces->dateClient}}' disabled  />
                                                                    </div> 
 


                                                        </div>


                                                        <div class="form-row  mb-3 "  >
                                                                  <div class="form-group font-weight-bold col-md-12 text-danger">  Ajouter Un Suivi   </div>
 



                           <form  method="post" action="{{route('suivi_add.pst', $MiseEnPlaces->id)}}" enctype="multipart/form-data"   >
                              {{ csrf_field() }}
                                           
                                                 <center> 
                                                  <div class="form-group col-md-12">
                                                    <div class='alert alert-success col-12 text-dark'>  Ajouter Un Nouveau Suivi </div>
                                                  </div>
                                                </center> 
                                               <div class='form-row col-md-12 ' >
                                                          <div class="form-group col-md-3 mt-4">
                                                              <label for="inputState"  style='font-size:12px;'  class='font-weight-bold' >Type d'action  </label> 
                                                                <select id="demande" class="form-control" id='action' name='action' required   onchange="handleChange(this);"  >
                                                                  @if(!empty($TypeActions))
                                                                  <option value=""> -  </option> 
                                                                      @foreach($TypeActions as $TypeAction) 
                                                                      <option value="{{$TypeAction->id}}">{{ $TypeAction->nom }}  </option> 
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                           </div>
                                               </div>

                                                 <script>

         function handleChange(src) {

          if (src.value === "1") {
              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = false;
              myButton = document.getElementById('abattoir').disabled = false;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = true;
              myButton = document.getElementById('couvoir').disabled = true;
              myButton = document.getElementById('generation').disabled = true;
              myButton = document.getElementById('nomProduit').disabled = true;
          }
        
          else if (src.value ==="2") {

              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = true;
              myButton = document.getElementById('abattoir').disabled = false;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = true;
              myButton = document.getElementById('couvoir').disabled = true; 
              myButton = document.getElementById('generation').disabled = true;
              myButton = document.getElementById('nomProduit').disabled = true;
           }
         
           else  if (src.value ==="3"){

              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = true;
              myButton = document.getElementById('abattoir').disabled = true;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = false;
              myButton = document.getElementById('couvoir').disabled = true;
              myButton = document.getElementById('generation').disabled = true;
              myButton = document.getElementById('nomProduit').disabled = true;
          }
          else if (src.value ==="4") {
              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = true;
              myButton = document.getElementById('abattoir').disabled = true;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = true;
              myButton = document.getElementById('couvoir').disabled = false;
              myButton = document.getElementById('generation').disabled = false;
              myButton = document.getElementById('nomProduit').disabled = true;
          }


            else if (src.value ==="5") {
              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = true;
              myButton = document.getElementById('abattoir').disabled = true;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = true;
              myButton = document.getElementById('couvoir').disabled = true;
              myButton = document.getElementById('generation').disabled = true;
              myButton = document.getElementById('nomProduit').disabled = true;
          }
            else if (src.value ==="6") {
              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = true;
              myButton = document.getElementById('abattoir').disabled = true;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = true;
              myButton = document.getElementById('couvoir').disabled = true;
              myButton = document.getElementById('generation').disabled = true;
              myButton = document.getElementById('nomProduit').disabled = false;
          }
            else  if (src.value ==="7") {
              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = true;
              myButton = document.getElementById('abattoir').disabled = true;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = true;
              myButton = document.getElementById('couvoir').disabled = true;
              myButton = document.getElementById('generation').disabled = true;
              myButton = document.getElementById('nomProduit').disabled = true;
          }
          
          else {
              myButton = document.getElementById('btn').disabled = false;
              myButton = document.getElementById('dated').disabled = false;
              myButton = document.getElementById('quantite').disabled = false;
              myButton = document.getElementById('maladie').disabled = true;
              myButton = document.getElementById('abattoir').disabled = true;
              myButton = document.getElementById('detail').disabled = false;
              myButton = document.getElementById('filed').disabled = false;
              myButton = document.getElementById('vaccination').disabled = true;
              myButton = document.getElementById('couvoir').disabled = false;
              myButton = document.getElementById('generation').disabled = true;
              myButton = document.getElementById('nomProduit').disabled = true;
          }
              
          }
</script>
                                               <div class='form-row col-md-12 ' > 
                                                        <div class="form-group col-md-3"    >
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold' >   Date </label> 
                                                            <input type='date' class='form-control  font-weight-bold ' disabled name='date'  id='dated'   required />
                                                        </div> 
                                               
                                                        <div class="form-group col-md-3"  >
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold'> Quantité </label> 
                                                            <input type='number' id='quantite' class='form-control  font-weight-bold  text-dark' disabled name='quantite' id='importateur' required  />
                                                        </div>
                                                         
                                                          <div class="form-group col-md-3" >
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Maladie </label> 
                                                                <select  class="form-control"  id='maladie' disabled name='maladie'   required>
                                                                    <option value="">    </option> 
                                                                  @if(!empty($Maladies))
                                                                      @foreach($Maladies as $Maladie) 
                                                                      <option value="{{$Maladie->id}}">{{ $Maladie->nom }}  </option> 
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                          </div> 

                                                        <div class="form-group col-md-3"   >
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold' >   Nom de l'Abattoir </label> 
                                                            <input type='text' class='form-control  font-weight-bold ' id='abattoir' disabled name='abattoir' />
                                                        </div> 
                                                    
                                                           <div class="form-group col-md-4"  >
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Vaccination </label> 
                                                                <select   class="form-control" disabled name='vaccination' id='vaccination' required >
                                                                  <option value="">   </option> 
                                                                  @if(!empty($Vaccinations))
                                                                      @foreach($Vaccinations as $Vaccination) 
                                                                      <option value="{{$Vaccination->id}}">{{ $Vaccination->nom }}  </option> 
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                          </div> 

                                                         <div class="form-group col-md-4"  >
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Couvoir </label> 
                                                                <select   class="form-control" disabled name='couvoir' id='couvoir'  required>
                                                                  <option value="">   </option> 
                                                                  @if(!empty($couvoirs))
                                                                      @foreach($couvoirs as $couvoir) 
                                                                      <option value="{{$couvoir->id}}">{{ $couvoir->nom }}  </option> 
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                          </div> 
                                                             <div class="form-group col-md-4" id='file' >
                                                                  <label for="inputState" style='font-size:12px;' class='font-weight-bold'> Fichier Preuve (PDF)</label> 
                                                                  <input  class="form-control "   name="filename[]" id='filed'  disabled type="file" STYLE="border:1px solid grey;"  multiple  data-overwrite-initial="false"  data-min-file-count="2">
                                                              </div>
                                                           <div class="form-group col-md-4"  >
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Generation </label> 
                                                                <select   class="form-control" disabled name='generation' id='generation' required > 
                                                                  @if(!empty($generations))
                                                                  <option value="">   </option> 
                                                                      @foreach($generations as $generation) 
                                                                      <option value="{{$generation->id}}">{{ $generation->nom }}  </option> 
                                                                      @endforeach
                                                                  @endif
                                                                  </select>  
                                                          </div> 

                                                           <div class="form-group col-md-4"  >
                                                              <label for="inputState"  style='font-size:12px;' class='font-weight-bold' >Nom Produit Vétérinaire </label> 
                                                              <input type='text' class='form-control  font-weight-bold ' id='nomProduit' disabled name='nomProduit' />
                                                        </div>     
                                                          </div> 

                                                          <div class="form-group col-md-12" >
                                                            <label for="inputState" style='font-size:12px;' class='font-weight-bold' > Detail </label> 
                                                            <textarea class="form-control" id="detail" disabled name='detail' rows="3"></textarea>
                                                          </div> 
                                                          <div class="form-group col-md-12"  > 
                                                          <button type='submit'  class='btn btn-lg btn-info  font-weight-bold ' id="btn"  disabled> Valider </button>
                                                          </div>
                                            
                                                </div>
                                                      
                                            
                            </form> 
                                                        </div> 
 
                                                        <table class="table ">
                                                          <thead>
                                                            <tr>
                                                              <th scope="col">#</th>
                                                              <th scope="col">Numero Lot </th>
                                                              <th scope="col">Date</th>
                                                              <th scope="col">Suivi</th>
                                                              <th scope="col">Quantite</th>  
                                                              <th scope="col"> <center> Ajouter Une Mise en Place </center></th>
                                                            </tr>
                                                          </thead>
                                                          <tbody>
                                                                              @if(!empty($SuiviQs))
                                                                                  @foreach($SuiviQs as $Arrivage)
                                                                                  <tr>
                                                                                      <td scope="col">{{$Arrivage->id}}</td>
                                                                                      <td scope="col" class='font-weight-bold text-success' >{{$Arrivage->miseEnPlace()->arrivage()->lotVendeur }}</td> 
                                                                                      <td scope="col">{{$Arrivage->date}}</td>  
                                                                                       <td scope="col">{{$Arrivage->action()->nom }}</td>                                                                                    
                                                                                      <td scope="col">{{$Arrivage->quantite}}</td>
                                                          
                                                                                      <td scope="col"> <center>  <a href="{{route('Arrivage.detail',$Arrivage->id)}}"><i class="mdi mdi-pen" style='color:green;'></i>  </a> </center> </td>
                                                                                  </tr>
                                                                                  @endforeach
                                                                                @endif
                                                            
                                                          </tbody>
                                                        </table>



                                               </div>
                                            </div>              
 



<div>

 

<div>
     

@endsection