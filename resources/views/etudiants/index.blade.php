@extends('layouts.app')
@section('title', 'Étudiants')
@section('content')
@php $manage = auth()->user()->canManage(); @endphp
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-3xl font-black tracking-tight">Étudiants</h1>
    <p class="text-soft">{{ $etudiants->total() }} résultat(s)</p>
  </div>
  @if($manage)
    <a href="{{ route('etudiants.create') }}" class="flex items-center gap-2 rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-primary-hover">
      <span class="material-symbols-outlined text-[20px]">person_add</span>Inscrire un étudiant</a>
  @endif
</div>

<form method="get" class="mb-4 flex flex-wrap gap-3">
  <input type="search" name="q" value="{{ $q }}" placeholder="Nom, prénom, matricule, e-mail…" class="min-w-[260px] flex-1 rounded-lg border-line text-sm focus:border-primary focus:ring-primary">
  <select name="classe_id" class="rounded-lg border-line text-sm focus:border-primary focus:ring-primary" onchange="this.form.submit()">
    <option value="">Toutes les classes</option>
    <option value="aucune" @selected($classeId === 'aucune')>Sans classe</option>
    @foreach($classes as $c)<option value="{{ $c->id }}" @selected((string) $classeId === (string) $c->id)>{{ $c->code }}</option>@endforeach
  </select>
  <button class="rounded-lg border border-line bg-white px-4 text-sm font-medium hover:bg-bg">Filtrer</button>
  @if($q !== '' || $classeId)<a href="{{ route('etudiants.index') }}" class="self-center text-sm text-soft hover:text-primary">Réinitialiser</a>@endif
</form>

<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-line bg-bg/60 text-soft">
      <tr><th class="px-5 py-3">Matricule</th><th class="px-5 py-3">Nom complet</th><th class="px-5 py-3">Classe</th><th class="px-5 py-3">E-mail</th><th class="px-5 py-3 text-right">Actions</th></tr>
    </thead>
    <tbody class="divide-y divide-line">
      @forelse($etudiants as $e)
        <tr class="hover:bg-primary/5">
          <td class="px-5 py-3 font-mono">{{ $e->matricule }}</td>
          <td class="px-5 py-3"><a class="font-medium text-primary hover:underline" href="{{ route('etudiants.show', $e) }}">{{ $e->nom_complet }}</a></td>
          <td class="px-5 py-3">@if($e->classe)<a class="hover:text-primary" href="{{ route('classes.show', $e->classe) }}">{{ $e->classe->code }}</a>@else<span class="text-soft">—</span>@endif</td>
          <td class="px-5 py-3 text-soft">{{ $e->email }}</td>
          <td class="px-5 py-3 text-right">
            <a href="{{ route('etudiants.show', $e) }}" class="text-primary hover:underline">Voir</a>
            @if($manage) · <a href="{{ route('etudiants.edit', $e) }}" class="text-primary hover:underline">Modifier</a>@endif
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-5 py-10 text-center text-soft">Aucun étudiant ne correspond à la recherche.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $etudiants->links() }}</div>
@endsection
