<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Validator;
use Redirect;
use Session;
 use Hash; 
use Illuminate\Support\Facades\Auth;  
use App\Models\Client;
use App\Models\Produit; 
use App\Models\Couvoir;
use App\Models\Contrat;
use App\Models\Importateur;
use App\Models\Derogation;
use App\Models\Fournisseur;
use App\Models\DemandeDerogation;
use App\Models\Wilaya; 
use App\Models\User; 
use App\Models\MiseEnPlace; 
use App\Models\TypeAction; 
use App\Models\Filiere;
use App\Models\Type;
use App\Models\typeUser;
use App\Models\Generation;
use App\Models\Arrivage;
use App\Models\Souche;
use App\Models\Pays;
use App\Models\Port;
use App\Models\CentreElevage;
use App\Models\Vaccination;
use App\Models\Maladie;
use App\Models\SuiviQ;
use App\Models\EtatMEP;
use Illuminate\Validation\Rule;



class ClientController extends Controller
{
    
     /* public function MiseEnPlace()
    {   
        $monTableau = [];
        $user=Auth::user();
        $filiales = User::where('importateurId', $user->id)->get();

        foreach ( $filiales as  $filiale) {
           $monTableau[$filiale->id] = $filiale->id;
        }
 
        $MiseEnPlaces = MiseEnPlace::whereIn('userId', $monTableau)->orWhere('userId',$user->id )->get();
        return view('Importateur/MiseEnPlace')->with(compact('MiseEnPlaces' ));     
    }*/

     public function CentreElevage () {
            $CentreElevages= CentreElevage::where('userId',Auth::user()->id)->get();
            $Wilayas = Wilaya::get();
            return view('Importateur/CentreElevages')->with(compact('CentreElevages','Wilayas'));     
     }
            
     public function MiseEnPlace()
    {  
        $Derogations = Derogation::where('userId', Auth::user()->id)->get();
        return view('Importateur/MiseEnPlace')->with(compact('Derogations' ));     
    } 

         public function MiseEnPlacessss()
    {  
        $MiseEnPlaces = MiseEnPlace::where('userId', Auth::user()->id)->get();
        return view('Importateur/MiseEnPlaceShow')->with(compact('MiseEnPlaces' ));     
    } 

    public function Suivis()
    {  
        $MiseEnPlaces = MiseEnPlace::where('userId', Auth::user()->id)->get(); 
        return view('Importateur/SuiviShow')->with(compact('MiseEnPlaces' ));     
    } 



    
    public function Statistique()
    {  
        $MiseEnPlaces = MiseEnPlace::where('userId', Auth::user()->id)->get(); 
       /* $client =
        $Wilayas = */

        return view('Importateur/Statistique')->with(compact('MiseEnPlaces' ));     
    } 


        public function Suivis_add($id)
    {      
      
        $TypeActions = TypeAction::get();
        $Maladies = Maladie::get();
        $Vaccinations = Vaccination::get();
        $couvoirs = CentreElevage::where('userId',Auth::user()->id)->get();
        $MiseEnPlaces = MiseEnPlace::where('id', $id)->first();
        $generations = Generation::where('etat',1)->get();
        $SuiviQs = SuiviQ::where('miseEnPlaceId', $id)->get();

        return view('Importateur/SuiviAdd')->with(compact('MiseEnPlaces','TypeActions' ,'Maladies','Vaccinations','couvoirs','generations','SuiviQs'));     
    } 

         public function Arrivages ()
    {  
        $Arrivages = Arrivage::where('userId', Auth::user()->id)->get();
        return view('Importateur/Arrivage')->with(compact('Arrivages' ));     
    } 
         public function cycle ($id)
    {  
             $CentreElevages= CentreElevage::where('userId',Auth::user()->id)->get();
             $Cycles = EtatMEP::get();
             $MiseEnPlaces = MiseEnPlace::where('id', $id)->first();
             return view('Importateur/cycle')->with(compact('MiseEnPlaces','Cycles' ,'CentreElevages' ));       
    } 


      public function MiseEnPlaceAdd($id)
    {    
        $user= Auth::user();
        $importateur=Importateur::where('userId', $user->id)->first();
        $Clients= Client::where('importateurId', $importateur->id)->get();
        $derogation = Derogation::where('id', $id)->first(); 
        $Arrivages = Arrivage::where('derogationId' , $id)->get();
        return view('Importateur/ArrivageAdd')->with(compact('Clients','derogation','Arrivages' ));     
    }

      public function Client()
    {   
       $importateur = Importateur::where('userId', Auth::user()->id)->first();      
       $Clients =   Client::where('importateurId',  $importateur->id )->get(); 
       $Importateurs = User::where('importateurId', $importateur->id  )->get();
       $Wilayas =   Wilaya::get();
       $TypesF = typeUser::where('etat', '1')->get();
        return view('Importateur/Client')->with(compact( 'Wilayas','TypesF','Clients','Importateurs'));     
    }

     public function carteClient($id)
{    
       $client = Client::findOrFail($id); 
       $Wilayas= Wilaya::get();
       return view('Importateur/ClientFiltred', compact('client','Wilayas'));     
}

   public function derogationUpdate($id)
{   
     
        $Derogation = Derogation::findOrFail($id); 
    
        $DemandeDerogation = DemandeDerogation::where("id", $Derogation->demandeId)->first();
        
        $Clients = Client::get();
        $Produits = Produit::get();
        $Couvoirs = Couvoir::get(); 
        $Filieres = Filiere::get();
        $Types = Type::get();
        $Generations = Generation::get();
        $Souches = Souche::get();
        $Pays = Pays::get();
        $Wilayas = Wilaya::get();
        $Ports = Port::get();


          
         return view('Importateur/DerogationDetail', compact('Derogation' , 'DemandeDerogation', 'Produits','Clients','Couvoirs',
                                                             'Filieres','Types' ,'Generations','Souches','Pays','Wilayas','Ports' ));     
}



      public function Arrivage_detail($id)
    {    
        $user= Auth::user();
        $importateur=Importateur::where('userId', $user->id)->first();
        $Clients= Client::where('importateurId', $importateur->id)->get();
        $Arrivages = Arrivage::where('id' , $id)->first();
        $derogation = Derogation::where('id',  $Arrivages->derogationId)->first(); 
        $MiseEnPlaces = MiseEnPlace::where('arrivageId' , $Arrivages->id)->get();
        $CentreElevages = CentreElevage::where('userId', Auth::user()->id)->get();
        return view('Importateur/ArrivageDetail')->with(compact('Arrivages' , 'derogation' ,'CentreElevages','MiseEnPlaces'));  
    }


     public function MiseEnPlaceDetail($id)
    {    
        
        
        $MiseEnPlaces = MiseEnPlace::where('id' , $id)->first();
        $CentreElevages = CentreElevage::where('userId', Auth::user()->id)->get();
        return view('Importateur/MiseEnPlaceDetail')->with(compact('MiseEnPlaces','CentreElevages'));  
    }





 public function ImportateurClient_Add (Request $request) {

            $niceNames = [
            'nom' => 'nom',
            'nomAr' => 'nomAr',
            'telephone' => 'telephone',
            'email' => 'email',
            'societe' => 'societe',

            'agrement' => 'agrement',
            'registre' => 'registre',  
            'wilaya' => 'wilaya', 
            'latitude' => 'latitude',  
            'longitude' => 'longitude', 


        ];
        $rules = [   
           
            'nom' => 'required|max:100',
            'nomAr' => 'required|max:100', 
            'telephone' => 'required|max:10',
            'email' =>"required|email|lowercase|string|max:250|unique:users" ,
            'societe' => 'max:250',  
            'agrement' => 'required|max:200',  
            'registre' => 'required|max:250',
            'wilaya' => 'required|max:10', 
            'latitude' => 'required|max:250',
            'longitude' => 'required|max:250', 
            
        ]; 
        
        $validator = Validator::make($request->all(), $rules);  
        $validator->setAttributeNames($niceNames); 
        if ($validator->fails()) {
            return $validator->messages();
        }
            
        if ( $request->typeFiliere == '3' ) {
        $importateur=Importateur::where('userId',Auth::user()->id)->first();
        $User= new User;
        $User->name =  $request->societe; 
        $User->email =  $request->email; 
        $User->type =  '3';  
        $User->importateurId = $importateur->userId; 
        $User->password =   Hash::make('Dsv@') ;
        $User->save(); 


        $client= new Client;
        $client->nom =  $request->nom; 
        $client->prenom =  $request->prenom; 
        $client->telephone =  $request->telephone; 
        $client->email =  $request->email;
        $client->societe =  $request->societe;
        $client->agrement =  $request->agrement;
        $client->registre =  $request->registre;
        $client->latitude =  $request->latitude;
        $client->longitude =  $request->longitude;
        $client->wilayaId =  $request->wilaya;
        $client->importateurId =  $importateur->id; 
        $client->userId =  $User->id;
        $client->save(); 
        }
       else if ($request->typeFiliere == '4' ) {
 
        $importateur=Importateur::where('userId',Auth::user()->id)->first();
        $User= new User;
        $User->name =  $request->societe; 
        $User->email =  $request->email; 
        $User->type =  '4';  
        $User->importateurId = $importateur->id; 
        $User->password =   Hash::make('Dsv@') ;
        $User->save(); 


        $client= new Importateur;
        $client->typeActiviteId =  '1'; 
        $client->nomSocieteFr =  $request->societe; 
        $client->nomSocieteAr =  $request->societeAr; 
        $client->numeroRegistre =  $request->registre;
        $client->latitude =  $request->latitude;
        $client->longitude =  $request->longitude;
        $client->adresse =  $request->adresse; 
        $client->wilayaId =  $request->wilaya;
        $client->email =  $request->email; 
        $client->telephone =  $request->telephone;
        $client->nomGerantFr =  $request->nom ; 
        $client->nomGerantAr =  $request->nomAr; 
        $client->nin =  $request->nin; 
        $client->adressePerso =  $request->adresseG; 
       // $client->importateurId =  $importateur->id; 
        $client->userId =  $User->id;
 
        $client->agrement =  $request->agrement;

        $client->save(); 
        }
      


       

            $Wilayas= Wilaya::get();
            $Clients = Client::where('userId',Auth::user()->id)->get();
            return view('Importateur/Client')->with(compact('Clients'));   
            
            

     }

 
     public function Clients () {
            $Wilayas= Wilaya::get();
            $importateur = Importateur::where('userId',Auth::user()->id)->first();
            $Clients = Client::where('importateurId', $importateur->id)->get();
            return view('Importateur/Client')->with(compact('Clients','Wilayas'));     

     }




       public function updateClient (Request $request , $id) {
       
        $client = Client::findOrFail($id);

            // Vérifie si l'email est déjà pris par un user
            $emailExistsInUsers = User::where('email', $request->email)->exists();

            // Si l'email est dans users ET différent de celui du client
            if ($emailExistsInUsers && $client->email !== $request->email) {
                 Session::flash('error', 'Cet Email est Déja Pris !'); 
                return back();
            }

            $niceNames = [
            'nom' => 'nom',
            'prenom' => 'filiere',
            'telephone' => 'telephone',
            'email' => 'email',
            'societe' => 'societe',
            'adresse' => 'adresse',
            'agrement' => 'agrement',
            'registre' => 'registre',  
            'wilaya' => 'wilaya', 
            'latitude' => 'latitude',  
            'longitude' => 'longitude', 


        ];
        $rules = [   
           
            'nom' => 'required|max:100',
            'prenom' => 'required|max:100', 
            'telephone' => 'required|max:10',
            'societe' => 'max:250',  
            'agrement' => 'required|max:200', 
            'adresse' => 'required|max:200',  
            'registre' => 'required|max:250',
            'wilaya' => 'required|max:10', 
            'latitude' => 'required|max:250',
            'longitude' => 'required|max:250', 
            
        ]; 
        
        $validator = Validator::make($request->all(), $rules);  
        $validator->setAttributeNames($niceNames); 
        if ($validator->fails()) {
            return $validator->messages();
        }
       
       $importateur=Importateur::where('userId',Auth::user()->id)->first();        
        $client->nom =  $request->nom ; 
        $client->prenom =  $request->prenom; 
        $client->telephone =  $request->telephone; 
        $client->email =  $request->email;
        $client->societe =  $request->societe;
        $client->agrement =  $request->agrement;
        $client->registre =  $request->registre;
        $client->latitude =  $request->latitude;
        $client->longitude =  $request->longitude;
        $client->wilayaId =  $request->wilaya;
        $client->adresse =  $request->adresse;
        $client->importateurId =  $importateur->id; 
        $client->save(); 
 
        $User=  User::where('id', $client->userId)->first();  
        $User->name =  $request->nom ; 
        $User->email =  $request->email; 
        $User->type =  '3';  
        $User->password =   Hash::make('Dsv@') ;
        $User->save(); 

        Session::flash('success', 'Client Modifier Avec Success  !');
        return redirect()->route('Clients'); 
            
            

     }


 public function Derogation()
    {  
 
        $DemandeDerogations = DemandeDerogation::where("etat",'0')->get();
        $Clients = Client::get();
        $Produits = Produit::get();
        $Couvoirs = Couvoir::get(); 
        $Filieres = Filiere::get();
        $Types = Type::get();
        $Generations = Generation::get();
        $Souches = Souche::get();
        $Pays = Pays::get();
        $Wilayas = Wilaya::get();
        $Ports = Port::get();


    //    $Frournisseurs = Frournisseur::get();
        
        $Derogations =  Derogation::get();
        return view('Importateur/Derogation')->with(compact('DemandeDerogations','Derogations' ,'Produits','Clients','Couvoirs',
                                                             'Filieres','Types' ,'Generations','Souches','Pays','Wilayas','Ports'));     
    }

    
    public function derogation_Add (Request $request  ) {
 

         
 
                                        $niceNames = [
                                            'datedebut' => 'datedebut',
                                            'datefin' => 'datefin',  
                                            'reference' => 'reference',

                                             'filiere' => 'filiere',
                                            'fournisseur' => 'fournisseur',  
                                            'produit' => 'produit',
                                            'lieuxDebarquement' => 'lieuxDebarquement',
                                            'type' => 'type',  
                                            'paysOrigine' => 'paysOrigine',
                                            'paysProvenance' => 'paysProvenance',
                                            'generation' => 'generation',  
                                            'date' => 'date', 
                                            'quantite' => 'quantite',  
                                            'souche' => 'souche',
                                            'lieuEmbarquement' => 'lieuEmbarquement', 
                                            'reference' => 'reference',

                                
                                            
                                        ];
  
                                        $rules = [   
                                        
                                            'datedebut' => 'date|required',
                                            'datefin' => 'date|required',  
                                            'reference' => 'required|max:250', 

                                            'filiere' => 'required|max:10',
                                            'fournisseur' => 'required|max:100',  
                                            'produit' => 'required|max:10',
                                            'lieuxDebarquement' => 'required|max:10',
                                            'type' => 'required|max:10', 
                                            'paysOrigine' => 'required|max:10',
                                            'paysProvenance' => 'required|max:10',
                                            'date' => 'date|required',  
                                            'generation' => 'required|max:10',
                                            'quantite' => 'integer|required',
                                            'souche' => 'required|max:10', 
                                            'lieuEmbarquement' => 'required|max:150',  
 
                                            
                                        ]; 
                                        $validator = Validator::make($request->all(), $rules);  
                                        $validator->setAttributeNames($niceNames); 
                                        if ($validator->fails()) {
                                            return $validator->messages();
                                        }

  

                                        $allowedfileExtension=['pdf'];                        
                                        if($request->hasfile('filename') && $request->hasfile('file') )
                                    { 

                                        
                                          $importateur = Importateur::where('userId', Auth::user()->id )->first();
                                         
                                        foreach($request->file('filename') as $file)
                                        {  
                                           
                                            //  $demande =  DemandeDerogation::where('id', $id)->first(); 
                                            $extension = $file->getClientOriginalExtension();
                                            $check=in_array($extension,$allowedfileExtension);
                                            if($check)
                                            {    
                                            $pin = mt_rand(1 , 100); 
                                            $name =   $pin.$file->getClientOriginalName() ;
                                            $destinationPath = public_path('storage/Derogation/'. $importateur->id);
                                            $file->move($destinationPath, $name);    
                                            }
                                        } 
                                
                                        foreach($request->file('file') as $filed)
                                        {  
                                            if($check)
                                            {    
                                            $pin = mt_rand(1 , 100); 
                                            $names =   $pin.$filed->getClientOriginalName() ;
                                            $destinationPaths = public_path('storage/Demande/'.  $importateur->id);
                                            $filed->move($destinationPaths, $names);     
                                            }
                                        }




    $importateur = Importateur::where("userId",Auth::user()->id)->first();

    $Contrats = new DemandeDerogation ;
    $Contrats->userId =  Auth::user()->id;
    $Contrats->importateurId = $importateur ->id; 
    $Contrats->fournisseurId =  $request->fournisseur; 
    $Contrats->produitId =  $request->produit;
    $Contrats->portId =  $request->lieuxDebarquement;  
    $Contrats->typeId =  $request->type;
    $Contrats->filiereId =  $request->filiere;     
    $Contrats->paysOrigine =  $request->paysOrigine; 
    $Contrats->paysProvenance =  $request->paysProvenance; 
    $Contrats->generationId =  $request->generation;
    $Contrats->date =  $request->date;  
    $Contrats->quantite =  $request->quantite; 
    $Contrats->etat =  1;
    $Contrats->soucheId =  $request->souche; 
    $Contrats->lieuEmbarquement =  $request->lieuEmbarquement; 
    $Contrats->lieuQuarantaine =  $request->quarantaine;  
    $Contrats->lieuDebarquement =  $request->lieuxDebarquement;  
    $Contrats->referenceDemande = $request->reference;
    $Contrats->save(); 





                                                        $Contrat = New Derogation ; 
                                                        $Contrat->demandeId =   $Contrats->id; 
                                                        $Contrat->referenceDemande =  $request->reference; 
                                                        $Contrat->etat =  1; 
                                                        $Contrat->dateDebut =  $request->datedebut;
                                                        $Contrat->dateFin =  $request->datefin;
                                                        $Contrat->status =  0;
                                                        $Contrat->statusImportateur =  0; 
                                                        $Contrat->portId =  $Contrats->portId ; 
                                                        $Contrat->fichier =   $name ; 
                                                        $Contrat->quantite =   $Contrats->quantite ;
                                                        $Contrat->quantiteRestante =   $Contrats->quantite ; 
                                                        $Contrat->nom =  $importateur->nomSocieteAr ; 
                                                        $Contrat->userId =  Auth::user()->id;
                                                        $Contrat->ImportateurId =  $Contrats->importateurId;
                                                        $Contrat->save();  

                                                        $Contrats->derogationId = $Contrat->id; 
                                                        $Contrats->update();  
 
                                        $Clients = Client::get();
                                        $Produits = Produit::get();
                                        $Couvoirs = Couvoir::get();
                                        $Contrats = Contrat::get();
                                        $DemandeDerogations = DemandeDerogation::where('etat','0')->get();
                                        $Derogations =  Derogation::get();
                                        Session::flash('success', 'Derogation Ajouté avec success !');
                                        return view('Importateur/Derogation')->with(compact('Derogations','Produits','Clients','Couvoirs','Contrats','DemandeDerogations'));


                                    }  


                                            else{
                                              

                                                $Clients = Client::get();
                                                $Produits = Produit::get();
                                                $Couvoirs = Couvoir::get();
                                                $Contrats = Contrat::get();
                                                $DemandeDerogations = DemandeDerogation::where('etat','0')->get();
                                                $Derogations =  Derogation::get();
                                                Session::flash('error', 'Le Fichier Demande de Dérogation ou Bien le Fichier Dérogation nest pas Importé');
                                                return view('Importateur/Derogation')->with(compact('Derogations','Produits','Clients','Couvoirs','Contrats','DemandeDerogations'));
                                            }
                                
     
    }






    public function derogationUpdated (Request $request , $id  ) {


         
 
                                        $niceNames = [
                                            'datedebut' => 'datedebut',
                                            'datefin' => 'datefin',  
                                            'reference' => 'reference',
                                            
                                        ];
                                        $rules = [   
                                        
                                            'datedebut' => 'date|required',
                                            'datefin' => 'date|required',  
                                            'reference' => 'required|max:250',
                                            
                                        ]; 
                                        $validator = Validator::make($request->all(), $rules);  
                                        $validator->setAttributeNames($niceNames); 
                                        if ($validator->fails()) {
                                            return $validator->messages();
                                        }
                                        $allowedfileExtension=['pdf'];                        
                                        if($request->hasfile('filename') && $request->hasfile('file') )
                                    { 

                                        
                                          $importateur = Importateur::where('userId', Auth::user()->id )->first();
                                         
                                        foreach($request->file('filename') as $file)
                                        {  
                                           
                                            //  $demande =  DemandeDerogation::where('id', $id)->first(); 
                                            $extension = $file->getClientOriginalExtension();
                                            $check=in_array($extension,$allowedfileExtension);
                                            if($check)
                                            {    
                                            $pin = mt_rand(1 , 100); 
                                            $name =   $pin.$file->getClientOriginalName() ;
                                            $destinationPath = public_path('storage/Derogation/'. $importateur->id);
                                            $file->move($destinationPath, $name);    
                                            }
                                        } 
                                
                                        foreach($request->file('file') as $filed)
                                        {  
                                            if($check)
                                            {    
                                            $pin = mt_rand(1 , 100); 
                                            $names =   $pin.$filed->getClientOriginalName() ;
                                            $destinationPaths = public_path('storage/Demande/'.  $importateur->id);
                                            $filed->move($destinationPaths, $names);     
                                            }
                                        }




    $importateur = Importateur::where("userId",Auth::user()->id)->first();

    $Contrats = new DemandeDerogation ;
    $Contrats->userId =  Auth::user()->id;
    $Contrats->importateurId = $importateur ->id; 
    $Contrats->fournisseurId =  $request->fournisseur; 
    $Contrats->produitId =  $request->produit;
    $Contrats->portId =  $request->lieuxDebarquement;  
    $Contrats->typeId =  $request->type;
    $Contrats->filiereId =  $request->filiere;     
    $Contrats->paysOrigine =  $request->paysOrigine; 
    $Contrats->paysProvenance =  $request->paysProvenance; 
    $Contrats->generationId =  $request->generation;
    $Contrats->date =  $request->date;  
    $Contrats->quantite =  $request->quantite; 
    $Contrats->etat =  1;
    $Contrats->soucheId =  $request->souche; 
    $Contrats->lieuEmbarquement =  $request->lieuEmbarquement; 
    $Contrats->lieuQuarantaine =  $request->quarantaine;  
    $Contrats->lieuDebarquement =  $request->lieuxDebarquement;  
    $Contrats->referenceDemande = $request->reference;
    $Contrats->save(); 





                                                        $Contrat = New Derogation ; 
                                                        $Contrat->demandeId =   $Contrats->id; 
                                                        $Contrat->referenceDemande =  $request->reference; 
                                                        $Contrat->etat =  1; 
                                                        $Contrat->dateDebut =  $request->datedebut;
                                                        $Contrat->dateFin =  $request->datefin;
                                                        $Contrat->status =  0;
                                                        $Contrat->statusImportateur =  0; 
                                                        $Contrat->portId =  $Contrats->portId ; 
                                                        $Contrat->fichier =   $name ; 
                                                        $Contrat->quantite =   $Contrats->quantite ;
                                                        $Contrat->quantiteRestante =   $Contrats->quantite ; 
                                                        $Contrat->nom =  $importateur->nomSocieteAr ; 
                                                        $Contrat->userId =  Auth::user()->id;
                                                        $Contrat->ImportateurId =  $Contrats->importateurId;
                                                        $Contrat->save();  

                                                        $Contrats->derogationId = $Contrat->id; 
                                                        $Contrats->update();  

dd('ok ajouté ');
                                        $Clients = Client::get();
                                        $Produits = Produit::get();
                                        $Couvoirs = Couvoir::get();
                                        
                                        $Contrats = Contrat::get();
                                        $DemandeDerogations = DemandeDerogation::where('etat','0')->get();
                                        $Derogations =  Derogation::get();
                                        Session::flash('success', 'Derogation Ajouté avec success !');
                                        return view('Importateur/Derogation')->with(compact('Derogations' ,'Produits','Clients','Couvoirs','Contrats','DemandeDerogations'));


                                    }  


                                            else{

                                                $Clients = Client::get();
                                                $Produits = Produit::get();
                                                $Couvoirs = Couvoir::get(); 
                                                $Contrats = Contrat::get();
                                                $DemandeDerogations = DemandeDerogation::where('etat','0')->get();
                                                $Derogations =  Derogation::get();
                                                Session::flash('error', 'Le Fichier Demande de Dérogation ou Bien le Fichier Dérogation nest pas Importé');
                                                return view('Importateur/Derogation')->with(compact('Derogations' ,'Produits','Clients','Couvoirs','Contrats','DemandeDerogations'));
                                            }
                                
     
    }





    public function Arrivage_add (Request $request, $id ) { 
               
               $date  = $request->date; 
              $derogation = Derogation::where('id', $id)->first(); 
           
         
                $niceNames = [ 
                    'lot' => 'lot',
                    'quantite' => 'quantite',
                    'date' => 'date', 
                ];
                $rules = [    
                    'lot' => 'required|max:50', 
                    'quantite' => 'required|max:100', 
                    'date' => 'date|required|max:10',
                
                ]; 
                
                $validator = Validator::make($request->all(), $rules);  
                $validator->setAttributeNames($niceNames); 
                if ($validator->fails()) {
                    return $validator->messages();
                }
   
   
                if(($date < $derogation->dateFin ) AND ($derogation->quantiteRestante >= $request->quantite)  )   
               {
              
                $Contrat = new Arrivage;
                $Contrat->date =  $request->date; 
                $Contrat->DerogationId =   $id ; 
                //$Contrat->eclosion =  $request->eclosion;  
                $Contrat->quantite =  $request->quantite;
                $Contrat->quantiteNMP =  $request->quantite;
                $Contrat->lotVendeur =  $request->lot;
                $Contrat->status  = 0; 
                $Contrat->etat =  "0";  
                $Contrat->userId =  Auth::user()->id;
                $Contrat->save(); 

                $derogation->quantiteRestante =   $derogation->quantiteRestante -  $request->quantite;
                $derogation->update();

               }
               else{
                 Session::flash('error', 'la date introduite dépasse la date fin de dérogation ou bien la quantité Entré est supperieur a celle restante dans la dérogation');
                return redirect()->back();
               }



              /*  $MEP = MiseEnPlace::where("id",$id)->first();
                $MEP->quantiteClient =  $request->quantite; 
                $MEP->dateClient =   $request->date;    
                $MEP->status =   1;   
                $MEP->statusClient =  1;   
                $MEP->couvoirId =   $request->couvoir;    
                $MEP->update();  */

                    Session::flash('success', 'Arrivage Ajouter Avec Success  !');
                    return redirect()->route('MEP.add', ['id' => $derogation->id ]);
                    return redirect()->route('MEP');  
            }



            

    public function MiseEnPlace_add (Request $request, $id ) { 
              
               $date  = date("Y-m-d" );  
                $niceNames = [ 
                    'quantite' => 'quantite',
                    'date' => 'date', 
                    'centreElevage' => 'centreElevage',
                ];
                $rules = [    
                
                    'quantite' => 'required', 
                    'date' => 'date|required|max:10',
                    'centreElevage' => 'required|max:10',
                ]; 
                
                $validator = Validator::make($request->all(), $rules);  
                $validator->setAttributeNames($niceNames); 
                if ($validator->fails()) {
                    return $validator->messages();
                } 
             
                $Arrivages = Arrivage::where('id', $id)->first(); 
                $derogation = Derogation::where('id', $Arrivages->derogationId)->first();
                $demande =  DemandeDerogation::where('id',  $derogation->demandeId)->first();



            if ($Arrivages->quantiteNMP >= $request->quantite) {

               $Contrat = new MiseEnPlace;
                $Contrat->dateClient =  $request->date; 
                $Contrat->date =  $request->date; 

                $Contrat->quantite =  $request->quantite;
                $Contrat->quantiteClient =  $request->quantite;
                $Contrat->quantiteRestante =  $request->quantite; 
                $Contrat->etatId =  1;
                $Contrat->couvoirId =  $request->centreElevage;
                $Contrat->generationId =  $demande->generationId;
                $Contrat->userId =  Auth::user()->id;
                $Contrat->statusClient  = 0; 
                $Contrat->statusClient  = 0; 
                $Contrat->arrivageId =  $Arrivages->id;
                $Contrat->importateurId =   $derogation->importateurId; 
                $Contrat->save(); 

                $Arrivages->quantiteNMP =  $Arrivages->quantiteNMP -  $request->quantite ;
                $Arrivages->update(); 

                
                    Session::flash('success', 'Arrivage Ajouter Avec Success  !');
                    return redirect()->route('Arrivage.detail', ['id' => $id ]);
            }
            else {
                    Session::flash('error', 'Quantité Plus Grande Que celle Disponible');
                    return redirect()->route('Arrivage.detail', ['id' => $id ]);

            }
               
           
            }




              public function MiseEnPlace_update (Request $request, $id ) { 
              
            
                $niceNames = [ 
                    'quantite' => 'quantite',
                    'date' => 'date', 
                    'centreElevage' => 'centreElevage',
                ];
                $rules = [    
                
                    'quantite' => 'required', 
                    'date' => 'date|required|max:10',
                    'centreElevage' => 'required|max:10',
                ]; 
                
                $validator = Validator::make($request->all(), $rules);  
                $validator->setAttributeNames($niceNames); 
                if ($validator->fails()) {
                    return $validator->messages();
                } 
             
                $MiseEnPlace = MiseEnPlace::where('id', $id)->first();   
               
                $Arrivages = Arrivage::where('id', $MiseEnPlace->arrivageId )->first();
                $Arrivages->quantiteNMP =  $Arrivages->quantiteNMP + $MiseEnPlace->quantite;
                $Arrivages->update(); 


            if  (($Arrivages->quantiteNMP  ) >= ($request->quantite)) {

               
                $MiseEnPlace->date =  $request->date; 

                $MiseEnPlace->quantite =  $request->quantite;
                $MiseEnPlace->quantiteClient =  $request->quantite;
                $MiseEnPlace->quantiteRestante =  $request->quantite;  
                $MiseEnPlace->couvoirId =  $request->centreElevage; 
                $MiseEnPlace->save(); 

                $Arrivages->quantiteNMP =  $Arrivages->quantiteNMP -  $request->quantite ;
                $Arrivages->update(); 

                
                    Session::flash('success', 'Arrivage Ajouter Avec Success  !');
                    return redirect()->route('Arrivage.detail', ['id' => $Arrivages->id ]);
            }
            else {
                    $Arrivages->quantiteNMP =  $Arrivages->quantiteNMP - $MiseEnPlace->quantite;
                    $Arrivages->update(); 
                    Session::flash('error', 'Quantité Plus Grande Que celle Disponible');
                    return redirect()->route('Arrivage.detail', ['id' => $Arrivages->id ]);

            }
               
           
            }





    public function CentreElevage_Add (Request $request,  ) { 
           $niceNames = [ 
                    'capacite' => 'capacite',
                    'nom' => 'nom', 
                    'longitude' => 'longitude',
                    'latitude' => 'latitude', 
                    'adresse' => 'adresse', 
                    'wilaya' => 'wilaya',
                    'agrement' => 'agrement', 
                    'batiment' => 'batiment', 
                ];
                $rules = [    
                    'capacite' => 'required|max:15', 
                    'nom' => 'required|max:120',
                    'longitude' => 'required|max:15', 
                    'latitude' => 'required|max:120',
                    'adresse' => 'required|max:320',
                    'wilaya' => 'required|max:5', 
                    'agrement' => 'required|max:110',
                    'batiment' => 'required|max:110',
                
                ]; 
                
                $validator = Validator::make($request->all(), $rules);  
                $validator->setAttributeNames($niceNames); 
                if ($validator->fails()) {
                    return $validator->messages();
                }
 

                $MEP = new CentreElevage ;
                $MEP->nom =  $request->nom; 
                $MEP->capacite =   $request->capacite;    
                $MEP->batiment =  $request->batiment;
                $MEP->agrement =   $request->agrement;
                $MEP->adresse =  $request->adresse; 
                $MEP->wilayaId =   $request->wilaya; 
                $MEP->longitude =  $request->longitude;
                $MEP->latitude =   $request->latitude; 
                $MEP->userId =  Auth::user()->id;  
                $MEP->save();  
 
                    Session::flash('success', 'Centre d Elevage Ajouter Avec Success  !');
                    return redirect()->route('CentreElevage'); 
            }




             public function suivi_add (Request $request  , $id) { 
        

                 
                $niceNames = [ 
                    'date' => 'date',
                    'action' => 'action', 
                    'quantite' => 'quantite',
                    'maladie' => 'maladie', 
                    'abattoir' => 'abattoir', 
                    'detail' => 'detail',
                    'vaccination' => 'vaccination',  
                ];
                $rules = [    
                    'date' => 'date|required', 
                    'action' => 'required|max:10',
                    'quantite' => 'required|max:15', 
                    'maladie' => 'nullable|max:120',
                    'abattoir' => 'nullable|max:320',
                    'detail' => 'nullable', 
                    'vaccination' => 'nullable|max:10', 
                
                ]; 
                
                $validator = Validator::make($request->all(), $rules);  
                $validator->setAttributeNames($niceNames); 
                if ($validator->fails()) {
                    return $validator->messages();
                }
 
                                       $allowedfileExtension=['pdf'];                        
                                        if($request->hasfile('filename'))
                                    { 
                                              
                                
                                
                                        foreach($request->file('filename') as $file)
                                        {  

                                           
                                            $extension = $file->getClientOriginalExtension();
                                            $check=in_array($extension,$allowedfileExtension);
                                            if($check)
                                            {    
                                            $pin = mt_rand(1 , 100); 
                                            $name =   $pin.$file->getClientOriginalName() ;
                                            $destinationPath = public_path('storage/Client/'. Auth::user()->id);
                                            $file->move($destinationPath, $name);     
                                            
                     

                if ( $request->action == '3') {
                    
                $MEP = new SuiviQ ;  
              
                $MEP->miseEnPlaceId =  $id; 
                $MEP->date =   $request->date;    
                $MEP->quantite =   $request->quantite;
                $MEP->maladieId =   $request->maladie;
                $MEP->typeActionId =    $request->action; 
                $MEP->vaccinationId =   $request->vaccination; 
                $MEP->detail =  $request->detail;
                $MEP->abattoir =   $request->abattoir;   
                $MEP->fichier =   $name;  
                $MEP->save();  

                }
                  if ( $request->action == '5') {
                     $MiseEnPlace = MiseEnPlace::where('id',  $id)->first();

                    if ( ($MiseEnPlace->quantiteRestante -  $request->quantite) >=0 )
                        { 
                        $MEP = new SuiviQ ;   
                        $MEP->miseEnPlaceId =  $id; 
                        $MEP->date =   $request->date;    
                        $MEP->quantite =   $request->quantite; 
                        $MEP->typeActionId =    $request->action; 
                        $MEP->detail =  $request->detail;  
                        $MEP->fichier =   $name;  
                        $MEP->save();   

                        $MiseEnPlace->actionLast = $request->action;
                        $MiseEnPlace->quantiteRestante =  $MiseEnPlace->quantiteRestante -  $request->quantite;  
                        $MiseEnPlace->update();  

                           Session::flash('success', 'Mortalité Ajouté Avec Success !');
                           return redirect()->route('Suivi.add', ['id' =>  $id]);  
                        }
                    else {
                           Session::flash('error', 'la quantité est Supperieur a celle Disponible  !');
                           return redirect()->route('Suivi.add', ['id' =>  $id]);     
                        
                         }
               

                }


                  if ( $request->action == '6') {
                    
                    $MiseEnPlace = MiseEnPlace::where('id',  $id)->first(); 
                    if ( ($MiseEnPlace->quantiteRestante -  $request->quantite) >=0 )
                        { 


                $MEP = new SuiviQ ;  
              
                $MEP->miseEnPlaceId =  $id; 
                $MEP->date =   $request->date;    
                $MEP->quantite =   $request->quantite; 
                $MEP->typeActionId =    $request->action; 
                $MEP->detail =  $request->detail;  
                $MEP->fichier =   $name;  
                $MEP->save();  

                 $MiseEnPlace = MiseEnPlace::where('id',  $id)->first();
                 $MiseEnPlace->actionLast = $request->action;  
                 $MiseEnPlace->update(); 

                           Session::flash('success', 'Produits Vétérinaires Ajouté Avec Success !');
                           return redirect()->route('Suivi.add', ['id' =>  $id]);         
                }

                else {
                       Session::flash('error', 'la quantité est Supperieur a celle Disponible  !');
                       return redirect()->route('Suivi.add', ['id' =>  $id]); 
                }
            }


            if ( $request->action == '7') {
                    
                    $MiseEnPlace = MiseEnPlace::where('id',  $id)->first(); 
                    if ( ($MiseEnPlace->quantiteRestante -  $request->quantite) >=0 )
                        { 


                            $MEP = new SuiviQ ;   
                            $MEP->miseEnPlaceId =  $id; 
                            $MEP->date =   $request->date;    
                            $MEP->quantite =   $request->quantite; 
                            $MEP->typeActionId =    $request->action; 
                            $MEP->detail =  $request->detail;  
                            $MEP->fichier =   $name;  
                            $MEP->save();   

                            $MiseEnPlace->actionLast = $request->action;
                            $MiseEnPlace->quantiteRestante =  $MiseEnPlace->quantiteRestante -  $request->quantite;  
                            $MiseEnPlace->update();  

                           Session::flash('success', 'Vente Ajouté Avec Success !');
                           return redirect()->route('Suivi.add', ['id' =>  $id]);         
                } 
                            else {
                                Session::flash('error', 'la quantité est Supperieur a celle Disponible  !');
                                return redirect()->route('Suivi.add', ['id' =>  $id]); 
                            }
            }


            if ( $request->action == '8') {
                    
                    $MiseEnPlace = MiseEnPlace::where('id',  $id)->first(); 
                    if ( ($MiseEnPlace->quantiteRestante -  $request->quantite) >=0 )
                        { 


                            $MEP = new SuiviQ ;   
                            $MEP->miseEnPlaceId =  $id; 
                            $MEP->date =   $request->date;    
                            $MEP->quantite =   $request->quantite;                             
                            $MEP->couvoirOrigineId =  $MiseEnPlace->couvoirId; 
                            $MEP->typeActionId =    $request->action; 
                            $MEP->detail =  $request->detail;  
                            $MEP->fichier =   $name;  
                            $MEP->save();   
                            
                            if ( ( $MiseEnPlace->quantiteRestante -  $request->quantite ) == 0 ) {
                                 
                                        $MiseEnPlace->actionLast = $request->action;
                                        $MiseEnPlace->couvoirId =  $request->couvoir; 
                                        $MiseEnPlace->update();  
                            }
                            else{ 

                                    
                                        $MiseEnPlace->actionLast = $request->action; 
                                        $MiseEnPlace->quantiteRestante =  $MiseEnPlace->quantiteRestante -  $request->quantite;
                                        $MiseEnPlace->update();  

                                        $M  = new MiseEnPlace ;
                                        $M->etatId =    $MiseEnPlace->etatId ;  
                                        $M->quantite =   $request->quantite;  
                                        $M->quantiteClient =   $request->quantite; 
                                        $M->quantiteRestante =   $request->quantite; 
                                        $M->arrivageId =    $MiseEnPlace->arrivageId;  
                                        $M->repro =  $MiseEnPlace->repro ; 
                                        $M->importateurId  = $MiseEnPlace->importateurId;
                                        $M->couvoirId  =  $request->couvoir;  
                                        $M-> userId =  Auth::user()->id;  
                                        $M->generationId = $MiseEnPlace->generationId;  
                                        $M->date =   $MiseEnPlace->date;
                                        $M->dateClient =   $MiseEnPlace->dateClient;
                                        $M->reprodelaMEP =   $MiseEnPlace->reprodelaMEP;
                                        $M->actionLast =   $MiseEnPlace->actionLast;
                                        $M->status =   0;
                                        $M->statusClient =  1 ;
                                        $M->save(); 



                            }
                          

                           Session::flash('success', 'Vente Ajouté Avec Success !');
                           return redirect()->route('Suivi.add', ['id' =>  $id]);         
                } 
                            else {
                                Session::flash('error', 'la quantité est Supperieur a celle Disponible  !');
                                return redirect()->route('Suivi.add', ['id' =>  $id]); 
                            }
            }






                else if ( $request->action == '4') {
                 
                     $typeUser=Auth::user()->type;

                     if ( $typeUser == 4) {
                        $MiseEnPlaceRepro = MiseEnPlace::where('id',$id)->first();
                        $importateur= Importateur::where('userId',Auth::user()->id)->first(); 

                        $MEP = new SuiviQ ;  
                        
                        $MEP->miseEnPlaceId =  $id; 
                        $MEP->date =   $request->date;    
                        $MEP->quantite =   $request->quantite;
                        $MEP->typeActionId =    $request->action; 
                        $MEP->detail =  $request->detail; 
                        $MEP->fichier =   $name;  
                        $MEP->save();  


                         
                        
                       
                        $MiseEnPlace = new MiseEnPlace ;
                        $MiseEnPlace->etatId =   5;  
                        $MiseEnPlace->quantite =   $request->quantite;  
                        $MiseEnPlace->reprodelaMEP =  $id; 
                        $MiseEnPlace->quantiteClient =   $request->quantite; 
                        $MiseEnPlace->quantiteRestante =   $request->quantite; 
                        $MiseEnPlace->arrivageId =    $MiseEnPlaceRepro->arrivageId;  
                        $MiseEnPlace->repro =  1; 
                        $MiseEnPlace->importateurId  = $importateur->id;
                        $MiseEnPlace->couvoirId  =  $request->couvoir;  
                        $MiseEnPlace-> userId =  Auth::user()->id;  
                        $MiseEnPlace->generationId = $request->generation;  
                        $MiseEnPlace->date =   $request->date;
                        $MiseEnPlace->dateClient =   $request->date;
                        $MiseEnPlace->status =   0;
                        $MiseEnPlace->statusClient =  1 ;
                        $MiseEnPlace->save(); 


                     

                     }

                      if ( $typeUser == 3) {
                        $client= Client::where('userId',Auth::user()->id)->first();

                        $MiseEnPlace = new MiseEnPlace ;
                        $MiseEnPlace->quantite =   $request->quantite; 
                        $MiseEnPlace->reprodelaMEP =  $id;  
                        $MiseEnPlace->quantiteClient =   $request->quantite; 
                        $MiseEnPlace->quantiteRestante =   $request->quantite; 
                        $MiseEnPlace->arrivageId =    $MiseEnPlaceRepro->arrivageId;  
                        $MiseEnPlace->repro =  1; 
                        $MiseEnPlace->clientId  = $client->id;
                        $MiseEnPlace->couvoirId  =  $request->couvoir;  
                        $MiseEnPlace-> userId =  Auth::user()->id;  
                        $MiseEnPlace->date =   $request->date;
                        $MiseEnPlace->dateClient =   $request->date;
                        $MiseEnPlace->generationId = $request->generation;  
                        $MiseEnPlace->status =   0;
                        $MiseEnPlace->statusClient =  1 ;
                        $MiseEnPlace->save(); 


                        $MEP = new SuiviQ ;  
                        $MEP->miseEnPlaceId =  $MiseEnPlace->id; 
                        $MEP->reprodelaMEP =  $id; 
                        $MEP->date =   $request->date;    
                        $MEP->quantite =   $request->quantite;
                        $MEP->typeActionId =    $request->action; 
                        $MEP->detail =  $request->detail; 
                        $MEP->fichier =   $name;  
                        $MEP->save();  



                     }

 

             
          

                }


                


                else {
                
                $MEP = new SuiviQ ;  
                $MEP->miseEnPlaceId =  $id; 
                $MEP->date =   $request->date;    
                $MEP->quantite =   $request->quantite;
                $MEP->maladieId =   $request->maladie;
                $MEP->typeActionId =    $request->action; 
                $MEP->vaccinationId =   $request->vaccination; 
                $MEP->detail =  $request->detail;
                $MEP->abattoir =   $request->abattoir;   
                $MEP->fichier =   $name;  
                $MEP->save();  

                
                $MiseEnPlace = MiseEnPlace::where('id',  $id)->first();
                $MiseEnPlace->quantiteRestante =  $MiseEnPlace->quantiteRestante -  $request->quantite;  
                $MiseEnPlace->save();  

                }
 

                                            }
                                        } 
                                

                                
                    Session::flash('success', 'Suivi Hebdomadaire Ajouter Avec Success  !');
                    return redirect()->route('Suivi.add', ['id' =>  $id]);     

                                    } 







                                    
                                    else{ 
                                        Session::flash('error', 'Le Fichier Preuve Est Obligatoire  !');
                                        return redirect()->route('Suivi.add', ['id' =>  $id]); 
                                       }

            }


 public function cycle_Update (Request $request , $id) {
 
            $niceNames = [
            'cycle' => 'cycle',
            ];

            $rules = [              
                'cycle' => 'required|max:100',             
            ]; 
        
        $validator = Validator::make($request->all(), $rules);  
        $validator->setAttributeNames($niceNames); 
        if ($validator->fails()) {
            return $validator->messages();
        }

        $mise = MiseEnPlace::findOrFail($id);
        $mise->etatId =  $request->cycle ;  
        $mise->update(); 
 
        Session::flash('success', 'Cycle Modifier Avec Succes  !');
        return redirect()->route('cycle', ['id' =>  $id] ); 
            
            

     }



}
