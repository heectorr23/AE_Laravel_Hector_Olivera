# 🎯 BUENAS PRÁCTICAS APLICADAS EN EL PROYECTO

**Proyecto:** Sistema de Gestión de Productos  
**Alumno:** Héctor Olivera (HOA)  
**Framework:** Laravel 12.x  
**Fecha:** Octubre 2025

---

## 📚 ÍNDICE

1. [Arquitectura y Organización](#1-arquitectura-y-organización)
2. [Separación de Responsabilidades](#2-separación-de-responsabilidades)
3. [Nomenclatura y Convenciones](#3-nomenclatura-y-convenciones)
4. [Documentación del Código](#4-documentación-del-código)
5. [Modelo y Base de Datos](#5-modelo-y-base-de-datos)
6. [Controladores](#6-controladores)
7. [Vistas y Blade](#7-vistas-y-blade)
8. [Rutas](#8-rutas)
9. [Seguridad](#9-seguridad)
10. [Mantenibilidad y Escalabilidad](#10-mantenibilidad-y-escalabilidad)

---

## 1. 📐 ARQUITECTURA Y ORGANIZACIÓN

### ✅ Patrón MVC (Model-View-Controller)

El proyecto sigue estrictamente el patrón MVC de Laravel:

```
┌─────────────┐
│   USUARIO   │
└──────┬──────┘
       │
       ↓
┌─────────────────────────────────────┐
│         RUTAS (web.php)             │
│  Define puntos de entrada           │
└──────────────┬──────────────────────┘
               │
               ↓
┌─────────────────────────────────────┐
│    CONTROLADOR                      │
│    Producto_HOA_Controller          │
│    - Recibe peticiones              │
│    - Procesa lógica                 │
│    - Interactúa con modelo          │
└──────────┬──────────┬────────────────┘
           │          │
           ↓          ↓
    ┌──────────┐  ┌──────────┐
    │  MODELO  │  │   VISTA  │
    │Product_  │  │productos/│
    │  HOA     │  │index.blade│
    │          │  │show.blade│
    └────┬─────┘  └─────┬────┘
         │              │
         ↓              ↓
    ┌──────────┐  ┌──────────┐
    │ BASE DE  │  │  HTML +  │
    │  DATOS   │  │   CSS    │
    └──────────┘  └──────────┘
```

**Beneficios aplicados:**
- ✅ **Separación clara** de cada componente
- ✅ **Facilita el mantenimiento** (cambios aislados)
- ✅ **Reutilización** de componentes
- ✅ **Testeo independiente** de cada capa

### ✅ Estructura de Directorios

```
AE_HOA/
│
├── app/
│   ├── Http/Controllers/          ← Lógica de aplicación
│   │   └── Producto_HOA_Controller.php
│   └── Models/                    ← Modelos de datos
│       └── Producto_HOA.php
│
├── database/
│   ├── migrations/                ← Esquema de BD
│   │   └── *_create_productos_HOA_table.php
│   └── seeders/                   ← Datos de prueba
│       └── ProductoSeeder.php
│
├── resources/
│   └── views/                     ← Capa de presentación
│       ├── layouts/
│       │   └── app.blade.php
│       └── productos/
│           ├── index.blade.php
│           └── show.blade.php
│
└── routes/
    └── web.php                    ← Definición de rutas
```

**Por qué es buena práctica:**
- 📁 **Organización lógica** por responsabilidad
- 🔍 **Fácil localización** de archivos
- 👥 **Trabajo en equipo** sin conflictos
- 📦 **Escalabilidad** del proyecto

---

## 2. 🎭 SEPARACIÓN DE RESPONSABILIDADES

### ✅ Principio Single Responsibility (SRP)

Cada componente tiene **una única responsabilidad**:

#### **Controlador** - Solo lógica de aplicación

```php
// ✅ CORRECTO - Solo coordina y prepara datos
public function index()
{
    $productos = Producto_HOA::orderBy('nombre', 'asc')->get();
    return view('productos.index', compact('productos'));
}

// ❌ INCORRECTO - Mezcla lógica con presentación
public function index()
{
    $productos = Producto_HOA::all();
    echo "<table>";
    foreach($productos as $p) {
        echo "<tr><td>".$p->nombre."</td></tr>";
    }
    echo "</table>";
}
```

#### **Modelo** - Solo define estructura y relaciones

```php
// ✅ CORRECTO - Define estructura y comportamiento de datos
class Producto_HOA extends Model
{
    protected $table = 'productos';
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock'];
    protected $casts = ['precio' => 'decimal:2'];
}

// ❌ INCORRECTO - Mezcla lógica de presentación
class Producto_HOA extends Model
{
    public function mostrarHTML() {
        return "<div>".$this->nombre."</div>";
    }
}
```

#### **Vista** - Solo presentación

```blade
{{-- ✅ CORRECTO - Solo muestra datos --}}
@foreach($productos as $producto)
    <td>{{ $producto->nombre }}</td>
    <td>{{ number_format($producto->precio, 2) }}€</td>
@endforeach

{{-- ❌ INCORRECTO - Lógica de negocio en vista --}}
@php
    $productos = DB::table('productos')->get();
    $total = 0;
    foreach($productos as $p) {
        $total += $p->precio;
    }
@endphp
```

**Beneficios obtenidos:**
- ✅ **Código más limpio** y legible
- ✅ **Mantenimiento simplificado**
- ✅ **Testing más fácil**
- ✅ **Reutilización** de componentes

---

## 3. 📝 NOMENCLATURA Y CONVENCIONES

### ✅ Nombres Descriptivos y Claros

#### **Clases** - PascalCase con sufijos identificadores

```php
// ✅ BUENAS PRÁCTICAS
class Producto_HOA extends Model              // Modelo con iniciales
class Producto_HOA_Controller extends Controller  // Controlador con sufijo
class ProductoSeeder extends Seeder           // Seeder con sufijo

// ❌ MALAS PRÁCTICAS
class p extends Model                         // Nombre ambiguo
class Controller1 extends Controller          // Sin contexto
class data extends Seeder                     // Nombre genérico
```

#### **Métodos** - camelCase con verbos de acción

```php
// ✅ BUENAS PRÁCTICAS
public function index()                       // Verbo + contexto
public function show($id)                     // Acción clara
public function obtenerProductosActivos()     // Descriptivo

// ❌ MALAS PRÁCTICAS
public function i()                           // No descriptivo
public function datos($x)                     // Ambiguo
public function metodo1()                     // Sin significado
```

#### **Variables** - camelCase descriptivo

```php
// ✅ BUENAS PRÁCTICAS
$productos = Producto_HOA::all();             // Plurales para colecciones
$producto = Producto_HOA::find($id);          // Singular para instancia
$productoData = ['nombre' => 'Laptop'];       // Sufijo describe tipo

// ❌ MALAS PRÁCTICAS
$p = Producto_HOA::all();                     // Abreviación confusa
$data = Producto_HOA::find($id);              // Nombre genérico
$x = ['nombre' => 'Laptop'];                  // Sin contexto
```

#### **Archivos de Vistas** - snake_case descriptivo

```php
// ✅ BUENAS PRÁCTICAS
index.blade.php                               // Propósito claro
show.blade.php                                // Acción identificable
app.blade.php                                 // Layout principal

// ❌ MALAS PRÁCTICAS
p1.blade.php                                  // Sin significado
vista.blade.php                               // Demasiado genérico
x.blade.php                                   // Incomprensible
```

#### **Rutas** - Nombres consistentes

```php
// ✅ BUENAS PRÁCTICAS
Route::get('/productos', ...)->name('productos.index');
Route::get('/productos/{id}', ...)->name('productos.show');

// ❌ MALAS PRÁCTICAS
Route::get('/p', ...)->name('p1');
Route::get('/ver/{id}', ...)->name('v');
```

**Estándares seguidos:**
- ✅ **PSR-12** para código PHP
- ✅ **Convenciones de Laravel** para estructura
- ✅ **Nombres en español** para el dominio (productos)
- ✅ **Nombres en inglés** para métodos estándar (index, show)

---

## 4. 📖 DOCUMENTACIÓN DEL CÓDIGO

### ✅ Comentarios PHPDoc

#### **Documentación de Clases**

```php
/**
 * Controlador Producto_HOA_Controller (Héctor Olivera - Iniciales)
 * 
 * Maneja las operaciones relacionadas con los productos.
 * Implementa las acciones para listar productos y mostrar detalles individuales.
 * 
 * Aplica buenas prácticas:
 * - Separación de responsabilidades (lógica en controlador, no en vistas)
 * - Nombres descriptivos y claros
 * - Comentarios explicativos
 * - Manejo de errores
 */
class Producto_HOA_Controller extends Controller
{
    // ...
}
```

**Elementos incluidos:**
- 📝 **Descripción** del propósito
- 👤 **Autor** e iniciales
- 🎯 **Responsabilidades** principales
- 📋 **Buenas prácticas** aplicadas

#### **Documentación de Métodos**

```php
/**
 * Muestra la lista de todos los productos
 * 
 * Este método obtiene todos los productos de la base de datos
 * y los pasa a la vista para su visualización.
 * 
 * @return \Illuminate\View\View
 */
public function index()
{
    // Obtener todos los productos ordenados por nombre
    $productos = Producto_HOA::orderBy('nombre', 'asc')->get();
    
    // Retornar la vista con los productos
    return view('productos.index', compact('productos'));
}
```

**Elementos incluidos:**
- 📝 **Qué hace** el método
- 📋 **Cómo funciona** (descripción)
- 🔙 **Qué retorna** (@return)
- 📥 **Parámetros** (@param si los hay)

#### **Comentarios en Vistas Blade**

```blade
{{-- 
    Vista: Lista de Productos (index)
    Autor: Héctor Olivera (HOA)
    Descripción: Muestra todos los productos en formato tabla
    Aplica herencia de plantilla base con header y footer
--}}
@extends('layouts.app')

{{-- Iteramos sobre todos los productos --}}
@foreach($productos as $producto)
    {{-- Lógica para mostrar el stock con diferentes estilos --}}
    @if($producto->stock > 10)
        <span class="stock-disponible">{{ $producto->stock }}</span>
    @endif
@endforeach
```

**Beneficios:**
- 📚 **Código autodocumentado**
- 👥 **Facilita trabajo en equipo**
- 🔄 **Mantenimiento más rápido**
- 🎓 **Curva de aprendizaje reducida**

---

## 5. 💾 MODELO Y BASE DE DATOS

### ✅ Migraciones con Tipos de Datos Apropiados

```php
public function up(): void
{
    Schema::create('productos', function (Blueprint $table) {
        $table->id();                           // ✅ ID autoincremental
        $table->string('nombre', 100);          // ✅ Longitud definida
        $table->text('descripcion');            // ✅ Texto largo
        $table->decimal('precio', 10, 2);       // ✅ Decimal para dinero
        $table->integer('stock')->default(0);   // ✅ Entero con default
        $table->timestamps();                   // ✅ Auditoría automática
    });
}
```

**Buenas prácticas aplicadas:**
- ✅ **Tipos de datos correctos** según contenido
- ✅ **Longitudes definidas** para strings
- ✅ **Valores por defecto** apropiados
- ✅ **Timestamps** para auditoría
- ✅ **Método down()** para reversibilidad

### ✅ Modelo Eloquent Bien Configurado

```php
class Producto_HOA extends Model
{
    /**
     * La tabla asociada al modelo
     */
    protected $table = 'productos';

    /**
     * Los atributos que son asignables en masa
     * SEGURIDAD: Previene asignación masiva no controlada
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
    ];

    /**
     * Los atributos que deben ser casteados a tipos nativos
     * CONSISTENCIA: Garantiza tipos correctos
     */
    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
    ];
}
```

**Beneficios de seguridad:**
- 🔒 **$fillable** previene asignación masiva no autorizada
- 🎯 **$casts** garantiza consistencia de tipos
- 📊 **$table** especifica tabla explícitamente
- ✅ **Validación implícita** de datos

### ✅ Uso de Eloquent ORM

```php
// ✅ BUENA PRÁCTICA - Eloquent ORM
$productos = Producto_HOA::orderBy('nombre', 'asc')->get();
$producto = Producto_HOA::findOrFail($id);

// ❌ MALA PRÁCTICA - SQL directo sin protección
$productos = DB::select("SELECT * FROM productos WHERE id = $id");
```

**Ventajas de Eloquent:**
- 🔒 **Protección contra SQL Injection**
- 🎨 **Sintaxis elegante y legible**
- 🔄 **Caché automático de queries**
- 📦 **Relaciones fáciles de manejar**

---

## 6. 🎮 CONTROLADORES

### ✅ Controladores Delgados (Thin Controllers)

```php
// ✅ BUENA PRÁCTICA - Controlador delgado
public function index()
{
    $productos = Producto_HOA::orderBy('nombre', 'asc')->get();
    return view('productos.index', compact('productos'));
}

// ❌ MALA PRÁCTICA - Controlador con demasiada lógica
public function index()
{
    $productos = Producto_HOA::all();
    
    // Calcular estadísticas
    $total = 0;
    $disponibles = 0;
    foreach($productos as $p) {
        $total += $p->precio * $p->stock;
        if($p->stock > 0) $disponibles++;
    }
    
    // Formatear datos
    $productosFormateados = [];
    foreach($productos as $p) {
        $productosFormateados[] = [
            'nombre' => strtoupper($p->nombre),
            'precio' => number_format($p->precio, 2)
        ];
    }
    
    return view('productos.index', [
        'productos' => $productosFormateados,
        'total' => $total,
        'disponibles' => $disponibles
    ]);
}
```

### ✅ Manejo de Errores

```php
// ✅ BUENA PRÁCTICA - findOrFail lanza 404 automáticamente
public function show($id)
{
    $producto = Producto_HOA::findOrFail($id);
    return view('productos.show', compact('producto'));
}

// ❌ MALA PRÁCTICA - Sin manejo de errores
public function show($id)
{
    $producto = Producto_HOA::find($id);
    return view('productos.show', compact('producto'));
    // Si no existe: error fatal
}
```

### ✅ Métodos con Responsabilidad Única

```php
// ✅ BUENA PRÁCTICA - Cada método hace una cosa
public function index()  // Solo lista
{
    $productos = Producto_HOA::orderBy('nombre', 'asc')->get();
    return view('productos.index', compact('productos'));
}

public function show($id)  // Solo muestra detalle
{
    $producto = Producto_HOA::findOrFail($id);
    return view('productos.show', compact('producto'));
}

// ❌ MALA PRÁCTICA - Método que hace muchas cosas
public function productos($action = 'list', $id = null)
{
    if($action == 'list') {
        // Lógica de listado
    } elseif($action == 'show') {
        // Lógica de detalle
    } elseif($action == 'edit') {
        // Lógica de edición
    }
}
```

---

## 7. 🎨 VISTAS Y BLADE

### ✅ Herencia de Plantillas

```blade
{{-- ✅ BUENA PRÁCTICA - Layout base reutilizable --}}

{{-- layouts/app.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - AE_HOA</title>
    @stack('styles')
</head>
<body>
    <header>
        {{-- Header común --}}
    </header>
    
    <main>
        @yield('content')
    </main>
    
    <footer>
        {{-- Footer común --}}
    </footer>
    
    @stack('scripts')
</body>
</html>

{{-- productos/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Lista de Productos')

@section('content')
    {{-- Contenido específico --}}
@endsection
```

**Beneficios:**
- 🔄 **DRY** (Don't Repeat Yourself)
- 🎨 **Consistencia** visual
- 🔧 **Cambios centralizados**
- 📦 **Reutilización** de código

### ✅ Directivas Blade en lugar de PHP Puro

```blade
{{-- ✅ BUENA PRÁCTICA - Directivas Blade --}}
@if($producto->stock > 10)
    <span class="stock-disponible">{{ $producto->stock }}</span>
@elseif($producto->stock > 0)
    <span class="stock-bajo">{{ $producto->stock }}</span>
@else
    <span class="stock-agotado">Agotado</span>
@endif

@foreach($productos as $producto)
    <tr>
        <td>{{ $producto->nombre }}</td>
    </tr>
@endforeach

{{-- ❌ MALA PRÁCTICA - PHP puro en Blade --}}
<?php if($producto->stock > 10) { ?>
    <span class="stock-disponible"><?php echo $producto->stock; ?></span>
<?php } ?>
```

### ✅ Escape Automático de Datos

```blade
{{-- ✅ BUENA PRÁCTICA - Escape automático con {{ }} --}}
<h1>{{ $producto->nombre }}</h1>
<p>{{ $producto->descripcion }}</p>

{{-- ❌ PELIGROSO - Sin escape con {!! !!} --}}
<h1>{!! $producto->nombre !!}</h1>
{{-- Vulnerable a XSS si nombre contiene HTML malicioso --}}
```

### ✅ Helper Functions para Formato

```blade
{{-- ✅ BUENA PRÁCTICA - Helpers de Laravel --}}
<td>{{ number_format($producto->precio, 2) }}€</td>
<td>{{ Str::limit($producto->descripcion, 80) }}</td>
<td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>

{{-- ❌ MALA PRÁCTICA - Lógica compleja en vista --}}
<td>
    @php
        $precio = $producto->precio;
        $decimales = number_format($precio, 2);
        $conSimbolo = $decimales . '€';
    @endphp
    {{ $conSimbolo }}
</td>
```

---

## 8. 🛣️ RUTAS

### ✅ Rutas Nombradas

```php
// ✅ BUENA PRÁCTICA - Rutas con nombre
Route::get('/productos', [Producto_HOA_Controller::class, 'index'])
    ->name('productos.index');

Route::get('/productos/{id}', [Producto_HOA_Controller::class, 'show'])
    ->name('productos.show');

// En la vista
<a href="{{ route('productos.show', $producto->id) }}">Ver</a>

// ❌ MALA PRÁCTICA - URLs hardcodeadas
<a href="/productos/{{ $producto->id }}">Ver</a>
```

**Ventajas:**
- 🔗 **URLs centralizadas** (cambios en un solo lugar)
- 🔒 **Menos errores** de escritura
- 📝 **Código más legible**
- 🔄 **Refactorización segura**

### ✅ Organización por Recurso

```php
// ✅ BUENA PRÁCTICA - Agrupación lógica
// Rutas para productos
Route::get('/productos', [Producto_HOA_Controller::class, 'index'])
    ->name('productos.index');
Route::get('/productos/{id}', [Producto_HOA_Controller::class, 'show'])
    ->name('productos.show');

// Rutas para categorías (futuro)
Route::get('/categorias', [CategoriaController::class, 'index'])
    ->name('categorias.index');
```

### ✅ Comentarios Descriptivos

```php
/**
 * Rutas de la aplicación - Héctor Olivera (HOA)
 * 
 * Define todas las rutas web de la aplicación.
 * Organiza las rutas por funcionalidad y aplica nombres descriptivos.
 */

// Ruta principal - Redirige al listado de productos
Route::get('/', function () {
    return redirect()->route('productos.index');
});

// Rutas para productos - Utilizando Producto_HOA_Controller
Route::get('/productos', [Producto_HOA_Controller::class, 'index'])
    ->name('productos.index');
```

---

## 9. 🔒 SEGURIDAD

### ✅ Protección contra SQL Injection

```php
// ✅ SEGURO - Eloquent ORM con parámetros vinculados
$producto = Producto_HOA::findOrFail($id);

// ❌ INSEGURO - SQL directo sin sanitización
$producto = DB::select("SELECT * FROM productos WHERE id = $id");
```

### ✅ Protección contra Mass Assignment

```php
// Modelo con $fillable
protected $fillable = ['nombre', 'descripcion', 'precio', 'stock'];

// ✅ SEGURO - Solo campos permitidos
Producto_HOA::create($request->all());

// ❌ INSEGURO - Sin protección
// $producto->fill($request->all());  // Sin $fillable definido
```

### ✅ Escape de Salida (XSS Prevention)

```blade
{{-- ✅ SEGURO - Escape automático --}}
<h1>{{ $producto->nombre }}</h1>

{{-- ❌ PELIGROSO - Sin escape --}}
<h1>{!! $producto->nombre !!}</h1>
```

### ✅ CSRF Protection

```blade
{{-- Laravel automáticamente protege formularios POST/PUT/DELETE --}}
<form method="POST">
    @csrf  {{-- Token CSRF automático --}}
    <input type="text" name="nombre">
</form>
```

---

## 10. 🔧 MANTENIBILIDAD Y ESCALABILIDAD

### ✅ Código DRY (Don't Repeat Yourself)

```blade
{{-- ✅ BUENA PRÁCTICA - Layout reutilizable --}}
@extends('layouts.app')

{{-- ❌ MALA PRÁCTICA - Código duplicado en cada vista --}}
<!DOCTYPE html>
<html>
<head>...</head>
<body>
    <header>...</header>  {{-- Repetido en cada vista --}}
    <!-- Contenido -->
    <footer>...</footer>  {{-- Repetido en cada vista --}}
</body>
</html>
```

### ✅ Configuración Centralizada

```php
// .env - Configuración sensible
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=ae_hoa_db
DB_USERNAME=root
DB_PASSWORD=curso

// ✅ BUENA PRÁCTICA - Usar config()
$connection = config('database.default');

// ❌ MALA PRÁCTICA - Valores hardcodeados
$connection = 'mysql';
$host = '127.0.0.1';
```

### ✅ Seeders para Datos de Prueba

```php
// ✅ BUENA PRÁCTICA - Seeder estructurado
class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Laptop', 'precio' => 899.99],
            ['nombre' => 'Mouse', 'precio' => 79.99],
        ];
        
        foreach ($productos as $productoData) {
            Producto_HOA::create($productoData);
        }
    }
}

// Ejecutar: php artisan db:seed --class=ProductoSeeder
```

**Beneficios:**
- 🧪 **Testing rápido**
- 🔄 **Entorno reproducible**
- 👥 **Onboarding de nuevos desarrolladores**

### ✅ Git Ignore para Archivos Sensibles

```gitignore
# ✅ Archivos excluidos del control de versiones
.env
/vendor/
/node_modules/
/public/storage
```

---

## 📊 RESUMEN DE BUENAS PRÁCTICAS

### ✅ Checklist de Cumplimiento

- [x] **Arquitectura MVC** estricta
- [x] **Separación de responsabilidades** clara
- [x] **Nombres descriptivos** en todo el código
- [x] **Documentación PHPDoc** completa
- [x] **Tipos de datos apropiados** en BD
- [x] **Eloquent ORM** en lugar de SQL directo
- [x] **$fillable** para seguridad
- [x] **findOrFail()** para manejo de errores
- [x] **Controladores delgados**
- [x] **Herencia de plantillas** Blade
- [x] **Directivas Blade** en lugar de PHP
- [x] **Escape automático** de datos
- [x] **Rutas nombradas**
- [x] **Código DRY**
- [x] **Configuración en .env**
- [x] **Seeders para datos de prueba**
- [x] **Comentarios explicativos**
- [x] **Estructura organizada**

### 🎯 Impacto en Criterios de Evaluación

| Criterio | Buenas Prácticas Aplicadas |
|----------|----------------------------|
| **CE 4c** - Organizar lógica | ✅ Separación MVC, controladores delgados, sin lógica en vistas |
| **CE 4d** - Buenas prácticas | ✅ Nombres claros, comentarios, estructura, DRY, seguridad |

### 🏆 Beneficios Obtenidos

1. **Mantenibilidad**: Código fácil de entender y modificar
2. **Escalabilidad**: Estructura preparada para crecer
3. **Seguridad**: Protecciones contra vulnerabilidades comunes
4. **Colaboración**: Código legible para trabajo en equipo
5. **Testing**: Componentes independientes testeables
6. **Performance**: Uso eficiente de recursos
7. **Documentación**: Código autodocumentado
8. **Consistencia**: Estándares aplicados uniformemente

---

## 📚 REFERENCIAS

- [Laravel Best Practices](https://github.com/alexeymezenin/laravel-best-practices)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [Laravel Documentation](https://laravel.com/docs)
- [Clean Code by Robert C. Martin](https://www.amazon.com/Clean-Code-Handbook-Software-Craftsmanship/dp/0132350882)

---

**Alumno:** Héctor Olivera (HOA)  
**Fecha:** Octubre 2025  
**Estado:** ✅ APLICADAS Y DOCUMENTADAS
