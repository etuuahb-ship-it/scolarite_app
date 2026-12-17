@extends('layouts.app')
@section('title', 'Nouvelle classe')
@section('content')
<h1 class="mb-6 text-3xl font-black tracking-tight">Nouvelle classe</h1>
<form method="post" action="{{ route('classes.store') }}" class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm">
  @csrf
  @include('classes._form', ['submit' => 'Créer la classe'])
</form>
@endsection
