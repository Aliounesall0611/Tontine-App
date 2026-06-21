@extends('layouts.app')

@section('title', 'Modifier un membre')
@section('page-title', 'Modifier le membre')
@section('page-subtitle', 'Modification des informations du membre')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.membres.update', $membre) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $membre->nom) }}" placeholder="Entrez le nom" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom', $membre->prenom) }}" placeholder="Entrez le prénom" required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $membre->user->email ?? $membre->email) }}" placeholder="exemple@email.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                        <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone', $membre->telephone) }}" placeholder="6X XXX XXX" required>
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">CNI <span class="text-danger">*</span></label>
                        <input type="text" name="cni" class="form-control @error('cni') is-invalid @enderror"
                               value="{{ old('cni', $membre->cni) }}" placeholder="Numéro de la carte d'identité" required>
                        @error('cni')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Adresse <span class="text-danger">*</span></label>
                        <input type="text" name="adresse" class="form-control @error('adresse') is-invalid @enderror"
                               value="{{ old('adresse', $membre->adresse) }}" placeholder="Entrez l'adresse" required>
                        @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Organisateur <span class="text-danger">*</span></label>
                        <select name="organisateur_id" class="form-select @error('organisateur_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un organisateur</option>
                            @foreach($organisateurs as $org)
                                <option value="{{ $org->id }}" {{ old('organisateur_id', $membre->organisateur_id) == $org->id ? 'selected' : '' }}>
                                    {{ $org->user->name ?? $org->prenom . ' ' . $org->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('organisateur_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('admin.membres.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
