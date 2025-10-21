{{-- 
    Plantilla Base Blade - app.blade.php
    Autor: Héctor Olivera (HOA)
    Descripción: Layout principal con header y footer
    Todas las vistas heredan de esta plantilla base
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Gestión de Productos') - AE_HOA</title>
    
    {{-- Estilos CSS básicos --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        /* Header */
        header {
            background-color: #333;
            color: white;
            padding: 1rem;
        }

        header h1 {
            margin: 0 0 0.5rem 0;
            font-size: 1.5rem;
        }

        header p {
            margin: 0 0 0.5rem 0;
            font-size: 0.9rem;
        }

        header nav a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        /* Main Content */
        main {
            max-width: 1000px;
            margin: 20px auto;
            padding: 0 20px;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: 40px;
        }

        footer p {
            margin: 0.3rem 0;
            font-size: 0.9rem;
        }
    </style>

    {{-- Estilos adicionales de las páginas hijas --}}
    @stack('styles')
</head>
<body>
    {{-- Encabezado --}}
    <header>
        <h1>Sistema de Gestión de Productos</h1>
        <p>Actividad Evaluable - Laravel</p>
        <nav>
            <a href="/">Inicio</a>
            <a href="/productos">Productos</a>
        </nav>
    </header>

    {{-- Contenido principal --}}
    <main>
        @yield('content')
    </main>

    {{-- Pie de página --}}
    <footer>
        <p>&copy; {{ date('Y') }} - Actividad Evaluable Laravel - Héctor Olivera</p>
        <p>Criterios de Evaluación: 1d, 2a, 2c, 3a, 3c, 4a, 4c, 4d</p>
    </footer>

    {{-- Scripts adicionales de las páginas hijas --}}
    @stack('scripts')
</body>
</html>
