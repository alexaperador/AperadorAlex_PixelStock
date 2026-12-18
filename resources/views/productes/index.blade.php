{{-- PLANTILLA DE LLISTAT: copia-la a la carpeta del teu model i canvia els camps --}}
{{-- El controlador li ha de passar $elements amb compact('elements') --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Productes @isset($plataforma) - {{ $plataforma->value }} @endisset</h1>
    <p class="text-muted">{{ $productes->count() }} productes</p>
    {{-- Botó opcional per crear-ne un de nou --}}
    {{-- <a href="{{ route('elements.create') }}" class="btn btn-success">Nou</a> --}}
</div>

<table class="table table-striped bg-white">
    <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Categoria</th>
            <th>Preu</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($productes as $producte)
        <tr>
            <td>{{ $producte->sku }}</td>
            <td>{{ $producte->nom }}</td>
            <td>{{ $producte->plataforma->value }}</td>
            <td>{{ $producte->categoria?->nom ?? 'Sense categoria' }}</td>
            <td class="text-end">{{ number_format($producte->preu_venda, 2, ',', '.') }} €</td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-muted">No hi ha cap producte.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection