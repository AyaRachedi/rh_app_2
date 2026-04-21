@extends('layouts.kaiadmin')
@section('title', 'Dashboard')
@section('content')

{{-- Header --}}
<div class="d-flex align-items-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Dashboard</h3>
        <h6 class="op-7 mb-2">
            Bienvenue {{ auth()->user()->name }}
            @if(auth()->user()->isAdmin())
            <span class="badge badge-danger ms-2">Admin</span>
            @else
            <span class="badge badge-info ms-2">Chargé RH</span>
            @endif
        </h6>
    </div>
    <div class="ms-md-auto">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('users.index') }}"
            class="btn btn-primary btn-round">
            <i class="fas fa-plus me-2"></i>
            Ajouter un chargé RH
        </a>
        @else
        <a href="{{ route('apprentis.create') }}"
            class="btn btn-primary btn-round">
            <i class="fas fa-plus me-2"></i>
            Ajouter un apprentis
        </a>
        @endif
    </div>
</div>

{{-- Stats Admin seulement --}}
@if(auth()->user()->isAdmin())
<div class="row mb-2">
    <div class="col-12">
        <h5 class="fw-bold text-muted">
            <i class="fas fa-users-cog me-2"></i>
            Chargés RH
        </h5>
    </div>
</div>
<div class="row mb-4">

    {{-- Total Chargés RH --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-users-cog"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Total Chargés RH</p>
                            <h4 class="card-title">{{ $totalChargesRH }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endif

{{-- Stats Apprentis --}}
<div class="row mb-2">
    <div class="col-12">
        <h5 class="fw-bold text-muted">
            <i class="fas fa-graduation-cap me-2"></i>
            Apprentis
        </h5>
    </div>
</div>
<div class="row">

    {{-- Total --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Total</p>
                            <h4 class="card-title">{{ $totalApprentis }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Actifs --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Actifs</p>
                            <h4 class="card-title">{{ $apprentisActifs }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Inactifs --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-danger bubble-shadow-small">
                            <i class="fas fa-user-times"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Inactifs</p>
                            <h4 class="card-title">{{ $apprentisInactifs }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Contrats --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-warning bubble-shadow-small">
                            <i class="fas fa-file-contract"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Contrats actifs</p>
                            <h4 class="card-title">{{ $contratsActifs }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
{{-- Stats Suivi du mois --}}
<div class="row mb-2 mt-4">
    <div class="col-12">
        <h5 class="fw-bold text-muted">
            <i class="fas fa-calendar-check me-2"></i>
            Suivi — {{ \Carbon\Carbon::create($annee, $mois)->translatedFormat('F Y') }}
        </h5>
    </div>
</div>
<div class="row">

    {{-- Présents --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Présents</p>
                            <h4 class="card-title">{{ $presents }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Absents --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-danger bubble-shadow-small">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Absents</p>
                            <h4 class="card-title">{{ $absents }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Justifiés --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-warning bubble-shadow-small">
                            <i class="fas fa-exclamation"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Justifiés</p>
                            <h4 class="card-title">{{ $justifies }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Retards --}}
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-icon">
                        <div class="icon-big text-center icon-info bubble-shadow-small">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Retards</p>
                            <h4 class="card-title">{{ $retards }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Tableau derniers apprentis --}}
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card card-round">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Derniers apprentis ajoutés
                    </div>
                    <div class="card-tools">
                        <a href="{{ route('apprentis.index') }}"
                            class="btn btn-primary btn-round btn-sm">
                            Voir tout
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Apprenti</th>
                                <th>Spécialité</th>
                                <th>Niveau</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Apprenti::latest()->take(5)->get() as $apprenti)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($apprenti->photo)
                                        <img src="{{ Storage::url($apprenti->photo) }}"
                                            class="avatar-img rounded-circle me-3"
                                            style="width:40px;height:40px;object-fit:cover;" />
                                        @else
                                        <div class="avatar me-3">
                                            <span class="avatar-title rounded-circle bg-primary">
                                                {{ strtoupper(substr($apprenti->prenom, 0, 1)) }}
                                            </span>
                                        </div>
                                        @endif
                                        <div>
                                            <p class="mb-0 fw-bold">
                                                {{ $apprenti->nom }} {{ $apprenti->prenom }}
                                            </p>
                                            <small class="text-muted">
                                                {{ $apprenti->email }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $apprenti->specialite }}</td>
                                <td>{{ $apprenti->niveau }}</td>
                                <td class="text-center">
                                    @if($apprenti->statut === 'actif')
                                    <span class="badge badge-success">Actif</span>
                                    @else
                                    <span class="badge badge-danger">Inactif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('apprentis.show', $apprenti->id) }}"
                                        class="btn btn-info btn-sm btn-round">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <p class="text-muted">Aucun apprenti pour l'instant</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

{{-- Message erreur accès refusé --}}
@if(session('error'))
<div class="alert alert-danger rounded-3">
    <i class="fas fa-exclamation-triangle me-2"></i>
    {{ session('error') }}
</div>
@endif