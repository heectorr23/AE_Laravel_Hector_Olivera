{{-- 
    Vista: Lista de Productos (index)
    Autor: Héctor Olivera (HOA)
    Descripción: Muestra todos los productos en formato tabla
    Aplica herencia de plantilla base con header y footer
--}}
@extends('layouts.app')

{{-- Define el título de la página --}}
@section('title', 'Lista de Productos')

{{-- Estilos específicos para esta vista --}}
@push('styles')
<style>
    .productos-header {
        background: white;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #ddd;
    }

    .productos-header h2 {
        margin: 0 0 0.5rem 0;
    }

    table {
        width: 100%;
        background: white;
        border-collapse: collapse;
        border: 1px solid #ddd;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
    }

    th {
        background-color: #f0f0f0;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .btn {
        display: inline-block;
        padding: 6px 12px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 3px;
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
    <div class="productos-header">
        <h2>Lista de Productos</h2>
        <p>Total de productos: {{ $productos->count() }}</p>
    </div>

    @if($productos->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                {{-- Iteramos sobre todos los productos --}}
                @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ Str::limit($producto->descripcion, 80) }}</td>
                        <td>{{ number_format($producto->precio, 2) }}€</td>
                        <td>
                            {{-- Lógica para mostrar el stock con diferentes estilos --}}
                            @if($producto->stock > 10)
                                <span class="stock-disponible">{{ $producto->stock }}</span>
                            @elseif($producto->stock > 0)
                                <span class="stock-bajo">{{ $producto->stock }}</span>
                            @else
                                <span class="stock-agotado">Agotado</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('productos.show', $producto->id) }}" class="btn">Ver Detalle</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay productos disponibles.</p>
    @endif
@endsection
