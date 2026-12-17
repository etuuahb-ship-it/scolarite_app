{{-- Champ générique : name, label, type, value, required, hint --}}
@php $id = 'f_'.$name; $type = $type ?? 'text'; @endphp
<div>
  <label for="{{ $id }}" class="mb-1 block text-sm font-medium">{{ $label }} @if(!empty($required))<span class="text-red-600">*</span>@endif</label>
  <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value ?? '') }}"
         @if(!empty($required)) required @endif @if(!empty($readonly)) readonly @endif
         @isset($extra) {!! $extra !!} @endisset
         class="w-full rounded-lg border-line text-sm focus:border-primary focus:ring-primary @error($name) border-red-500 @enderror @if(!empty($readonly)) bg-bg text-soft @endif">
  @isset($hint)<p class="mt-1 text-xs text-soft">{{ $hint }}</p>@endisset
  @error($name)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
