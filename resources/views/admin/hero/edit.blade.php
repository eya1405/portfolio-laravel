@extends('admin.layout.layout')
@section('title', 'Éditer Hero')

@section('content')
<div class="container mt-4">
  <div class="card">
    <div class="card-header">Modifier Hero</div>
    <div class="card-body">

      <!-- enctype="multipart/form-data" obligatoire pour les fichiers -->
      <form action="{{ route('admin.hero.update', $hero->id) }}"
            method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Simule une requête PUT (HTML ne supporte que GET/POST) -->

        <div class="mb-3">
          <label>Titre</label>
          <input type="text" name="title" class="form-control"
                 value="{{ $hero->title }}">
        </div>

        <div class="mb-3">
          <label>Slogan</label>
          <input type="text" name="slogan" class="form-control"
                 value="{{ $hero->slogan }}">
        </div>

        <div class="mb-3">
          <label>Lien du bouton</label>
          <input type="text" name="btn_link" class="form-control"
                 value="{{ $hero->btn_link }}">
        </div>

        <div class="mb-3">
          <label>Texte du bouton</label>
          <input type="text" name="btn_content" class="form-control"
                 value="{{ $hero->btn_content }}">
        </div>

        <div class="mb-3">
          <label>Image</label>
          <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
      </form>
    </div>
  </div>
</div>
@endsection