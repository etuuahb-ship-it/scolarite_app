@extends('layouts.app')
@section('title', $etudiant->nom_complet)
@section('content')
@php $manage = auth()->user()->canManage(); @endphp
<a href="{{ route('etudiants.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm text-soft hover:text-primary"><span class="material-symbols-outlined text-[18px]">arrow_back</span>Tous les étudiants</a>
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
  <div>
    <h1 class="text-3xl font-black tracking-tight">{{ $etudiant->nom_complet }}</h1>
    <p class="mt-1 font-mono text-soft">{{ $etudiant->matricule }}</p>
  </div>
  @if($manage)
    <div class="flex gap-2">
      <a href="{{ route('etudiants.edit', $etudiant) }}" class="rounded-lg border border-line bg-white px-4 py-2 text-sm font-medium hover:bg-bg">Modifier</a>
      <form method="post" action="{{ route('etudiants.destroy', $etudiant) }}" onsubmit="return confirm('Supprimer définitivement cet étudiant ?')">
        @csrf @method('DELETE')
        <button class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Supprimer</button>
      </form>
    </div>
  @endif
</div>

<dl class="grid max-w-3xl gap-px overflow-hidden rounded-xl border border-line bg-line shadow-sm sm:grid-cols-2">
  @foreach([
    'Sexe' => $etudiant->sexe === 'F' ? 'Féminin' : 'Masculin',
    'Date de naissance' => $etudiant->date_naissance?->format('d/m/Y') ?? '—',
    'E-mail' => $etudiant->email,
    'Téléphone' => $etudiant->telephone ?? '—',
  ] as $k => $v)
    <div class="bg-white p-4"><dt class="text-xs font-semibold uppercase tracking-wide text-soft">{{ $k }}</dt><dd class="mt-1">{{ $v }}</dd></div>
  @endforeach
  <div class="bg-white p-4 sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-soft">Classe</dt>
    <dd class="mt-1">@if($etudiant->classe)<a class="text-primary hover:underline" href="{{ route('classes.show', $etudiant->classe) }}">{{ $etudiant->classe->intitule }}</a>@else Sans classe @endif</dd></div>
</dl>
@endsection
