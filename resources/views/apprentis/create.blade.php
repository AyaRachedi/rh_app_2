@extends('layouts.kaiadmin')

@section('title', 'Ajouter un Apprenti')

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Ajouter un Apprenti</h3>
    </div>
    <div class="ms-md-auto">
        <a href="{{ route('apprentis.index') }}"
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
<form action="{{ route('apprentis.store') }}"
      method="POST"
      enctype="multipart/form-data">
@csrf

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
                           value="{{ old('nom') }}"
                           placeholder="Nom de l'apprenti"
                           required />
                </div>

                {{-- Prénom --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Prénom *</label>
                    <input type="text"
                           name="prenom"
                           class="form-control"
                           value="{{ old('prenom') }}"
                           placeholder="Prénom de l'apprenti"
                           required />
                </div>

                {{-- Date naissance --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Date de naissance *</label>
                    <input type="date"
                           name="date_naissance"
                           class="form-control"
                           value="{{ old('date_naissance') }}"
                           required />
                </div>

                {{-- Téléphone --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Téléphone *</label>
                    <input type="text"
                           name="telephone"
                           class="form-control"
                           value="{{ old('telephone') }}"
                           placeholder="0555 00 00 00"
                           required />
                </div>

                {{-- Email --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Email *</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="exemple@email.com"
                           required />
                </div>

                {{-- Statut --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Statut *</label>
                    <select name="statut" class="form-control" required>
                        <option value="actif" {{ old('statut') == 'actif' ? 'selected' : '' }}>
                            Actif
                        </option>
                        <option value="inactif" {{ old('statut') == 'inactif' ? 'selected' : '' }}>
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
                           value="{{ old('specialite') }}"
                           placeholder="Ex: Informatique"
                           required />
                </div>

                {{-- Niveau --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Niveau *</label>
                    <select name="niveau" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        <option value="BTS" {{ old('niveau') == 'BTS' ? 'selected' : '' }}>BTS</option>
                        <option value="Licence" {{ old('niveau') == 'Licence' ? 'selected' : '' }}>Licence</option>
                        <option value="Master" {{ old('niveau') == 'Master' ? 'selected' : '' }}>Master</option>
                        <option value="Ingénieur" {{ old('niveau') == 'Ingénieur' ? 'selected' : '' }}>Ingénieur</option>
                    </select>
                </div>

                {{-- Formation --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Formation *</label>
                    <input type="text"
                           name="formation"
                           class="form-control"
                           value="{{ old('formation') }}"
                           placeholder="Ex: Développement Web"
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
            <div class="col-md-6">
                <label class="form-label fw-bold">Photo de l'apprenti</label>
                <input type="file"
                       name="photo"
                       class="form-control"
                       accept="image/*" />
                <small class="text-muted">JPG, PNG — max 2MB</small>
            </div>
        </div>
    </div>

    {{-- Boutons --}}
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-round">
            <i class="fas fa-save me-2"></i>
            Enregistrer
        </button>
        <a href="{{ route('apprentis.index') }}"
           class="btn btn-secondary btn-round">
            <i class="fas fa-times me-2"></i>
            Annuler
        </a>
    </div>

</form>

@endsection
