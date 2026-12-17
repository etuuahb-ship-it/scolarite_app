<div class="grid gap-5 sm:grid-cols-2">
  @if($etudiant->exists)
    @include('partials.field', ['name' => 'matricule_affiche', 'label' => 'Matricule', 'value' => $etudiant->matricule, 'readonly' => true, 'hint' => 'Attribué automatiquement, non modifiable.'])
  @endif
  @include('partials.field', ['name' => 'prenom', 'label' => 'Prénom', 'value' => $etudiant->prenom, 'required' => true, 'extra' => 'maxlength="80"'])
  @include('partials.field', ['name' => 'nom', 'label' => 'Nom', 'value' => $etudiant->nom, 'required' => true, 'extra' => 'maxlength="80"'])
  <div>
    <label class="mb-1 block text-sm font-medium">Sexe <span class="text-red-600">*</span></label>
    <div class="flex gap-6 pt-2 text-sm">
      @foreach(['F' => 'Féminin', 'M' => 'Masculin'] as $k => $l)
        <label class="flex items-center gap-2"><input type="radio" name="sexe" value="{{ $k }}" required class="text-primary focus:ring-primary" @checked(old('sexe', $etudiant->sexe) === $k)>{{ $l }}</label>
      @endforeach
    </div>
    @error('sexe')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
  </div>
  @include('partials.field', ['name' => 'date_naissance', 'label' => 'Date de naissance', 'type' => 'date', 'value' => optional($etudiant->date_naissance)->format('Y-m-d'), 'extra' => 'max="'.now()->subDay()->format('Y-m-d').'"'])
  @include('partials.field', ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'value' => $etudiant->email, 'required' => true, 'extra' => 'maxlength="150"'])
  @include('partials.field', ['name' => 'telephone', 'label' => 'Téléphone', 'value' => $etudiant->telephone, 'extra' => 'maxlength="20" placeholder="77 123 45 67"'])
  <div class="sm:col-span-2">
    <label for="f_classe_id" class="mb-1 block text-sm font-medium">Classe</label>
    <select id="f_classe_id" name="classe_id" class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary @error('classe_id') border-red-500 @enderror">
      <option value="">— Sans classe —</option>
      @foreach($classes as $c)
        @php $pleine = $c->estComplete() && $etudiant->classe_id !== $c->id; @endphp
        <option value="{{ $c->id }}" @selected((string) old('classe_id', $etudiant->classe_id) === (string) $c->id) @disabled($pleine)>
          {{ $c->code }} — {{ $c->libelle }} ({{ $c->etudiants_count }}/{{ $c->effectif_max }}){{ $pleine ? ' · complète' : '' }}</option>
      @endforeach
    </select>
    @error('classe_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
  </div>
</div>
<div class="mt-8 flex gap-3">
  <button class="rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-primary-hover">{{ $submit }}</button>
  <a href="{{ $etudiant->exists ? route('etudiants.show', $etudiant) : route('etudiants.index') }}" class="rounded-lg border border-line bg-white px-5 py-2.5 text-sm font-medium hover:bg-bg">Annuler</a>
</div>
