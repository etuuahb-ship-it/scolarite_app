@extends('layouts.app')
@section('title', 'Modifier '.$etudiant->nom_complet)
@section('content')
<h1 class="mb-6 text-3xl font-black tracking-tight">Modifier {{ $etudiant->nom_complet }}</h1>
<form method="post" action="{{ route('etudiants.update', $etudiant) }}" class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm">
  @csrf @method('PUT')
  @include('etudiants._form', ['submit' => 'Enregistrer'])
</form>
@endsection
