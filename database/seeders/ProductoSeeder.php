<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto_HOA;

/**
 * Seeder para la tabla productos
 * 
 * Crea datos de prueba para productos con información variada
 * que permite visualizar correctamente el funcionamiento de la aplicación.
 */
class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Inserta productos de ejemplo en la base de datos.
     */
    public function run(): void
    {
        // Array de productos de ejemplo
        $productos = [
            [
                'nombre' => 'Laptop HP Pavilion',
                'descripcion' => 'Laptop de alto rendimiento con procesador Intel Core i7, 16GB RAM, 512GB SSD. Ideal para trabajo y entretenimiento.',
                'precio' => 899.99,
                'stock' => 15
            ],
            [
                'nombre' => 'Mouse Logitech MX Master',
                'descripcion' => 'Mouse inalámbrico ergonómico con sensor de alta precisión y batería de larga duración.',
                'precio' => 79.99,
                'stock' => 45
            ],
            [
                'nombre' => 'Teclado Mecánico Corsair',
                'descripcion' => 'Teclado mecánico RGB con switches Cherry MX Red, retroiluminación personalizable.',
                'precio' => 129.50,
                'stock' => 30
            ],
            [
                'nombre' => 'Monitor Samsung 27"',
                'descripcion' => 'Monitor curvo de 27 pulgadas, resolución QHD 2560x1440, panel VA, 144Hz.',
                'precio' => 349.00,
                'stock' => 8
            ],
            [
                'nombre' => 'Auriculares Sony WH-1000XM4',
                'descripcion' => 'Auriculares inalámbricos con cancelación de ruido líder en la industria, audio de alta resolución.',
                'precio' => 279.99,
                'stock' => 22
            ],
            [
                'nombre' => 'Webcam Logitech C920',
                'descripcion' => 'Webcam Full HD 1080p con micrófono estéreo integrado, ideal para videollamadas profesionales.',
                'precio' => 69.99,
                'stock' => 50
            ],
            [
                'nombre' => 'Disco Duro Externo 2TB',
                'descripcion' => 'Disco duro externo portátil de 2TB, USB 3.0, compatible con Windows y Mac.',
                'precio' => 89.00,
                'stock' => 35
            ],
            [
                'nombre' => 'Router WiFi 6 TP-Link',
                'descripcion' => 'Router de última generación con WiFi 6, cobertura hasta 200m², velocidad hasta 3Gbps.',
                'precio' => 159.99,
                'stock' => 12
            ],
            [
                'nombre' => 'Tablet Samsung Galaxy Tab',
                'descripcion' => 'Tablet Android de 10.5 pulgadas, 6GB RAM, 128GB almacenamiento, incluye S Pen.',
                'precio' => 449.00,
                'stock' => 0
            ],
            [
                'nombre' => 'Impresora HP LaserJet',
                'descripcion' => 'Impresora láser monocromática, velocidad 40 ppm, WiFi, ideal para oficina.',
                'precio' => 199.99,
                'stock' => 18
            ]
        ];

        // Insertar cada producto en la base de datos
        foreach ($productos as $productoData) {
            Producto_HOA::create($productoData);
        }
    }
}
