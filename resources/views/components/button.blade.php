@props([
    'type' => 'link',
    'id' => null,
    'route' => 'javascript:void(0)',
    'class' => 'btn-primary',
    'icon' => null,
    'title' => null,
    'disabled' => false,
    // Delete button attributes
    'deleteId' => null,
    'deleteUrl' => null,
    'deleteTable' => null,
    'deleteMethod' => 'PUT',
    'deleteIdField' => 'id',
    // Modal button attributes
    'modal' => null,
    'modalSrc' => null,
])

@php
    $attributes = $attributes->merge([
        'class' => 'btn btn-sm ' . $class,
        'title' => $title,
    ]);
    
    if ($deleteId) {
        $attributes = $attributes->merge([
            'id' => 'hapus_' . $deleteId,
            'data-url' => $deleteUrl,
            'data-table' => $deleteTable,
            'data-method' => $deleteMethod,
            'data-id-field' => $deleteIdField,
        ]);
    }
    
    $isModal = false;
    if ($modal) {
        $attributes = $attributes->merge([
            'data-bs-toggle' => 'modal',
            'data-bs-target' => '#' . $modal,
            'data-src' => $modalSrc,
        ])->class(['modalButton']);
        $isModal = true;
    }
@endphp

@if ($type == 'button' || $type == 'submit' || $isModal)
    <button type="{{ $isModal ? 'button' : $type }}" id="{{ $id }}" {{ $attributes }} @if($disabled) disabled @endif>
        @if ($icon)<i class="{{ $icon }}"></i>@endif
        {{ $slot }}
    </button>
@else
    <a href="{{ $route }}" {{ $attributes }}>
        @if ($icon)<i class="{{ $icon }}"></i>@endif
        {{ $slot }}
    </a>
@endif