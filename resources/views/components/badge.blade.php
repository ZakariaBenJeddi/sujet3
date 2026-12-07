@props(['value'])

@php
    $map = [
        'actif' => ['Actif', 'ok'],
        'inactif' => ['Inactif', 'muted'],
        'en_attente' => ['En attente', 'wait'],
        'approuve' => ['Approuvé', 'ok'],
        'refuse' => ['Refusé', 'no'],
        'annule' => ['Annulé', 'muted'],
    ];
    [$label, $tone] = $map[$value] ?? [$value, 'muted'];
@endphp

<span {{ $attributes->merge(['class' => 'badge badge-'.$tone]) }}>{{ $label }}</span>
