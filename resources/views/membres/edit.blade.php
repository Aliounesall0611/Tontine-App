@extends('admin.app')

@section('titre', 'Modifier un membre')

@section('contenu')
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Modifier le membre : {{ $membre->nom }} {{ $membre->prenom }}</h1>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Erreurs :</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('membres.update', $membre) }}" method="POST" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-md-6">
        <label for="nom" class="form-label">Nom *</label>
        <input type="text" name="nom" id="nom"
               class="form-control @error('nom') is-invalid @enderror"
               value="{{ old('nom', $membre->nom) }}" required>
    </div>

    <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" name="prenom" id="prenom"
               class="form-control @error('prenom') is-invalid @enderror"
               value="{{ old('prenom', $membre->prenom) }}">
    </div>

    <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email"
           name="email"
           id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email') }}"
           required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

    <div class="col-md-6">
        <label for="telephone" class="form-label">Téléphone *</label>
        <input type="text" name="telephone" id="telephone"
               class="form-control @error('telephone') is-invalid @enderror"
               value="{{ old('telephone', $membre->telephone) }}" required>
    </div>

    <div class="col-md-6">
        <label for="cni" class="form-label">CNI *</label>
        <input type="text" name="cni" id="cni"
               class="form-control @error('cni') is-invalid @enderror"
               value="{{ old('cni', $membre->cni) }}" required>
    </div>

    <div class="col-md-6">
        <label for="adresse" class="form-label">Adresse</label>
        <input type="text" name="adresse" id="adresse"
               class="form-control @error('adresse') is-invalid @enderror"
               value="{{ old('adresse', $membre->adresse) }}">
    </div>

    <div class="col-md-6">
        <label for="date_naissance" class="form-label">Date de naissance</label>
        <input type="date" name="date_naissance" id="date_naissance"
               class="form-control @error('date_naissance') is-invalid @enderror"
               value="{{ old('date_naissance', $membre->date_naissance) }}">
    </div>

    <div class="mb-3">
    <label for="tontine_id" class="form-label">Tontine</label>
    <select
        name="tontine_id"
        id="tontine_id"
        class="form-select @error('tontine_id') is-invalid @enderror"
        required
    >
        <option value="">-- Sélectionner une tontine --</option>
        @foreach ($tontines as $tontine)
            <option value="{{ $tontine->id }}"
                {{ old('tontine_id', $membre->tontine_id) == $tontine->id ? 'selected' : '' }}>
                {{ $tontine->nom }}
            </option>
        @endforeach
    </select>
    @error('tontine_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('membres.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection
