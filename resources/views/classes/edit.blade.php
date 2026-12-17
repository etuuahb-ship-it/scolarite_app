@extends('layouts.app')
@section('title', 'Modifier '.$classe->code)
@section('content')
<h1 class="mb-6 text-3xl font-black tracking-tight">Modifier la classe {{ $classe->code }}</h1>
<form method="post" action="{{ route('classes.update', $classe) }}" class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm">
  @csrf @method('PUT')
  @include('classes._form', ['submit' => 'Enregistrer'])
</form>
@endsection
