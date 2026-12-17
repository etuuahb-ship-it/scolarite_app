@extends('layouts.app')
@section('title', 'Inscrire un étudiant')
@section('content')
<h1 class="mb-6 text-3xl font-black tracking-tight">Inscrire un étudiant</h1>
<form method="post" action="{{ route('etudiants.store') }}" class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm">
  @csrf
  @include('etudiants._form', ['submit' => 'Inscrire'])
</form>
@endsection
