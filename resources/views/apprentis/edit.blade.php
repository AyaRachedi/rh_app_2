@extends('layouts.kaiadmin')

@section('title', 'Modifier un Apprenti')

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Modifier l'Apprenti</h3>
        <h6 class="op-7 mb-2">{{ $apprenti->nom }} {{ $apprenti->prenom }}</h6>
    </div>
    <div class="ms-md-auto">
        <a href="{{ route('apprentis.show', $apprenti->id) }}"
           class="btn btn-secondary btn-round">
            <i class="fas fa-arrow-left me-2"></i>
            Retour
        </a>
    </div>
</div>

{{-- Erreurs --}}
@if($errors->any())
    <div class="alert alert-danger rounded-3">
        @foreach($errors->all() as $error)
            <div><i class="fas fa-times me-2"></i>{{ $error }}</div>
        @endforeach
    </div>
@endif

{{-- Formulaire --}}
<form action="{{ route('apprentis.update', $apprenti->id) }}"
      method="POST"
      enctype="multipart/form-data">
@csrf
@method('PUT')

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

                {{-- Nom --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nom *</label>
                    <input type="text"
                           name="nom"
                           class="form-control"
                           value="{{ old('nom', $apprenti->nom) }}"
                           required />
                </div>

                {{-- Prénom --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Prénom *</label>
                    <input type="text"
                           name="prenom"
                           class="form-control"
                           value="{{ old('prenom', $apprenti->prenom) }}"
                           required />
                </div>

                {{-- Date naissance --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Date de naissance *</label>
                    <input type="date"
                           name="date_naissance"
                           class="form-control"
                           value="{{ old('date_naissance', $apprenti->date_naissance) }}"
                           required />
                </div>

                {{-- Téléphone --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Téléphone *</label>
                    <input type="text"
                           name="telephone"
                           class="form-control"
                           value="{{ old('telephone', $apprenti->telephone) }}"
                           required />
                </div>

                {{-- Email --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email *</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $apprenti->email) }}"
                           required />
                </div>

                {{-- Statut --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Statut *</label>
                    <select name="statut" class="form-control" required>
                        <option value="actif"
                            {{ $apprenti->statut == 'actif' ? 'selected' : '' }}>
                            Actif
                        </option>
                        <option value="inactif"
                            {{ $apprenti->statut == 'inactif' ? 'selected' : '' }}>
                            Inactif
                        </option>
                    </select>
                </div>

            </div>
        </div>
    </div>

    {{-- Formation --}}
    <div class="card card-round mb-4">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-graduation-cap me-2"></i>
                Formation
            </div>
        </div>
        <div class="card-body">
            <div class="row">

                {{-- Spécialité --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Spécialité *</label>
                    <input type="text"
                           name="specialite"
                           class="form-control"
                           value="{{ old('specialite', $apprenti->specialite) }}"
                           required />
                </div>

                {{-- Niveau --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Niveau *</label>
                    <select name="niveau" class="form-control" required>
                        <option value="BTS"
                            {{ $apprenti->niveau == 'BTS' ? 'selected' : '' }}>BTS</option>
                        <option value="Licence"
                            {{ $apprenti->niveau == 'Licence' ? 'selected' : '' }}>Licence</option>
                        <option value="Master"
                            {{ $apprenti->niveau == 'Master' ? 'selected' : '' }}>Master</option>
                        <option value="Ingénieur"
                            {{ $apprenti->niveau == 'Ingénieur' ? 'selected' : '' }}>Ingénieur</option>
                    </select>
                </div>

                {{-- Formation --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Formation *</label>
                    <input type="text"
                           name="formation"
                           class="form-control"
                           value="{{ old('formation', $apprenti->formation) }}"
                           required />
                </div>

            </div>
        </div>
    </div>

    {{-- Photo --}}
    <div class="card card-round mb-4">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-image me-2"></i>
                Photo
            </div>
        </div>
        <div class="card-body">
            <div class="row align-items-center">

                {{-- Photo actuelle --}}
                @if($apprenti->photo)
                    <div class="col-md-2 mb-3">
                        <img src="{{ Storage::url($apprenti->photo) }}"
                             class="rounded-circle"
                             style="width:80px;height:80px;object-fit:cover;" />
                    </div>
                @endif

                {{-- Nouvelle photo --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        {{ $apprenti->photo ? 'Changer la photo' : 'Ajouter une photo' }}
                    </label>
                    <input type="file"
                           name="photo"
                           class="form-control"
                           accept="image/*" />
                    <small class="text-muted">
                        Laisser vide pour garder la photo actuelle
                    </small>
                </div>

            </div>
        </div>
    </div>

    {{-- Boutons --}}
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-warning btn-round">
            <i class="fas fa-save me-2"></i>
            Modifier
        </button>
        <a href="{{ route('apprentis.show', $apprenti->id) }}"
           class="btn btn-secondary btn-round">
            <i class="fas fa-times me-2"></i>
            Annuler
        </a>
    </div>

</form>

@endsection