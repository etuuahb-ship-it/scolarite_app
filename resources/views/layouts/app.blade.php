<!DOCTYPE html>
<html lang="fr" class="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Gestion Scolarité') — EduSecure</title>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&family=Noto+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { primary: '#135bec', 'primary-hover': '#0f4bc4', bg: '#f8f9fc', line: '#e7ebf3', ink: '#0d121b', soft: '#4c669a' },
  fontFamily: { display: ['Lexend', 'Noto Sans', 'sans-serif'] }
} } }
</script>
</head>
<body class="bg-bg font-display text-ink antialiased">
@php
    $user = auth()->user();
    $nav = [
        ['/', 'Tableau de bord', 'dashboard', ''],
        ['/modules', 'Modules', 'view_module', 'modules*'],
        ['/classes', 'Classes', 'groups', 'classes*'],
        ['/etudiants', 'Étudiants', 'school', 'etudiants*'],
        ['/validation', 'Notes', 'fact_check', 'validation*'],
        ['/importation', 'Import', 'upload_file', 'importation*'],
        ['/exportation', 'Export', 'download', 'exportation*'],
    ];
@endphp
<header class="sticky top-0 z-40 border-b border-line bg-white/90 backdrop-blur">
  <div class="mx-auto flex max-w-[1400px] flex-wrap items-center gap-x-6 gap-y-2 px-6 py-3">
    <a href="/" class="flex items-center gap-3">
      <span class="flex size-10 items-center justify-center rounded-lg bg-primary/10 text-primary"><span class="material-symbols-outlined">school</span></span>
      <span class="leading-tight"><b class="block text-lg">EduSecure</b><span class="text-xs text-soft">Gestion de la scolarité</span></span>
    </a>
    <nav class="flex flex-1 flex-wrap items-center gap-1">
      @foreach($nav as [$href, $label, $icon, $pattern])
        @php $active = $pattern !== '' ? request()->is($pattern) : request()->is('/'); @endphp
        <a href="{{ $href }}" class="flex items-center gap-1.5 rounded-full px-3 py-2 text-sm {{ $active ? 'bg-primary/10 font-bold text-primary' : 'font-medium text-soft hover:text-primary' }}">
          <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>{{ $label }}
        </a>
      @endforeach
      @if($user->role === 'admin')
        <a href="/utilisateurs" class="flex items-center gap-1.5 rounded-full px-3 py-2 text-sm font-medium text-soft hover:text-primary">
          <span class="material-symbols-outlined text-[18px]">manage_accounts</span>Utilisateurs</a>
      @endif
    </nav>
    <div class="flex items-center gap-3 border-l border-line pl-4">
      <a href="/profil" class="text-right leading-tight">
        <b class="block text-sm">{{ str_replace('|', ' ', $user->name) }}</b>
        <span class="text-xs text-soft">{{ $user->roleLabel() }}</span>
      </a>
      <form method="post" action="/logout">@csrf
        <button title="Se déconnecter" class="flex size-9 items-center justify-center rounded-full text-soft hover:bg-bg hover:text-primary">
          <span class="material-symbols-outlined">logout</span></button>
      </form>
    </div>
  </div>
</header>

<main class="mx-auto w-full max-w-[1400px] px-6 py-8">
  @if(session('ok'))
    <div role="status" class="mb-6 flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
      <span class="material-symbols-outlined text-[20px]">check_circle</span>{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
      <b>Le formulaire contient des erreurs :</b>
      <ul class="mt-1 list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif
  @yield('content')
</main>
</body>
</html>
