{{-- PLANTILLA DE LLISTAT: copia-la a la carpeta del teu model i canvia els camps --}}
{{-- El controlador li ha de passar $elements amb compact('elements') --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Categories</h1>
    {{-- Botó opcional per crear-ne un de nou --}}
    {{-- <a href="{{ route('elements.create') }}" class="btn btn-success">Nou</a> --}}
</div>

<table class="table table-striped bg-white">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Total Productes</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($categories as $categoria)
        <tr>
            <td>{{ $categoria->nom }}</a></td>
            <td>{{ $categoria->productes_count }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="2" class="text-muted">No hi ha cap categoria.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection