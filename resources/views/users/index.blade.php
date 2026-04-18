@extends('layouts.kaiadmin')

@section('title', 'Gestion des Chargés RH')

@section('content')

{{-- Messages --}}
@if(session('success'))
    <div class="alert alert-success rounded-3">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger rounded-3">
        <i class="fas fa-exclamation-triangle me-2"></i>
        {{ session('error') }}
    </div>
@endif

{{-- Page Header --}}
<div class="d-flex align-items-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Gestion des Chargés RH</h3>
        <h6 class="op-7 mb-2">Liste de tous les chargés RH</h6>
    </div>
    <div class="ms-md-auto">
        <button type="button" class="btn btn-primary btn-round"
                data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-plus me-2"></i>Ajouter un Chargé RH
        </button>
    </div>
</div>

{{-- Tableau --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-round">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-users me-2"></i>
                    Liste des Chargés RH
                    <span class="badge badge-primary ms-2">{{ $users->count() }}</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Date création</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <span class="avatar-title rounded-circle bg-primary">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-bold">{{ $user->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <span class="badge badge-success">Actif</span>
                                </td>
                                <td class="text-center">
                                    {{-- Supprimer --}}
                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          style="display:inline"
                                          onsubmit="return confirm('Supprimer ce chargé RH ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-round">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun chargé RH pour l'instant</p>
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

{{-- Modal Ajouter --}}
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>
                    Ajouter un Chargé RH
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    {{-- Erreurs --}}
                    @if($errors->any())
                        <div class="alert alert-danger rounded-3">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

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
                                   placeholder="Nom du chargé RH"
                                   value="{{ old('name') }}"
                                   required />
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="email@exemple.com"
                                   value="{{ old('email') }}"
                                   required />
                        </div>
                    </div>

                    {{-- Mot de passe --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Minimum 8 caractères"
                                   required />
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-round"
                            data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary btn-round">
                        <i class="fas fa-save me-2"></i>Enregistrer
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection