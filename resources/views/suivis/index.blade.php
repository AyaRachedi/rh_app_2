@extends('layouts.kaiadmin')
@section('title', 'Suivi — '.$apprenti->nom.' '.$apprenti->prenom)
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
        <h3 class="fw-bold mb-3">
            Suivi mensuel —
            {{ $apprenti->nom }} {{ $apprenti->prenom }}
        </h3>
    </div>
    <div class="ms-md-auto">
        <a href="{{ route('apprentis.show', $apprenti->id) }}"
           class="btn btn-secondary btn-round">
            <i class="fas fa-arrow-left me-2"></i>
            Retour
        </a>
    </div>
</div>

{{-- Sélection mois/année --}}
<div class="card card-round mb-4">
    <div class="card-body">
        <form method="GET"
              action="{{ route('suivis.index', $apprenti->id) }}">
            <div class="row align-items-end">
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label fw-bold">Mois</label>
                    <select name="mois" class="form-control">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}"
                                {{ $mois == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label fw-bold">Année</label>
                    <select name="annee" class="form-control">
                        @foreach(range(now()->year - 1, now()->year + 1) as $a)
                            <option value="{{ $a }}"
                                {{ $annee == $a ? 'selected' : '' }}>
                                {{ $a }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-primary btn-round w-100">
                        <i class="fas fa-search me-1"></i>
                        Afficher
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Totaux --}}
<div class="row mb-4">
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
                            <h4 class="card-title">{{ $totaux['presents'] }}</h4>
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
                        <div class="icon-big text-center icon-danger bubble-shadow-small">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Absents</p>
                            <h4 class="card-title">{{ $totaux['absents'] }}</h4>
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
                        <div class="icon-big text-center icon-warning bubble-shadow-small">
                            <i class="fas fa-exclamation"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Justifiés</p>
                            <h4 class="card-title">{{ $totaux['justifies'] }}</h4>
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
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                            <p class="card-category">Retards</p>
                            <h4 class="card-title">{{ $totaux['retards'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tableau des jours --}}
<div class="card card-round">
    <div class="card-header">
        <div class="card-title">
            <i class="fas fa-calendar me-2"></i>
            {{ \Carbon\Carbon::create($annee, $mois)->translatedFormat('F Y') }}
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-items-center mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Jour</th>
                        <th>Date</th>
                        <th class="text-center">Présence</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Observation</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @for($jour = 1; $jour <= $nbJours; $jour++)
                    @php
                        $date    = \Carbon\Carbon::create($annee, $mois, $jour);
                        $suivi   = $suivis[$jour] ?? null;
                        $weekend = $date->isWeekend();
                    @endphp
                    <tr class="{{ $weekend ? 'table-light' : '' }}">

                        {{-- Jour --}}
                        <td>
                            <span class="fw-bold">{{ $jour }}</span>
                            <small class="text-muted ms-1">
                                {{ $date->translatedFormat('D') }}
                            </small>
                        </td>

                        {{-- Date --}}
                        <td>{{ $date->format('d/m/Y') }}</td>

                        {{-- Présence --}}
                        <td class="text-center">
                            @if($weekend)
                                <span class="badge badge-secondary">Weekend</span>
                            @elseif($suivi)
                                @if($suivi->presence === 'present')
                                    <span class="badge badge-success">Présent</span>
                                @elseif($suivi->presence === 'absent')
                                    <span class="badge badge-danger">Absent</span>
                                @elseif($suivi->presence === 'justifie')
                                    <span class="badge badge-warning">Justifié</span>
                                @elseif($suivi->presence === 'retard')
                                    <span class="badge badge-info">Retard</span>
                                @endif
                            @else
                                <span class="badge badge-secondary">—</span>
                            @endif
                        </td>

                        {{-- Arrivée --}}
                        <td>
                            {{ $suivi ? substr($suivi->heure_arrivee, 0, 5) : '—' }}
                            @if($suivi && $suivi->is_retard)
                                <span class="text-danger ms-1">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </span>
                            @endif
                        </td>

                        {{-- Départ --}}
                        <td>
                            {{ $suivi ? substr($suivi->heure_depart, 0, 5) : '—' }}
                        </td>

                        {{-- Observation --}}
                        <td>
                            <small>{{ $suivi->observation ?? '—' }}</small>
                        </td>

                        {{-- Action --}}
                        <td class="text-center">
                            @if(!$weekend)
                                <button type="button"
                                        class="btn btn-primary btn-sm btn-round"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal{{ $jour }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                            @endif
                        </td>

                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modals pour chaque jour --}}
@for($jour = 1; $jour <= $nbJours; $jour++)
@php
    $date  = \Carbon\Carbon::create($annee, $mois, $jour);
    $suivi = $suivis[$jour] ?? null;
    if($date->isWeekend()) continue;
@endphp

<div class="modal fade" id="modal{{ $jour }}"
     tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar me-2"></i>
                    {{ $date->format('d/m/Y') }} —
                    {{ $apprenti->nom }} {{ $apprenti->prenom }}
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form action="{{ route('suivis.store', $apprenti->id) }}"
                  method="POST">
                @csrf
                <input type="hidden" name="mois"  value="{{ $mois }}" />
                <input type="hidden" name="annee" value="{{ $annee }}" />
                <input type="hidden" name="jour"  value="{{ $jour }}" />

                <div class="modal-body">

                    {{-- Présence --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Présence</label>
                        <select name="presence" class="form-control" required>
                            <option value="present"
                                {{ $suivi && $suivi->presence == 'present' ? 'selected' : '' }}>
                                ✅ Présent
                            </option>
                            <option value="absent"
                                {{ $suivi && $suivi->presence == 'absent' ? 'selected' : '' }}>
                                ❌ Absent
                            </option>
                            <option value="justifie"
                                {{ $suivi && $suivi->presence == 'justifie' ? 'selected' : '' }}>
                                ⚠️ Absent Justifié
                            </option>
                            <option value="retard"
                                {{ $suivi && $suivi->presence == 'retard' ? 'selected' : '' }}>
                                🕐 Retard
                            </option>
                        </select>
                    </div>

                    {{-- Heure arrivée --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Heure d'arrivée
                            <small class="text-muted">(retard si après 08:15)</small>
                        </label>
                        <input type="time"
                               name="heure_arrivee"
                               class="form-control"
                               value="{{ $suivi ? substr($suivi->heure_arrivee, 0, 5) : '08:00' }}" />
                    </div>

                    {{-- Heure départ --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Heure de départ</label>
                        <input type="time"
                               name="heure_depart"
                               class="form-control"
                               value="{{ $suivi ? substr($suivi->heure_depart, 0, 5) : '17:00' }}" />
                    </div>

                    {{-- Observation --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Observation</label>
                        <input type="text"
                               name="observation"
                               class="form-control"
                               placeholder="Optionnel..."
                               value="{{ $suivi->observation ?? '' }}" />
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary btn-round"
                            data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit"
                            class="btn btn-primary btn-round">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endfor

@endsection