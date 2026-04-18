@extends('layouts.kaiadmin')

@section('title', 'Mon Profil')

@section('content')

{{-- Page Header --}}
<div class="d-flex align-items-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Mon Profil</h3>
        <h6 class="op-7 mb-2">Gérez vos informations personnelles</h6>
    </div>
</div>

<div class="row">

    {{-- Colonne gauche — Avatar --}}
    <div class="col-md-4">
        <div class="card card-round text-center">
            <div class="card-body py-5">
                <div class="avatar-xxl mx-auto mb-3">
                    <img src="{{ asset('assets/img/profile.jpg') }}"
                         alt="profile"
                         class="avatar-img rounded-circle"
                         style="width:100px; height:100px; object-fit:cover;" />
                </div>
                <h4 class="fw-bold">{{ auth()->user()->name }}</h4>
                <p class="text-muted">{{ auth()->user()->email }}</p>
                <span class="badge badge-primary px-3 py-2">
                    {{ auth()->user()->role ?? 'user' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Colonne droite — Formulaires --}}
    <div class="col-md-8">

        {{-- Modifier Nom et Email --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-user me-2"></i>
                    Informations personnelles
                </div>
            </div>
            <div class="card-body">

                {{-- Message succès --}}
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success rounded-3">
                        <i class="fas fa-check-circle me-2"></i>
                        Profil mis à jour avec succès !
                    </div>
                @endif

                {{-- Erreurs --}}
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    {{-- Nom --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom complet</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   required />
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Adresse Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   required />
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-round">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer les modifications
                    </button>

                </form>
            </div>
        </div>

        {{-- Modifier Mot de passe --}}
        <div class="card card-round mb-4">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lock me-2"></i>
                    Modifier le mot de passe
                </div>
            </div>
            <div class="card-body">

                {{-- Message succès --}}
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success rounded-3">
                        <i class="fas fa-check-circle me-2"></i>
                        Mot de passe mis à jour avec succès !
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Mot de passe actuel --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe actuel</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   placeholder="Votre mot de passe actuel" />
                        </div>
                    </div>

                    {{-- Nouveau mot de passe --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nouveau mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Minimum 8 caractères" />
                        </div>
                    </div>

                    {{-- Confirmer --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Confirmer le mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Répétez le nouveau mot de passe" />
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning btn-round">
                        <i class="fas fa-key me-2"></i>
                        Changer le mot de passe
                    </button>

                </form>
            </div>
        </div>

        {{-- Supprimer le compte --}}
        <div class="card card-round border border-danger">
            <div class="card-header">
                <div class="card-title text-danger">
                    <i class="fas fa-trash me-2"></i>
                    Zone dangereuse
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Une fois votre compte supprimé, toutes les données seront perdues définitivement.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Confirmez avec votre mot de passe
                        </label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Votre mot de passe"
                               style="max-width: 300px;" />
                    </div>

                    <button type="submit"
                            class="btn btn-danger btn-round"
                            onclick="return confirm('Êtes-vous sûr ? Cette action est irréversible !')">
                        <i class="fas fa-trash me-2"></i>
                        Supprimer mon compte
                    </button>

                </form>
            </div>
        </div>

    </div>
</div>

@endsection