@extends('layouts.kaiadmin')

@section('title', 'Fiche Apprenti')

@section('content')

{{-- Messages --}}
@if(session('success'))
<div class="alert alert-success rounded-3">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}
</div>
@endif

{{-- Header --}}
<div class="d-flex align-items-center pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Fiche Apprenti</h3>
    </div>
    <div>
        <a href="{{ route('suivis.index', $apprenti->id) }}"
            class="btn btn-info btn-round">
            <i class="fas fa-calendar me-2"></i>
            Suivi mensuel
        </a>

    </div>
    <div class="ms-md-auto d-flex gap-2">
        <a href="{{ route('apprentis.edit', $apprenti->id) }}"
            class="btn btn-warning btn-round">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('apprentis.index') }}"
            class="btn btn-secondary btn-round">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>

<div class="row">

    {{-- Colonne gauche — Photo + infos rapides --}}
    <div class="col-md-4">
        <div class="card card-round text-center mb-4">
            <div class="card-body py-5">

                {{-- Photo --}}
                @if($apprenti->photo)
                <img src="{{ Storage::url($apprenti->photo) }}"
                    class="rounded-circle mb-3"
                    style="width:120px;height:120px;object-fit:cover;" />
                @else
                <div class="mx-auto mb-3 d-flex align-items-center
                                justify-content-center rounded-circle bg-primary"
                    style="width:120px;height:120px;">
                    <span class="text-white fw-bold" style="font-size:48px;">
                        {{ strtoupper(substr($apprenti->prenom, 0, 1)) }}
                    </span>
                </div>
                @endif

                {{-- Nom --}}
                <h4 class="fw-bold">
                    {{ $apprenti->nom }} {{ $apprenti->prenom }}
                </h4>
                <p class="text-muted">{{ $apprenti->specialite }}</p>
                <p class="text-muted">{{ $apprenti->niveau }}</p>

                {{-- Statut --}}
                @if($apprenti->statut === 'actif')
                <span class="badge badge-success px-3 py-2">Actif</span>
                @else
                <span class="badge badge-danger px-3 py-2">Inactif</span>
                @endif

            </div>
        </div>
    </div>

    {{-- Colonne droite --}}
    <div class="col-md-8">

        {{-- Informations personnelles --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-user me-2"></i>
                    Informations personnelles
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="text-muted mb-1">Date de naissance</p>
                        <p class="fw-bold">
                            {{ \Carbon\Carbon::parse($apprenti->date_naissance)->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="text-muted mb-1">Téléphone</p>
                        <p class="fw-bold">{{ $apprenti->telephone }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="text-muted mb-1">Email</p>
                        <p class="fw-bold">{{ $apprenti->email }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="text-muted mb-1">Formation</p>
                        <p class="fw-bold">{{ $apprenti->formation }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contrat actuel --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">
                        <i class="fas fa-file-contract me-2"></i>
                        Contrat
                    </div>
                    <div class="card-tools">
                        <a href="{{ route('contrats.create', $apprenti->id) }}"
                            class="btn btn-primary btn-round btn-sm">
                            <i class="fas fa-plus me-1"></i>
                            Nouveau contrat
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">

                @if($apprenti->contratActif)
                {{-- Contrat actif --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="text-muted mb-1">Type</p>
                        <p class="fw-bold">
                            {{ $apprenti->contratActif->type_contrat }}
                        </p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted mb-1">Date début</p>
                        <p class="fw-bold">
                            {{ \Carbon\Carbon::parse($apprenti->contratActif->date_debut)->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted mb-1">Date fin</p>
                        <p class="fw-bold">
                            {{ \Carbon\Carbon::parse($apprenti->contratActif->date_fin)->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="text-muted mb-1">Statut</p>
                        <span class="badge badge-success">Actif</span>
                    </div>

                    {{-- CV --}}
                    @if($apprenti->contratActif->cv)
                    <div class="col-md-6 mb-3">
                        <p class="text-muted mb-1">CV</p>
                        <a href="{{ Storage::url($apprenti->contratActif->cv) }}"
                            target="_blank"
                            class="btn btn-outline-primary btn-sm btn-round">
                            <i class="fas fa-file-pdf me-1"></i>
                            Voir CV
                        </a>
                    </div>
                    @endif

                    {{-- Supprimer contrat --}}
                    <div class="col-md-12">
                        <form action="{{ route('contrats.destroy', $apprenti->contratActif->id) }}"
                            method="POST"
                            onsubmit="return confirm('Supprimer ce contrat ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn btn-danger btn-sm btn-round">
                                <i class="fas fa-trash me-1"></i>
                                Supprimer le contrat
                            </button>
                        </form>
                    </div>
                </div>

                @else
                {{-- Pas de contrat --}}
                <div class="text-center py-3">
                    <i class="fas fa-file-contract fa-2x text-muted mb-2"></i>
                    <p class="text-muted">Aucun contrat actif</p>
                    <a href="{{ route('contrats.create', $apprenti->id) }}"
                        class="btn btn-primary btn-round btn-sm">
                        <i class="fas fa-plus me-2"></i>
                        Ajouter un contrat
                    </a>
                </div>
                @endif

            </div>
        </div>

        {{-- Historique contrats --}}
        @if($apprenti->contrats->count() > 1)
        <div class="card card-round mb-4">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-history me-2"></i>
                    Historique des contrats
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Type</th>
                                <th>Début</th>
                                <th>Fin</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($apprenti->contrats as $contrat)
                            <tr>
                                <td>{{ $contrat->type_contrat }}</td>
                                <td>{{ \Carbon\Carbon::parse($contrat->date_debut)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($contrat->date_fin)->format('d/m/Y') }}</td>
                                <td>
                                    @if($contrat->statut === 'actif')
                                    <span class="badge badge-success">Actif</span>
                                    @elseif($contrat->statut === 'terminé')
                                    <span class="badge badge-danger">Terminé</span>
                                    @else
                                    <span class="badge badge-warning">En attente</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection