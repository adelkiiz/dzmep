@extends('user.layout.appImportateur')

@section('content')
 
<div class="container " style='min-height: 600px;'>
@if(Session::has('success'))
   <center> <div style='margin-top:50px;' class="alert alert-success" role="alert"><i class="mdi mdi-check mr-1"></i>{{ Session::get('success') }}</div></center>
@endif
 @if(Session::has('error'))
   <center> <div style='margin-top:50px;' class="alert alert-danger" role="alert"><i class="mdi mdi-check mr-1"></i>{{ Session::get('error') }}</div></center>
@endif
 
     <div class="jumbotron jumbotron-fluid mt-5">
       <div class="container mt-5">
       <div class='form-row mb-4'> 
              <h3 for="inputCity" class='mr-4' > Demande de Derogation    </h3> 
        </div>
 
                                     
          @if( !empty($Derogation) && !empty($DemandeDerogation) )

                  <form  method="post" action="{{route('DerogationUpdate',$Derogation->id)}}" enctype="multipart/form-data"  class="mt-5" >
                    {{ csrf_field() }}
                   
                                           
                                            <div class="form-row" id="demandeDetail" >
                                              <div class="jumbotron jumbotron-fluid mb-3 ">
                                                
                                                      <div class="form-row  font-weight-bold">
                                                  
                                                           

                                                       <div class="form-group col-md-3">
                                                        <label for="inputState">Filiére    </label> 
                                                      <select id="demande" class="form-control" name='filiere' required >
                                                          @if(!empty($Filieres))
                                                              @foreach($Filieres as $Filiere) 
                                                              @if( $Filiere->id == $DemandeDerogation->filiereId)
                                                              <option value="{{$Filiere->id}}" selected >{{ $Filiere->nom }}  </option> 
                                                              @else
                                                              <option value="{{$Filiere->id}}"  >{{ $Filiere->nom }}  </option> 
                                                              @endif
                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div> 

                                                     <div class="form-group col-md-3">
                                                        <label for="inputState">Type    </label> 
                                                      <select id="demande" class="form-control" name='type' required >
                                                          @if(!empty($Types))
                                                              @foreach($Types as $Type)  
                                                               @if( $Type->id == $DemandeDerogation->typeId)
                                                              <option value="{{$Type->id}}" selected >{{ $Type->nom }}  </option> 
                                                              @else
                                                              <option value="{{$Type->id}}"  >{{ $Type->nom }}  </option> 
                                                              @endif
                                                              @endforeach 
                                                          @endif
                                                          </select>  
                                                      </div> 
                                                       <div class="form-group col-md-3">
                                                        <label for="inputState">Produit    </label> 
                                                      <select id="demande" class="form-control" name='produit' required >
                                                          @if(!empty($Produits))
                                                              @foreach($Produits as $Produit)  
                                                                  @if( $Produit->id == $DemandeDerogation->produitId)
                                                                  <option value="{{$Produit->id}}" selected >{{ $Produit->nom }}  </option> 
                                                                  @else
                                                                  <option value="{{$Produit->id}}"  >{{ $Produit->nom }}  </option> 
                                                                  @endif 
                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div> 

                                                     <div class="form-group col-md-3">
                                                        <label for="inputState">Génération    </label> 
                                                      <select id="demande" class="form-control" name='generation' required >
                                                          @if(!empty($Generations))
                                                              @foreach($Generations as $Generation) 

                                                                  @if( $Generation->id == $DemandeDerogation->generationId)
                                                                  <option value="{{$Generation->id}}" selected >{{ $Generation->nom }}  </option> 
                                                                  @else
                                                                  <option value="{{$Generation->id}}"  >{{ $Generation->nom }}  </option> 
                                                                  @endif  

                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div> 
                                                       <div class="form-group col-md-3">
                                                        <label for="inputState">Souche    </label> 
                                                      <select id="demande" class="form-control" name='souche' required >
                                                          @if(!empty($Souches))
                                                              @foreach($Souches as $Souche) 
 
                                                                  @if( $Souche->id == $DemandeDerogation->soucheId)
                                                                  <option value="{{$Souche->id}}" selected >{{ $Souche->nom }}  </option> 
                                                                  @else
                                                                  <option value="{{$Souche->id}}"  >{{ $Souche->nom }}  </option> 
                                                                  @endif   

                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div> 

                                                     <div class="form-group col-md-3">
                                                        <label for="inputState">Pays d'Origine  </label> 
                                                      <select id="demande" class="form-control" name='paysOrigine' required >
                                                          @if(!empty($Pays))
                                                              @foreach($Pays as $Pay) 

                                                                  @if( $Pay->id == $DemandeDerogation->paysOrigine)
                                                                  <option value="{{$Pay->id}}" selected >{{ $Pay->country_enName}}  </option> 
                                                                  @else
                                                                  <option value="{{$Pay->id}}"  >{{ $Pay->country_enName}}  </option> 
                                                                  @endif   

                                                              
                                                              
                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div>  
                                                      <div class="form-group col-md-3">
                                                        <label for="inputState"> Pays de Provenance  </label> 
                                                      <select id="demande" class="form-control" name='paysProvenance' required >
                                                          @if(!empty($Pays))
                                                              @foreach($Pays as $Pay) 
                                                               
                                                                  @if( $Pay->id == $DemandeDerogation->paysProvenance)
                                                                  <option value="{{$Pay->id}}" selected >{{ $Pay->country_enName}}  </option> 
                                                                  @else
                                                                  <option value="{{$Pay->id}}"  >{{ $Pay->country_enName}}  </option> 
                                                                  @endif   
 
                                                              @endforeach
                                                          @endif
                                                          </select>  
                                                      </div>  
                                                          <div class="form-group col-md-3">
                                                            <label for="inputState">  Quantité </label>
                                                          <input type='text' class='form-control  font-weight-bold' name='quantite' id='quantite' value='{{$DemandeDerogation->quantite}}'  required />
                                                          </div>
                                                          <div class="form-group col-md-3">
                                                            <label for="inputState">  Fournisseur</label>
                                                          <input type='text' class='form-control  font-weight-bold' name='fournisseur' id='fournisseur'  value='{{$DemandeDerogation->fournisseurId}}' required />
                                                          </div>
                                                          <div class="form-group col-md-3">
                                                            <label for="inputState">  Date prévue de livraison </label>
                                                          <input type='date' class='form-control  font-weight-bold' name='date' id='date'  value='{{$DemandeDerogation->date}}' required />
                                                          </div> 
                                                          <div class="form-group col-md-3">
                                                            <label for="inputState">  Lieux d'Embarquement</label>
                                                          <input type='text' class='form-control  font-weight-bold' name='lieuEmbarquement' id='embarquement'  value='{{$DemandeDerogation->lieuEmbarquement}}'  required />
                                                          </div>
                                                          <div class="form-group col-md-3">
                                                            <label for="inputState">  Lieux de Débarquement</label>
                                                                 <select id="demande" class="form-control" name='lieuxDebarquement' required >
                                                                  @if(!empty($Ports))
                                                                      @foreach($Ports as $Port) 

                                                                      @if( $Port->id == $DemandeDerogation->portId)
                                                                      <option value="{{$Port->id}}" selected >{{ $Port->nom}}  </option> 
                                                                      @else
                                                                      <option value="{{$Port->id}}"  >{{ $Port->nom}}  </option> 
                                                                      @endif   


                                                                      
                                                                      @endforeach
                                                                  @endif
                                                                </select>  
                                                          </div>  
                                                          <div class="form-group col-md-12">
                                                           <label for="inputState"> Dossier De la Demande <spane class='text-danger'> Pour Changer le dossier veuillez en Choisir Un </spane> </label>
                                                          <input  class="form-control" id="file-1" name="file[]" id='filename'   type="file" STYLE="border:1px solid grey;"  multiple class="file" data-overwrite-initial="false"  data-min-file-count="2">
                                                          </div>

                                                        
                                                     
                                                    
                                                      </div>
                                             </div>
                                            </div>
                                                     <div class='form-row mb-4'> 
                                                          <h3 for="inputCity" class='mr-4' >  Derogation    </h3> 
                                                    </div>
 

                                            <div class="form-row"  id="formDetail"   >
                                                 <div class="form-group col-md-4 font-weight-bold">
                                                <label for="inputState">  Référence De la Dérogation </label>
                                               <input type='text' class='form-control' name='reference' id='reference' value='{{$Derogation->referenceDemande}}' required />
                                              </div>
 
                                             
                                              <div class="form-group col-md-8 font-weight-bold">
                                                  <label for="exampleFormControlFile1">Dérogation (Scannée en PDF) <spane class='text-danger'> Pour Changer le Derogation veuillez en Choisir Une </spane></label>
                                                  <input  class="form-control" id="file-1" name="filename[]" id='filename'   type="file" STYLE="border:1px solid grey;"  multiple class="file" data-overwrite-initial="false"  data-min-file-count="2">
                                              </div>
                                              <div class="form-group col-md-6 font-weight-bold">
                                                  <label for="exampleFormControlFile1">Date Début Dérogation </label>
                                                  <input type="date" class="form-control" name="datedebut" id='datedebut' required id="exampleFormControlFile1"  value='{{$Derogation->dateDebut}}'>
                                              </div>
                                              <div class="form-group col-md-6 font-weight-bold">
                                                  <label for="exampleFormControlFile1">Date Fin Dérogation </label>
                                                  <input type="date" class="form-control"  name="datefin" id='datefin' required id="exampleFormControlFile1" value='{{$Derogation->dateFin}}' >
                                              </div>

                                          

                                              <div class="form-group col-md-12">
                                                <label for="inputState">  Detail  </label>
                                               <textarea type='text' class='form-control' name='detail' value='{{$Derogation->detail}}' ></textarea>
                                              </div>
                                           
                                            </div>
                                           
                                           
                                            
                                            <button type="submit" id='addContrat'class="btn btn-primary"    >Valider les Modifications</button>
                                       
                            </form>
                            @endif

 
      </div>
  </div>
 







<table class="table mt-5">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Importateur</th>
      <th scope="col">Etat</th>
      <th scope="col">Date Début</th>
      <th scope="col">Date Fin</th>
      <th scope="col">Produit</th>
      <th scope="col">Quantité</th>   
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
                       @if(!empty($Derogations))
                       
                          @foreach($Derogations as $Derogation) 
                        
                          <tr>
                            <th scope="row">  {{$Derogation->id}}</th>
                            
                            <td>{{$Derogation->dempandeDerogation()->importateur()->nomSocieteAr}}</td>

                            @if ( $Derogation->etat == "0" )
                            <td>
                              <center> 
                                <div  class="alert alert-warning" role="alert"> En Cours de Traitement </div>
                              </center>  
                            </td>
                            @endif
                            @if ( $Derogation->etat == "1" )

                                <td>
                               <center> 
                                <div  class="alert alert-success" role="alert"> Validé </div>
                              </center>  
                              </td> 
                            @endif
                            @if ( $Derogation->etat == "2" )
                                <td>
                              <center> 
                                <div   class="alert alert-danger" role="alert">  Refusé </div>
                              </center>  
                            </td>

                            @endif
                       
                            <td>{{$Derogation->dateDebut}}</td>
                           <td>{{$Derogation->dateFin}}</td>
                            <td>{{$Derogation->dempandeDerogation()->souche()->nom }} - {{$Derogation->dempandeDerogation()->paysOrigine()->country_arName }} </td> 
                              <td>{{$Derogation->dempandeDerogation()->quantite}}</td> 
                            <td>
                              <a href="{{route('ImportateurderogationUpdate',$Derogation->id)}}"> <i class="mdi mdi-pen" style='color:green;'></i>  </a>
                            </td>
                          </tr>
                          @endforeach
                        @endif
    
  </tbody>
</table>

<div>
     

@endsection