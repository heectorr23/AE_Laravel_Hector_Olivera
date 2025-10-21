{{-- 
    Vista: Detalle de Producto (show)
    Autor: Héctor Olivera (HOA)
    Descripción: Muestra información detallada de un producto específico
    Aplica herencia de plantilla base con header y footer
    Integra datos dinámicos desde el controlador
--}}
@extends('layouts.app')

{{-- Define el título dinámico con el nombre del producto --}}
@section('title', 'Detalle: ' . $producto->nombre)

{{-- Estilos específicos para la vista de detalle --}}
@push('styles')
<style>
    .breadcrumb {
        background: white;
        padding: 10px 15px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
    }

    .breadcrumb a {
        color: #007bff;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .producto-detalle {
        background: white;
        padding: 20px;
        border: 1px solid #ddd;
    }

    .producto-detalle h1 {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #eee;
    }

    .info-row {
        margin: 15px 0;
        padding: 10px;
        background: #f9f9f9;
        border-left: 3px solid #007bff;
    }

    .info-row strong {
        display: inline-block;
        width: 120px;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 3px;
        margin-top: 20px;
    }

    .btn:hover {
        background-color: #0056b3;
    }

    .stock-disponible {
        color: green;
    }

    .stock-bajo {
        color: orange;
    }

    .stock-agotado {
        color: red;
    }
</style>
@endpush

{{-- Contenido principal --}}
@section('content')
    {{-- Navegación breadcrumb --}}
    <div class="breadcrumb">
        <a href="/">Inicio</a> › 
        <a href="{{ route('productos.index') }}">Productos</a> › 
        <strong>{{ $producto->nombre }}</strong>
    </div>

    <div class="producto-detalle">
        <h1>{{ $producto->nombre }}</h1>
        <p><strong>ID:</strong> {{ $producto->id }}</p>

        <div class="info-row">
            <strong>Descripción:</strong> {{ $producto->descripcion }}
        </div>

        <div class="info-row">
            <strong>Precio:</strong> {{ number_format($producto->precio, 2) }}€
        </div>

        <div class="info-row">
            <strong>Stock:</strong>
            {{-- Lógica para mostrar el stock con diferentes estilos --}}
            @if($producto->stock > 10)
                <span class="stock-disponible">{{ $producto->stock }} unidades (Disponible)</span>
            @elseif($producto->stock > 0)
                <span class="stock-bajo">{{ $producto->stock }} unidades (Stock Limitado)</span>
            @else
                <span class="stock-agotado">Agotado</span>
            @endif
        </div>

        <div class="info-row">
            <strong>Creado:</strong> {{ $producto->created_at->format('d/m/Y H:i') }}
        </div>

        <div class="info-row">
            <strong>Actualizado:</strong> {{ $producto->updated_at->format('d/m/Y H:i') }}
        </div>

        <a href="{{ route('productos.index') }}" class="btn">← Volver a la lista</a>
    </div>
@endsection
