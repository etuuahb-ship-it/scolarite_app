@extends('layouts.app')
@section('title', 'Classes')
@section('content')
@php $manage = auth()->user()->canManage(); @endphp
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-3xl font-black tracking-tight">Classes</h1>
    <p class="text-soft">{{ $classes->count() }} classe(s){{ $niveau ? " — niveau $niveau" : '' }} · {{ $classes->sum('etudiants_count') }} étudiant(s) inscrits</p>
  </div>
  @if($manage)
    <a href="{{ route('classes.create') }}" class="flex items-center gap-2 rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-primary-hover">
      <span class="material-symbols-outlined text-[20px]">add</span>Nouvelle classe</a>
  @endif
</div>

<div class="mb-4 flex flex-wrap gap-2">
  <a href="{{ route('classes.index') }}" class="rounded-full border px-4 py-1.5 text-sm {{ !$niveau ? 'border-primary bg-primary text-white' : 'border-line bg-white hover:text-primary' }}">Tous</a>
  @foreach($niveaux as $n)
    <a href="{{ route('classes.index', ['niveau' => $n]) }}" class="rounded-full border px-4 py-1.5 text-sm {{ $niveau === $n ? 'border-primary bg-primary text-white' : 'border-line bg-white hover:text-primary' }}">{{ $n }}</a>
  @endforeach
</div>

<div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-line bg-bg/60 text-soft">
      <tr><th class="px-5 py-3">Code</th><th class="px-5 py-3">Libellé</th><th class="px-5 py-3">Niveau</th><th class="px-5 py-3">Remplissage</th><th class="px-5 py-3 text-right">Actions</th></tr>
    </thead>
    <tbody class="divide-y divide-line">
      @forelse($classes as $c)
        @php $pct = $c->effectif_max ? min(100, round($c->etudiants_count / $c->effectif_max * 100)) : 0; @endphp
        <tr class="hover:bg-primary/5">
          <td class="px-5 py-3 font-mono font-semibold"><a class="text-primary hover:underline" href="{{ route('classes.show', $c) }}">{{ $c->code }}</a></td>
          <td class="px-5 py-3">{{ $c->libelle }}</td>
          <td class="px-5 py-3">{{ $c->niveau }}</td>
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <div class="h-2 w-28 overflow-hidden rounded-full bg-line"><div class="h-full {{ $pct >= 100 ? 'bg-red-500' : 'bg-primary' }}" style="width: {{ $pct }}%"></div></div>
              <span class="text-xs text-soft">{{ $c->etudiants_count }} / {{ $c->effectif_max }}</span>
            </div>
          </td>
          <td class="px-5 py-3 text-right">
            <a href="{{ route('classes.show', $c) }}" class="text-primary hover:underline">Voir</a>
            @if($manage) · <a href="{{ route('classes.edit', $c) }}" class="text-primary hover:underline">Modifier</a>@endif
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-5 py-10 text-center text-soft">Aucune classe.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
