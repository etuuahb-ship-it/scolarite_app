@extends('layouts.app')
@section('title', $classe->code)
@section('content')
@php $manage = auth()->user()->canManage(); @endphp
<a href="{{ route('classes.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm text-soft hover:text-primary"><span class="material-symbols-outlined text-[18px]">arrow_back</span>Toutes les classes</a>

<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
  <div>
    <h1 class="text-3xl font-black tracking-tight">{{ $classe->intitule }}</h1>
    <p class="mt-1 text-soft">Filière : {{ $classe->filiere }} · Niveau {{ $classe->niveau }} ·
      {{ $classe->nombreInscrits() }} / {{ $classe->effectif_max }} inscrits
      @if($classe->estComplete())<span class="ml-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-bold text-red-700">Complète</span>
      @else<span class="ml-1 rounded-full bg-green-100 px-2 py-0.5 text-xs font-bold text-green-700">{{ $classe->placesRestantes() }} place(s)</span>@endif
    </p>
  </div>
  @if($manage)
    <div class="flex gap-2">
      @unless($classe->estComplete())
        <a href="{{ route('etudiants.create', ['classe_id' => $classe->id]) }}" class="flex items-center gap-1 rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-primary-hover"><span class="material-symbols-outlined text-[18px]">person_add</span>Inscrire</a>
      @endunless
      <a href="{{ route('classes.edit', $classe) }}" class="rounded-lg border border-line bg-white px-4 py-2 text-sm font-medium hover:bg-bg">Modifier</a>
      <form method="post" action="{{ route('classes.destroy', $classe) }}"
            onsubmit="return confirm('Supprimer {{ $classe->code }} ? Ses {{ $classe->etudiants_count }} étudiant(s) resteront dans la base, sans classe.')">
        @csrf @method('DELETE')
        <button class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Supprimer</button>
      </form>
    </div>
  @endif
</div>

<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-line bg-bg/60 text-soft"><tr><th class="px-5 py-3">Matricule</th><th class="px-5 py-3">Nom complet</th><th class="px-5 py-3">Sexe</th><th class="px-5 py-3">E-mail</th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse($classe->etudiants as $e)
        <tr class="hover:bg-primary/5">
          <td class="px-5 py-3 font-mono">{{ $e->matricule }}</td>
          <td class="px-5 py-3"><a class="text-primary hover:underline" href="{{ route('etudiants.show', $e) }}">{{ $e->nom_complet }}</a></td>
          <td class="px-5 py-3">{{ $e->sexe }}</td>
          <td class="px-5 py-3 text-soft">{{ $e->email }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="px-5 py-10 text-center text-soft">Aucun étudiant inscrit dans cette classe.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
