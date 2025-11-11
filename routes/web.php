<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;
use App\Models\Client;
use App\Models\MiseEnPlace;
use App\Models\Couvoir;
use App\Models\SuiviQ;
 use App\Models\DemandeDerogation;
use App\Models\Arrivage;
use App\Models\Importateur;
use App\Models\Derogation;
use Illuminate\Support\Str;
use App\Models\Generation;
 
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController; 




Route::get('/', function () {
    return view('welcome');
});
 

Route::get('/dashboard', function () {
$year = date('Y');
    $lastYear = $year - 1;
 

$MEPgenerations = MiseEnPlace::selectRaw('SUM(quantiteRestante) as total_quantity, generationId')
                ->groupBy('generationId')
                ->get();



    // === Graphe Mises En Place ===
    $monthly = MiseEnPlace::selectRaw('MONTH(date) as month, SUM(quantiteClient) as totalClient, SUM(quantite) as totalImportateur')
        ->whereYear('date', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    $chartData = $monthly->map(function($row){
        return [
            'month' => (int)$row->month,
            'totalClient' => (int)$row->totalClient,
            'totalImportateur' => (int)$row->totalImportateur,
        ];
    })->values()->toArray();

    $totals = MiseEnPlace::selectRaw('SUM(quantiteClient) as totalClient, SUM(quantite) as totalImportateur')
        ->whereYear('date', $year)
        ->first();

    $months = array_map(function($m){
        $labels = [1=>"Jan","Fév","Mar","Avr","Mai","Juin","Juil","Août","Sep","Oct","Nov","Déc"];
        return $labels[$m];
    }, array_column($chartData, 'month'));

    $clients = array_column($chartData, 'totalClient');
    $importateurs = array_column($chartData, 'totalImportateur');





/* Graphe camembert Mep/Génération */
  $pieData = DB::table('mise_en_places')
    ->join('generations', 'mise_en_places.generationId', '=', 'generations.id')
    ->whereYear('mise_en_places.date', $year)
    ->select(
        'generations.nom as generation',
        DB::raw('SUM(mise_en_places.quantiteRestante) as total')
    )
    ->groupBy('generations.nom')
    ->orderBy('generations.nom')
    ->get();

$labels = $pieData->pluck('generation')->toArray();
$series = $pieData->pluck('total')->map(fn($v) => (int) $v)->toArray();

    // === Graphe Progress par Souche ===
    $totalArrivages = DB::table('arrivages')
        ->whereYear('arrivages.date', $year)
        ->sum('quantite');

    $progressSouche = DB::table('arrivages')
        ->leftJoin('derogations', 'arrivages.derogationId', '=', 'derogations.id')
        ->leftJoin('demande_derogations', 'derogations.demandeId', '=', 'demande_derogations.id')
        ->leftJoin('souches', 'demande_derogations.soucheId', '=', 'souches.id')
        ->whereYear('arrivages.date', $year)
        ->select(
            'souches.nom as souche',
            DB::raw('SUM(arrivages.quantite) as total')
        )
        ->groupBy('souches.nom')
        ->get();

    // === Graphe Arrivages Année Actuelle vs Année N-1 ===
    $arrivagesCurrent = DB::table('arrivages')
        ->selectRaw('MONTH(date) as month, SUM(quantite) as total')
        ->whereYear('date', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month')
        ->toArray();

    $arrivagesLast = DB::table('arrivages')
        ->selectRaw('MONTH(date) as month, SUM(quantite) as total')
        ->whereYear('date', $lastYear)
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month')
        ->toArray();

    $monthsFull = [1=>"Jan","Fév","Mar","Avr","Mai","Juin","Juil","Août","Sep","Oct","Nov","Déc"];

    $arrivagesCurrentData = [];
    $arrivagesLastData = [];
    foreach ($monthsFull as $num => $label) {
        $arrivagesCurrentData[] = $arrivagesCurrent[$num] ?? 0;
        $arrivagesLastData[] = $arrivagesLast[$num] ?? 0;
    }

    // === Top 10 Importateurs avec % ===
    $topImportateurs = DB::table('arrivages')
        ->leftJoin('derogations', 'arrivages.derogationId', '=', 'derogations.id')
        ->leftJoin('demande_derogations', 'derogations.demandeId', '=', 'demande_derogations.id')
        ->leftJoin('importateurs', 'demande_derogations.importateurId', '=', 'importateurs.id')
        ->whereYear('arrivages.date', $year)
        ->select(
            'importateurs.id as importateurId',
            'importateurs.nomSocieteFr as importateur',
            DB::raw('SUM(arrivages.quantite) as totalArrivages')
        )
        ->groupBy('importateurs.id', 'importateurs.nomSocieteFr')
        ->orderByDesc('totalArrivages')
        ->limit(10)
        ->get();

    $topImportateurs->transform(function ($item) use ($year) {
        $totalDerog = DB::table('derogations')
            ->leftJoin('demande_derogations', 'derogations.demandeId', '=', 'demande_derogations.id')
            ->where('demande_derogations.importateurId', $item->importateurId)
            ->whereYear('derogations.dateFin', $year)
            ->sum('derogations.quantite');

        $item->pourcentage = $totalDerog > 0 
            ? round(($item->totalArrivages / $totalDerog) * 100, 2) 
            : 0;

        return $item;
    });
    
    $countClients = Client::where('importateurId',Auth::user()->importateur()->id)->count();
  //  $countImportateurs = Importateur::where('importateurId',Auth::user()->importateur()->id)->count();
    $countDemandeDerogations = DemandeDerogation::count();
    $countDerogations = Derogation::count();

    if ($countDerogations > 0) {
        $pourcentage = ($countDemandeDerogations / $countDerogations) * 100;
    } else {
        $pourcentage = 0;
    }

// === Graphe Repro Local Poulet Chair === 

// conservation des calculs existants si la vue utilise reproData / qsData ailleurs
$reproMonthly = DB::table('suivi_q_s')
    ->selectRaw('MONTH(date) as month, SUM(quantite) as total')
    ->where('typeActionId', 4)
    ->whereYear('date', $year)
    ->groupBy('month')
    ->orderBy('month')
    ->pluck('total', 'month')
    ->toArray();

$qsMonthly = DB::table('suivi_q_s')
    ->selectRaw('MONTH(date) as month, SUM(quantite) as total')
    ->where('typeActionId', 1)
    ->whereYear('date', $year)
    ->groupBy('month')
    ->orderBy('month')
    ->pluck('total', 'month')
    ->toArray();

// définition des mois (si déjà défini plus haut, garder quand même, ça n'écrasera rien)
$monthsFull = [1=>"Jan","Fév","Mar","Avr","Mai","Juin","Juil","Août","Sep","Oct","Nov","Déc"];

$reproData = [];
$qsData = [];
foreach ($monthsFull as $num => $label) {
    $reproData[] = $reproMonthly[$num] ?? 0;
    $qsData[] = $qsMonthly[$num] ?? 0;
}

$totalRepro = array_sum($reproData);
$totalQs = array_sum($qsData);

// === Nouveau : Graphe Poulet Chair - Suivi des 4 types d’action ===
$actions = [
    1 => 'Abattage',
    2 => 'Réforme',
    3 => 'Vaccination',
    4 => 'Reproduction',
];

$seriesData = [];
foreach ($actions as $id => $label) {
    $monthlyData = DB::table('suivi_q_s')
        ->selectRaw('MONTH(date) as month, SUM(quantite) as total')
        ->where('typeActionId', $id)
        ->whereYear('date', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month')
        ->toArray();

    $data = [];
    foreach ($monthsFull as $num => $mLabel) {
        $data[] = $monthlyData[$num] ?? 0;
    }

    $seriesData[] = [
        'name' => $label,
        'data' => $data
    ];
}

// Définit la variable utilisée par la Blade (évite de réutiliser $months qui existe déjà)
$monthsActions = array_values($monthsFull);

    
// === Graphe Map Arrivages par Pays ===
$arrivagesPays = DB::table('arrivages')
    ->leftJoin('derogations', 'arrivages.derogationId', '=', 'derogations.id')
    ->leftJoin('demande_derogations', 'derogations.demandeId', '=', 'demande_derogations.id')
    ->leftJoin('pays', 'demande_derogations.paysProvenance', '=', 'pays.id')
    ->whereYear('arrivages.date', $year)
    ->select(
        'pays.country_code as code',
        'pays.country_enName as name',
        DB::raw('SUM(arrivages.quantite) as total')
    )
    ->groupBy('pays.country_code', 'pays.country_enName')
    ->get();

$mapData = [];
foreach ($arrivagesPays as $row) {
    if ($row->code) {
        $mapData[$row->code] = (int) $row->total;
    }
}

// ✅ Nouveau : tableau clé/valeur [ 'FR' => 1200, 'DZ' => 500, ... ]
$arrivagesParPays = DB::table('arrivages')
    ->leftJoin('derogations', 'arrivages.derogationId', '=', 'derogations.id')
    ->leftJoin('demande_derogations', 'derogations.demandeId', '=', 'demande_derogations.id')
    ->leftJoin('pays', 'demande_derogations.paysProvenance', '=', 'pays.id')
    ->whereYear('arrivages.date', $year)
    ->select(
        'pays.country_code',
        DB::raw('SUM(arrivages.quantite) as total')
    )
    ->groupBy('pays.country_code')
    ->pluck('total', 'pays.country_code')
    ->toArray();
 
$totalGlobal = $arrivagesPays->sum('total');

$top3Pays = $arrivagesPays
    ->sortByDesc('total')
    ->take(3)
    ->map(function ($row) use ($totalGlobal) {
        return [
            'name' => $row->name,
            'total' => (int) $row->total,
            'pourcentage' => $totalGlobal > 0 ? round(($row->total / $totalGlobal) * 100, 2) : 0
        ];
    });


   return view('Importateur/dashboard', compact(
    'chartData',
    'clients',
    'importateurs',
    'months',
    'totals',
    'labels',
    'series',
    'year',
    'lastYear',
    'monthsFull',
    'arrivagesCurrentData',
    'arrivagesLastData',
    'progressSouche',
    'totalArrivages',
    'topImportateurs',
    'countClients', 
    'countDemandeDerogations',
    'pourcentage',
    'reproData',
    'totalRepro',
    'qsData', 
    'totalQs',
    'mapData',
    'arrivagesPays',
    'arrivagesParPays',
    'top3Pays',
    'MEPgenerations',
    'seriesData', // ✅ ajouté
    'months' ,    // ✅ ajouté 
    'monthsActions'   // <-- ajouté
));
 
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// Mises En Places
Route::get('/MiseEnPlace', [App\Http\Controllers\ClientController::class, 'MiseEnPlace'])->name('MEP');
Route::get('/MiseEnPlace/{id}', [App\Http\Controllers\ClientController::class, 'MiseEnPlaceDetail'])->name('MEP.show');
Route::post('/MiseEnPlace/Add/{id}', [App\Http\Controllers\ClientController::class, 'MiseEnPlace_add'])->name('MiseEnPlace.add');
Route::post('/MiseEnPlace/Update/{id}', [App\Http\Controllers\ClientController::class, 'MiseEnPlace_update'])->name('MEP.update');
Route::get('/MiseEnPlaces', [App\Http\Controllers\ClientController::class, 'MiseEnPlacessss'])->name('MiseEnPlace');

///  ---   Arrivages
Route::get('/Arrivage/add/{id}', [App\Http\Controllers\ClientController::class, 'MiseEnPlaceAdd'])->name('MEP.add');
Route::post('/Arrivage/Add/{id}', [App\Http\Controllers\ClientController::class, 'Arrivage_add'])->name('Arrivage.add');
Route::get('/Arrivage/{id}', [App\Http\Controllers\ClientController::class, 'Arrivage_detail'])->name('Arrivage.detail'); 
Route::get('/Arrivages', [App\Http\Controllers\ClientController::class, 'Arrivages'])->name('Arrivage');



// Clients  
Route::get('/Client', [App\Http\Controllers\ClientController::class, 'client'])->name('Client');
Route::post('/Client/add', [App\Http\Controllers\ClientController::class, 'ImportateurClient_Add'])->name('ImportateurClient.add'); 
Route::get('/Client/carte/{id}', [App\Http\Controllers\ClientController::class, 'carteClient'])->name('client.carte');
Route::post('/Client/Update/{id}', [App\Http\Controllers\ClientController::class, 'updateClient'])->name('client.map.update');
 
// Derogations  
Route::get('/Derogation', [App\Http\Controllers\ClientController::class, 'derogation'])->name('ImportateurDerogation');
Route::post('/Derogation/add', [App\Http\Controllers\ClientController::class, 'derogation_Add'])->name('ImportateurDerogation.add');
Route::get('/Derogation/{id}', [App\Http\Controllers\ClientController::class, 'derogationUpdate'])->name('ImportateurderogationUpdate');
Route::post('/Derogation/Update/{id}', [App\Http\Controllers\ClientController::class, 'derogationUpdated'])->name('DerogationUpdate'); 



// CentreElevages  
Route::get('/CentreElevage', [App\Http\Controllers\ClientController::class, 'CentreElevage'])->name('CentreElevage');
Route::post('/CentreElevage/add', [App\Http\Controllers\ClientController::class, 'CentreElevage_Add'])->name('centre.add');


// Suivi Hebdomadaire  
Route::get('/Suivi', [App\Http\Controllers\ClientController::class, 'Suivis'])->name('MiseEnPlaceSuivi');
Route::get('/Suivi/add/{id}', [App\Http\Controllers\ClientController::class, 'Suivis_add'])->name('Suivi.add');
Route::post('/Suivi/add/{id}', [App\Http\Controllers\ClientController::class, 'suivi_add'])->name('suivi_add.pst');
Route::get('/cycle/update/{id}', [App\Http\Controllers\ClientController::class, 'cycle'])->name('cycle');
Route::post('/cycle/update/{id}', [App\Http\Controllers\ClientController::class, 'cycle_Update'])->name('cycle.update');


// Suivi Hebdomadaire 
Route::get('/Statistique', [App\Http\Controllers\ClientController::class, 'Statistique'])->name('statistique');






Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});