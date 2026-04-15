@extends('admin.app')

@section('content')
<form class="mt-5 ms-5 w-50" method="post" action="{{ route('send') }}">
    @csrf
  <div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input type="text" class="form-control" id="nom" name="nom">
    @error('nom')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label for="prenom" class="form-label">Prenom</label>
    <input type="text" class="form-control" id="prenom" name="prenom">
    @error('prenom')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label for="ID" class="form-label">ID Card</label>
    <input type="number" class="form-control" id="idcard" name="cni">
    @error('cni')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label for="adresse" class="form-label">Adresse</label>
    <input type="text" class="form-control" id="adresse" name="adresse">
    @error('adresse')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label for="telephone" class="form-label">Telephone</label>
    <input type="text" class="form-control" id="telephone" name="telephone">
    @error('telephone')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label for="date_naissance" class="form-label">Date de naissance</label>
    <input type="date" class="form-control" id="date_naissance" name="date_naissance">
    @error('date_naissance')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
  </div>
  <button type="submit" class="btn btn-primary ms-5">Enregistrer</button>
</form>
@endsection
