@props(['name', 'options' => [], 'selected' => null, 'placeholder' => null])
@php
  $valeur = (string) old($name, $selected);
@endphp
<select id="{{ $attributes->get('id', $name) }}" name="{{ $name }}"
  {{ $attributes->except('id')->class(['champ', 'border-red-600' => $errors->has($name)]) }}
  @if($errors->has($name)) aria-invalid="true" @endif>
  @if($placeholder !== null)
    <option value="">{{ $placeholder }}</option>
  @endif
  @foreach($options as $cle => $libelle)
    <option value="{{ $cle }}" @selected($valeur === (string) $cle)>{{ $libelle }}</option>
  @endforeach
</select>
