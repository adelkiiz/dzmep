@extends('user.layout.appImportateur')

@section('content')

 

  <main class="app-main mt-5" id="main" tabindex="-1">
        <!--begin::App Content Header-->
 
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->


         
            <div class="row mx-auto">   
              <!--begin::Col-->
              <div class="col-lg-3 col-6  mx-auto">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3>{{ $countDemandeDerogations}}</h3>

                    <p class='font-weight-bold'>Demande de Dérogations</p>
                  </div> 
                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                      <!-- Contour du journal -->
                      <rect x="3" y="4" width="18" height="16" rx="2" ry="2" stroke="currentColor" stroke-width="1.5" fill="none"/> 
                      <!-- Bandeau du haut -->
                      <rect x="5" y="6" width="8" height="2" rx="0.5" fill="currentColor"/> 
                      <!-- Colonne gauche (image ou gros titre) -->
                      <rect x="5" y="10" width="6" height="8" rx="1" fill="currentColor"/>
                      
                      <!-- Lignes de la colonne droite -->
                      <rect x="12.5" y="10" width="6.5" height="1.5" rx="0.5" fill="currentColor"/>
                      <rect x="12.5" y="13" width="6.5" height="1.5" rx="0.5" fill="currentColor"/>
                      <rect x="12.5" y="16" width="6.5" height="1.5" rx="0.5" fill="currentColor"/>
                    </svg> 
                  <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                      Afficher Plus de Détail <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6  mx-auto">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3>{{$pourcentage}}<sup class="fs-5">%</sup></h3>

                    <p class='font-weight-bold' >Dérogation Délivré </p>
                  </div>
               <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M6 2a2 2 0 0 0-2 2v16c0 1.105.895 2 2 2h12a2 2 0 0 0 2-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5z"/>
              </svg>

                  <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                      Afficher Plus de Détail <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
              
              <!--end::Col-->
              <div class="col-lg-3 col-6  mx-auto">
                <!--begin::Small Box Widget 4-->
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3>{{$countClients}}</h3> 
                    <p class='font-weight-bold' >Clients</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z"></path>
                  </svg>
                  <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                     Afficher Plus de Détail <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 4-->
              </div>
              <!--end::Col-->
           </div>
            <!--end::Row-->



 <div class="row mt-3 mb-5 text-center font-weight-bold">

  <div class=" mt-3 mb-3"> <center>  <strong class='mb-3'> Quantité Vivante Disponible </strong> </center> </div>

@if (isset($MEPgenerations))

@foreach($MEPgenerations as $MEPgeneration)
@if($MEPgeneration->generationId == '1')
 
            <div class="col-md-4">
                <div class="card card-dark">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">Grande Parentale</h3> 
                    <!-- /.card-tools -->
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">{{$MEPgeneration->total_quantity}}</div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
 
@elseif ($MEPgeneration->generationId == '2')   
 
            <div class="col-md-4">
                <div class="card card-light">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold ">Parentale</h3>
 
                    <!-- /.card-tools -->
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">{{$MEPgeneration->total_quantity}}</div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
              
@else            
            <div class="col-md-4">
                <div class="card card-secondary">
                  <div class="card-header">
                    <h3 class="card-title font-weight-bold">Commerciaux (Poulet chair)</h3>

 
                    <!-- /.card-tools -->
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">{{$MEPgeneration->total_quantity}}</div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
           
@endif
@endforeach
@endif

 </div>


 <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                   <center>  <strong> Statistique Importation </strong> </center> 

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <!--begin::Row-->
                    <div class="row">
                       

                      <div class="col-md-8">
                          <p class="text-center">
                              <strong>Arrivage Année {{ $year }} et Année {{ $lastYear }}</strong>
                          </p>
                          <div id="sales-chart" style="min-height: 250px;"></div>
                      </div>

                      <!-- /.col -->
                        <div class="col-md-4">
                          <p class="text-center">
                            <strong>Répartition par Souche ({{ $year }})</strong>
                          </p>
                          @foreach($progressSouche as $index => $item)
                            @php
                              $pourcentage = $totalArrivages > 0 ? round(($item->total / $totalArrivages) * 100, 1) : 0;
                              $colors = ["primary","danger","success","warning","info","secondary"];
                              $color = $colors[$index % count($colors)];
                            @endphp
                            <div class="progress-group mb-3">
                              {{ $item->souche }}
                              <span class="float-end"><b>{{ $pourcentage }}%</b></span>
                              <div class="progress progress-sm">
                                <div class="progress-bar text-bg-{{ $color }}" style="width: {{ $pourcentage }}%"></div>
                              </div>
                            </div>
                          @endforeach
                        </div>

 

                         
                      </div>
                      <!-- /.col -->
                    </div>
                    <!--end::Row-->
                  </div>
                  
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col -->
            </div>
 



 <div class="row">
              <div class="col-lg-6"> 

              
<div class="card mb-4">
  <div class="card-header border-0">
    <div class="d-flex justify-content-between">
      <h3 class="card-title font-weight-bold">  
        <span class="text-dark font-weight-bold">Poulet Chair</span>
        (<span class="text-primary font-weight-bold">Reproduction</span> /
         <span class="text-warning font-weight-bold">Abattage</span> /
         <span class="text-success font-weight-bold">Réforme</span> /
         <span class="text-danger font-weight-bold">Vaccination</span>)
      </h3>
      <a href="javascript:void(0);" class="link-primary">View Report</a>
    </div>
  </div>

  <div class="card-body">
    <div id="poulet-chair-chart" style="min-height: 350px;"></div>
  </div>
 



   
</div>

               

    <div class="card mb-4">
            <div class="card-header border-0">
                  <div class="d-flex justify-content-between">
                    <h3 class="card-title font-weight-bold">  
                      <spane class="text-dark font-weight-bold" >Pays d'Importation ({{ $year }}) </spane>   
                    </h3>
                    <a href="javascript:void(0);" class="link-primary">View Report</a>
                  </div>
            </div>
      <div class="card-body">
        <div class="d-flex justify-content-between">
         <div id="map" style="height: 500px;"></div>
        </div>

        <div class="card-footer text-center mt-3">
            <h6 class="mb-2">🌍 Top 3 des pays d'Importation ({{ $year }})</h6>
            <ul class="list-unstyled">
                @foreach($top3Pays as $pays)
                    <li>
                        <strong>{{ $pays['name'] }}</strong> : 
                        {{ number_format($pays['pourcentage'], 2) }}% ({{ $pays['total'] }})
                    </li>
                @endforeach
            </ul>
        </div>
 
      </div>
    </div>

 <div class="card mb-4">
  <div class="card-header">
    <h3 class="card-title font-weight-bold ">Top 10 Importateurs</h3>
  </div>
  <div class="card-body p-0">
    <table class="table table-sm" role="table">
      <thead>
        <tr> 
          <th class='col-4'>Importateur</th>
          <th class='col-3'>Total Arrivages</th>
          <th class='col-5' style="width: 40px">Qte Arrivée / Qte Dérogation</th>
        </tr>
      </thead>
      <tbody>
        @foreach($topImportateurs as $index => $imp)
          <tr class="align-middle"> 
            <td>{{ $imp->importateur ?? 'N/A' }}</td>
            <td><b>{{ $imp->totalArrivages }}</b></td>
            <td>
              <span class="badge 
                @if($imp->pourcentage >= 80) text-bg-success
                @elseif($imp->pourcentage >= 50) text-bg-warning
                @else text-bg-danger
                @endif">
                {{ $imp->pourcentage }}%
              </span>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>




              </div>
              <!-- /.col-md-6 -->
              <div class="col-lg-6">

 



<div class="card mb-4">
  <div class="card-header border-0">
    <div class="d-flex justify-content-between">
      <div class="card-title"> 
         <span class='font-weight-bold' >  Mises en Place de l'Année ( {{ date('Y'); }} )</span>
      </div>
      <a href="javascript:void(0);" class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
        Voir Rapport
      </a>
    </div>
  </div>


  <div class="card-body">
    <div class="d-flex">
      <div> 
        <span class="font-weight-bold text-primary" >Declaration Importateur : {{ $totals->totalImportateur }}</span>
        </br>
        <span class="font-weight-bold" style='color:#eebdbdff;' >Declaration client : {{ $totals->totalClient }}</span>  
      </div>
    </div>

    <!-- Graphe -->
    <div class="position-relative mb-4">
      <div id="mise-chart" style="min-height: 215px;"></div>
    </div>
  </div>
</div>

 








<div class="card mb-4">
  
  <div class="card-body">
    <div id="pie-chart" style="min-height: 300px;"></div>
  </div>
</div>






              <!-- /.col-md-6 -->
            </div>


      </main>

      
<script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>       







<script>
document.addEventListener("DOMContentLoaded", function () {

    // === GRAPHE 1 : Courbe MiseEnPlace ===
    var lineOptions = {
        series: [
            { name: "Clients", data: @json($clients) },
            { name: "Importateurs", data: @json($importateurs) }
        ],
        chart: {
            type: 'line',
            height: 350
        },
        xaxis: {
            categories: @json($months)
        },
        title: {
            text: "Mises en Place par Mois ({{ $year }})"
        }
    };
    new ApexCharts(document.querySelector("#line-chart"), lineOptions).render();

    // === GRAPHE 2 : Pie Chart Arrivages par Génération ===
    var pieOptions = {
        series: @json($series),
        chart: {
            type: 'pie',
            height: 350
        },
        labels: @json($labels),
       title: {
            text: "Mises En Place par Génération ({{ $year }})"
        }
    };
    new ApexCharts(document.querySelector("#pie-chart"), pieOptions).render();
});
</script>








<script>
  document.addEventListener("DOMContentLoaded", function () {
      var chartData = @json($chartData);

      var months = chartData.map(item => "Mois " + item.month);
      var clients = chartData.map(item => item.totalClient);
      var importateurs = chartData.map(item => item.totalImportateur);

      var options = {
          series: [
              {
                  name: "Clients",
                  data: clients
              },
              {
                  name: "Importateurs",
                  data: importateurs
              }
          ],
          chart: {
              type: "line",
              height: 250,
              toolbar: { show: false }
          },
          colors: ["#0d6efd", "#adb5bd"],
          stroke: {
              width: 4,
              curve: "smooth"
          },
          markers: {
              size: 5,
              hover: { size: 7 }
          },
          xaxis: {
              categories: months
          },
          legend: {
              position: 'top'
          }
      };

      var chart = new ApexCharts(document.querySelector("#chart"), options);
      chart.render();
  });
</script>

<script>
  var options = {
    series: [
      {
        name: "Mises en Place Clients",
        data: @json($clients)
      },
      {
        name: "Mises en Place Importateurs",
        data: @json($importateurs)
      }
    ],
    chart: {
      type: "line",
      height: 200,
      toolbar: { show: false }
    },
    colors: ["#0d6efd", "#eebdbdff"],
    stroke: {
      width: 5,
      curve: "smooth",
      opacity: [1 , 0.15]
    },
    markers: {
      size: 4,
      strokeWidth: 2,
      hover: { size: 6 }
    },
    grid: {
      borderColor: "#e7e7e7",
      row: {
        colors: ["#f3f3f3", "transparent"],
        opacity: 0.5
      }
    },
    xaxis: {
      categories: @json($months)
    },
    legend: { show: true }
  };

  var chart = new ApexCharts(document.querySelector("#mise-chart"), options);
  chart.render();
</script>

<script>

  // === GRAPHE 3 : Arrivage Année N et N-1 ===


document.addEventListener("DOMContentLoaded", function () {
    var options = {
        series: [{
            name: "Année {{ $year }}",
            data: @json($arrivagesCurrentData)
        }, {
            name: "Année {{ $lastYear }}",
            data: @json($arrivagesLastData)
        }],
        chart: {
            height: 250,
            type: 'line',
            toolbar: { show: false }
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        xaxis: {
            categories: @json(array_values($monthsFull))
        },
        colors: ['#0d6efd', '#ffc107'],
        legend: {
            position: 'top'
        }
    };

    var chart = new ApexCharts(document.querySelector("#sales-chart"), options);
    chart.render();
});
</script>
 




<script>
  // === Nouveau : Graphe Poulet Chair - Suivi des 4 types d’action ===
  var options = {
    chart: {
      type: 'bar',            // <-- passage à des barres
      height: 350,
      toolbar: { show: false }
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: '55%',   // largeur des colonnes
        endingShape: 'rounded'
      }
    },
    dataLabels: {
      enabled: false
    },
    stroke: {
      show: true,
      width: 1,
      colors: ['transparent']
    },
    series: @json($seriesData),            // 4 séries (Abattage, Réforme, Vaccination, Reproduction)
    colors: ['#FFC107', '#28A745', '#DC3545', '#007BFF'], // garde tes couleurs
    xaxis: {
      categories: @json($monthsActions),   // utilise monthsActions (évite collision avec months)
      title: { text: 'Mois' }
    },
    yaxis: {
      title: { text: 'Quantité (unités)' }
    },
    fill: {
      opacity: 1
    },
    tooltip: {
      y: {
        formatter: function (val) {
          return val + " unités";
        }
      }
    },
    legend: {
      position: 'top',
      horizontalAlign: 'center'
    },
    responsive: [{
      breakpoint: 768,
      options: {
        plotOptions: {
          bar: {
            columnWidth: '70%'
          }
        }
      }
    }]
  };

  var chart = new ApexCharts(document.querySelector("#poulet-chair-chart"), options);
  chart.render();
</script>


<script src="{{ asset('assets/js/jsvectormap.min.js') }}"></script>
<script src="{{ asset('assets/js/world.js') }}"></script>

<script>
    // Données envoyées depuis Laravel
    var arrivagesParPays = @json($arrivagesParPays);

    // Création de la map
    var map = new jsVectorMap({
        selector: "#map",
        map: "world",
        backgroundColor: "transparent",
        regionStyle: {
            initial: {
                fill: "#e0e0e0"
            }
        },
        series: {
            regions: [{
                values: arrivagesParPays,
                scale: ["#E0E0E0", "#004d00"],
                normalizeFunction: "linear"
            }]
        },
        onRegionTooltipShow: function(event, tooltip, code){
            let quantite = arrivagesParPays[code] || 0;
            tooltip.text(`${tooltip.text()} \n Quantité importée : ${quantite}`);
        }
    });
</script>


@endsection