<div class="grid gap-5 sm:grid-cols-2">
  @include('partials.field', ['name' => 'code', 'label' => 'Code', 'value' => $classe->code, 'required' => true,
      'hint' => 'Niveau, tiret, lettres : L1-IAD, M2-SIR. Mis en majuscules automatiquement.', 'extra' => 'maxlength="20" placeholder="L1-IAD"'])
  <div>
    <label for="f_niveau" class="mb-1 block text-sm font-medium">Niveau <span class="text-red-600">*</span></label>
    <select id="f_niveau" name="niveau" required class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary @error('niveau') border-red-500 @enderror">
      @foreach($niveaux as $n)<option value="{{ $n }}" @selected(old('niveau', $classe->niveau) === $n)>{{ $n }}</option>@endforeach
    </select>
    @error('niveau')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
  </div>
  <div class="sm:col-span-2">
    @include('partials.field', ['name' => 'libelle', 'label' => 'Libellé', 'value' => $classe->libelle, 'required' => true, 'extra' => 'maxlength="150"'])
  </div>
  @include('partials.field', ['name' => 'filiere', 'label' => 'Filière', 'value' => $classe->filiere, 'required' => true, 'extra' => 'maxlength="100"'])
  @include('partials.field', ['name' => 'effectif_max', 'label' => 'Effectif maximal', 'type' => 'number', 'value' => $classe->effectif_max, 'required' => true, 'extra' => 'min="1" max="200"'])
</div>
<div class="mt-8 flex gap-3">
  <button class="rounded-lg bg-primary px-5 py-2.5 text-sm font-bold text-white shadow hover:bg-primary-hover">{{ $submit }}</button>
  <a href="{{ $classe->exists ? route('classes.show', $classe) : route('classes.index') }}" class="rounded-lg border border-line bg-white px-5 py-2.5 text-sm font-medium hover:bg-bg">Annuler</a>
</div>
