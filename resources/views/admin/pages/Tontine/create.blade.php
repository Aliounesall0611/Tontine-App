@extends('admin.app')

@section('content')
<form class="mt-5 ms-5 w-50">
  <div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input type="text" class="form-control" id="nom">
  </div>
  <div class="mb-3">
    <label for="prenom" class="form-label">Prenom</label>
    <input type="text" class="form-control" id="prenom">
  </div>
  <div class="mb-3">
    <label for="ID" class="form-label">ID Card</label>
    <input type="number" class="form-control" id="idcard">
  </div>
  <div class="mb-3">
    <label for="age" class="form-label">Age</label>
    <input type="number" class="form-control" id="age">
  </div>
  <div class="mb-3">
    <label for="nomtontine" class="form-label">Nom Tontine</label>
    <input type="text" class="form-control" id="nomtontine">
  </div>
  <button type="submit" class="btn btn-primary ms-5">Creer Tontine</button>
</form>

@endsection
