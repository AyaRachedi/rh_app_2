@extends('layouts.kaiadmin')

@section('title', 'Liste des Apprentis')

@section('content')

{{-- Messages --}}
@if(session('success'))
<div class="alert alert-success rounded-3">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}
</div>
@endif

{{-- Header --}}
<div class="d-flex align-items-center flex-column flex-md-row pt-2 pb-4">
    <div>
        <h3 class="fw-bold mb-3">Liste des Apprentis</h3>
        <h6 class="op-7 mb-2">
            Total :
            <span class="badge badge-primary">
                {{ $apprentis->count() }}
            </span>
        </h6>
    </div>
    <div class="ms-md-auto">
        <a href="{{ route('apprentis.create') }}"
            class="btn btn-primary btn-round">
            <i class="fas fa-plus me-2"></i>
            Ajouter un Apprenti
        </a>
    </div>
</div>

{{-- Tableau --}}
<div class="card card-round">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-items-center mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Apprenti</th>
                        <th>Téléphone</th>
                        <th>Spécialité</th>
                        <th>Niveau</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($apprentis as $apprenti)
                    <tr>
                        {{-- ID --}}
                        <td>{{ $apprenti->id }}</td>

                        {{-- Nom + Photo --}}
                        <td>
                            <div class="d-flex align-items-center">
                                {{-- Photo --}}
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
                                {{-- Nom --}}
                                <div>
                                    <p class="mb-0 fw-bold">
                                        {{ $apprenti->nom }}
                                        {{ $apprenti->prenom }}
                                    </p>
                                    <small class="text-muted">
                                        {{ $apprenti->email }}
                                    </small>
                                </div>
                            </div>
                        </td>

                        {{-- Téléphone --}}
                        <td>{{ $apprenti->telephone }}</td>

                        {{-- Spécialité --}}
                        <td>{{ $apprenti->specialite }}</td>

                        {{-- Niveau --}}
                        <td>{{ $apprenti->niveau }}</td>

                        {{-- Statut --}}
                        <td class="text-center">
                            @if($apprenti->statut === 'actif')
                            <span class="badge badge-success">Actif</span>
                            @else
                            <span class="badge badge-danger">Inactif</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            {{-- Voir --}}
                            <a href="{{ route('apprentis.show', $apprenti->id) }}"
                                class="btn btn-info btn-sm btn-round me-1">
                                <i class="fas fa-eye"></i>
                            </a>
                            {{-- Modifier --}}
                            <a href="{{ route('apprentis.edit', $apprenti->id) }}"
                                class="btn btn-warning btn-sm btn-round me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            {{-- Supprimer --}}
                            <form action="{{ route('apprentis.destroy', $apprenti->id) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Supprimer cet apprenti ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn btn-danger btn-sm btn-round">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    {{-- Liste vide --}}
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun apprenti pour l'instant</p>
                            <a href="{{ route('apprentis.create') }}"
                                class="btn btn-primary btn-round btn-sm">
                                <i class="fas fa-plus me-2"></i>
                                Ajouter le premier apprenti
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $apprentis->links() }} 
        <!-- ajout de boutton next et previous auto -->
    </div>
</div>

@endsection