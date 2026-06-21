@extends('layouts.app')

@section('title', 'Mon profil')
@section('page-title', 'Mon profil')
@section('page-subtitle', 'Gestion de vos informations personnelles')

@section('content')
<div class="row g-4">
    <!-- Colonne gauche : Informations personnelles -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-user me-2"></i> Informations personnelles
            </div>
            <div class="card-body">
                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label class="form-label">Nom complet <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Rôle</label>
                        <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                        <small class="text-muted">Le rôle ne peut pas être modifié</small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Date d'inscription</label>
                        <input type="text" class="form-control" value="{{ $user->created_at->format('d/m/Y H:i') }}" disabled>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Colonne droite : Changer le mot de passe -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <i class="fas fa-key me-2"></i> Changer le mot de passe
            </div>
            <div class="card-body">
                <form action="{{ route('admin.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Pour des raisons de sécurité, veuillez entrer votre mot de passe actuel avant de le modifier.
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Mot de passe actuel <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror"
                               placeholder="Entrez votre mot de passe actuel" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Nouveau mot de passe <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimum 8 caractères" required>
                        <small class="text-muted">Le mot de passe doit contenir au moins 8 caractères.</small>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Confirmer le nouveau mot de passe <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Retapez le nouveau mot de passe" required>
                    </div>

                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-key me-1"></i> Changer le mot de passe
                    </button>
                </form>
            </div>
        </div>

        <!-- Informations supplémentaires -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <i class="fas fa-shield-alt me-2"></i> Sécurité
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <strong>Statut du compte</strong>
                        <p class="text-muted mb-0 small">Votre compte est actif</p>
                    </div>
                    <span class="badge bg-success">Actif</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <strong>Dernière connexion</strong>
                        <p class="text-muted mb-0 small">{{ now()->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="badge bg-info">En ligne</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <div>
                        <strong>Rôle</strong>
                        <p class="text-muted mb-0 small">Administrateur</p>
                    </div>
                    <span class="badge bg-primary">Admin</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
