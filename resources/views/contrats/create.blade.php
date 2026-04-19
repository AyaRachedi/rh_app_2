@extends('layouts.kaiadmin')

@section('title', 'Nouveau Contrat')

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Nouveau Contrat</h3>
        <h6 class="op-7 mb-2">
            Apprenti :
            <strong>{{ $apprenti->nom }} {{ $apprenti->prenom }}</strong>
        </h6>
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
<form action="{{ route('contrats.store', $apprenti->id) }}"
      method="POST"
      enctype="multipart/form-data">
@csrf

    <div class="card card-round mb-4">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-file-contract me-2"></i>
                Informations du contrat
            </div>
        </div>
        <div class="card-body">
            <div class="row">

                {{-- Type contrat --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Type de contrat *</label>
                    <select name="type_contrat" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        <option value="Apprentissage"
                            {{ old('type_contrat') == 'Apprentissage' ? 'selected' : '' }}>
                            Apprentissage
                        </option>
                        <option value="Stage"
                            {{ old('type_contrat') == 'Stage' ? 'selected' : '' }}>
                            Stage
                        </option>
                        <option value="CDD"
                            {{ old('type_contrat') == 'CDD' ? 'selected' : '' }}>
                            CDD
                        </option>
                    </select>
                </div>

                {{-- Statut --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Statut *</label>
                    <select name="statut" class="form-control" required>
                        <option value="actif">Actif</option>
                        <option value="terminé">Terminé</option>
                    </select>
                </div>

                {{-- Date début --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Date début *</label>
                    <input type="date"
                           name="date_debut"
                           class="form-control"
                           value="{{ old('date_debut') }}"
                           required />
                </div>

                {{-- Date fin --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Date fin *</label>
                    <input type="date"
                           name="date_fin"
                           class="form-control"
                           value="{{ old('date_fin') }}"
                           required />
                </div>

                {{-- CV --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label fw-bold">CV (PDF)</label>
                    <input type="file"
                           name="cv"
                           class="form-control"
                           accept=".pdf" />
                    <small class="text-muted">PDF — max 5MB</small>
                </div>

            </div>
        </div>
    </div>

    {{-- Boutons --}}
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-round">
            <i class="fas fa-save me-2"></i>
            Enregistrer
        </button>
        <a href="{{ route('apprentis.show', $apprenti->id) }}"
           class="btn btn-secondary btn-round">
            <i class="fas fa-times me-2"></i>
            Annuler
        </a>
    </div>

</form>

@endsection