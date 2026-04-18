@extends('layouts.kaiadmin')

@section('title', 'Dashboard - Mon App RH')

@section('content')

{{-- Page Header --}}
<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Dashboard</h3>
        <h6 class="op-7 mb-2">Bienvenue sur votre application RH</h6>
    </div>
    <div class="ms-md-auto py-2 py-md-0">
        <a href="#" class="btn btn-label-info btn-round me-2">Gérer</a>
        <a href="#" class="btn btn-primary btn-round">Ajouter un employé</a>
    </div>
</div>

{{-- Cartes Statistiques --}}
<div class="row">
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Employés</p>
                            <h4 class="card-title">150</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-info bubble-shadow-small">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Présents</p>
                            <h4 class="card-title">132</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                            <i class="fas fa-briefcase"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Départements</p>
                            <h4 class="card-title">12</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-secondary bubble-shadow-small">
                            <i class="far fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Congés en cours</p>
                            <h4 class="card-title">8</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Graphique + Ventes --}}
<div class="row">
    <div class="col-md-8">
        <div class="card card-round">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Statistiques des employés</div>
                    <div class="card-tools">
                        <a href="#" class="btn btn-label-success btn-round btn-sm me-2">
                            <span class="btn-label"><i class="fa fa-pencil"></i></span>
                            Exporter
                        </a>
                        <a href="#" class="btn btn-label-info btn-round btn-sm">
                            <span class="btn-label"><i class="fa fa-print"></i></span>
                            Imprimer
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container" style="min-height: 375px">
                    <canvas id="statisticsChart"></canvas>
                </div>
                <div id="myChartLegend"></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-primary card-round">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">Recrutements ce mois</div>
                </div>
                <div class="card-category">1 - 30 {{ date('F Y') }}</div>
            </div>
            <div class="card-body pb-0">
                <div class="mb-4 mt-2">
                    <h1>+24</h1>
                </div>
                <div class="pull-in">
                    <canvas id="dailySalesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="card card-round">
            <div class="card-body pb-0">
                <div class="h1 fw-bold float-end text-primary">+5%</div>
                <h2 class="mb-2">17</h2>
                <p class="text-muted">Employés en ligne</p>
                <div class="pull-in sparkline-fix">
                    <div id="lineChart"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tableau des derniers employés --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-round">
            <div class="card-header">
                <div class="card-head-row card-tools-still-right">
                    <h4 class="card-title">Derniers employés ajoutés</h4>
                    <div class="card-tools">
                        <a href="#" class="btn btn-primary btn-round btn-sm">
                            <i class="fa fa-plus me-1"></i> Ajouter
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nom</th>
                                <th>Département</th>
                                <th class="text-center">Poste</th>
                                <th class="text-center">Date d'entrée</th>
                                <th class="text-center">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Ahmed Benali</td>
                                <td>Informatique</td>
                                <td class="text-center">Développeur</td>
                                <td class="text-center">01/04/2026</td>
                                <td class="text-center">
                                    <span class="badge badge-success">Actif</span>
                                </td>
                            </tr>
                            <tr>
                                <td>Sara Mansouri</td>
                                <td>RH</td>
                                <td class="text-center">Responsable RH</td>
                                <td class="text-center">15/03/2026</td>
                                <td class="text-center">
                                    <span class="badge badge-success">Actif</span>
                                </td>
                            </tr>
                            <tr>
                                <td>Karim Hadj</td>
                                <td>Finance</td>
                                <td class="text-center">Comptable</td>
                                <td class="text-center">10/03/2026</td>
                                <td class="text-center">
                                    <span class="badge badge-warning">Congé</span>
                                </td>
                            </tr>
                            <tr>
                                <td>Nadia Bouzid</td>
                                <td>Marketing</td>
                                <td class="text-center">Designer</td>
                                <td class="text-center">01/03/2026</td>
                                <td class="text-center">
                                    <span class="badge badge-success">Actif</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>
<script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('assets/js/demo.js') }}"></script>

<script>
    // Mini chart en bas à droite
    $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
    });
</script>
@endpush