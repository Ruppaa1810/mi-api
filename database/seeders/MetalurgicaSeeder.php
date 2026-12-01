<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;

class MetalurgicaSeeder extends Seeder
{
    public function run(): void
    {
        $sinpar = Marca::create(['nombre' => 'Sinpar']);
        $acindar = Marca::create(['nombre' => 'Acindar']);
        $conarco = Marca::create(['nombre' => 'Conarco']);
        $dowen = Marca::create(['nombre' => 'Dowen Pagio']);
        $generico = Marca::create(['nombre' => 'Genérico']);

        $catPerfiles = Categoria::create(['nombre' => 'Perfiles y Hierros']);
        $catCorte = Categoria::create(['nombre' => 'Abrasivos y Corte']);
        $catSoldadura = Categoria::create(['nombre' => 'Soldadura e Insumos']);
        $catEstructuras = Categoria::create(['nombre' => 'Estructuras Estándar']);

        Producto::create([
            'nombre' => 'Hierro Angulo 1 x 1/8 (Barra 6m)',
            'descripcion' => 'Perfil de hierro ángulo laminado en caliente, ideal para herrería y estructuras.',
            'precio' => 24500.00,
            'stock' => 40,
            'unidad_medida' => 'metro',
            'categoria_id' => $catPerfiles->id,
            'marca_id' => $acindar->id,
            'imagen_url' => 'https://metalpoint-front.vercel.app/productos/angulo.svg'
        ]);

        Producto::create([
            'nombre' => 'Caño Estructural Cuadrado 40x40 (Espesor 1.6mm)',
            'descripcion' => 'Tubo estructural de acero ideal para marcos de portones y rejas.',
            'precio' => 32000.00,
            'stock' => 25,
            'unidad_medida' => 'metro',
            'categoria_id' => $catPerfiles->id,
            'marca_id' => $acindar->id,
            'imagen_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8d/GI_Hollow.20161129_070225.jpg/500px-GI_Hollow.20161129_070225.jpg'
        ]);

        Producto::create([
            'nombre' => 'Disco de Corte Flap 4.5 pulgadas',
            'descripcion' => 'Disco para amoladora angular, ideal para desbaste fino de soldaduras.',
            'precio' => 1800.00,
            'stock' => 150,
            'unidad_medida' => 'unidad',
            'categoria_id' => $catCorte->id,
            'marca_id' => $sinpar->id,
            'imagen_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/4e/Flexible_Flap_Disc_D100mm.jpg/500px-Flexible_Flap_Disc_D100mm.jpg'
        ]);

        Producto::create([
            'nombre' => 'Electrodos Punta Azul 6013 (Kilo)',
            'descripcion' => 'Electrodos para soldadura eléctrica de acero al carbono, arco suave.',
            'precio' => 6500.00,
            'stock' => 80,
            'unidad_medida' => 'kg',
            'categoria_id' => $catSoldadura->id,
            'marca_id' => $conarco->id,
            'imagen_url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8f/Types_of_welding_electrode.jpg/500px-Types_of_welding_electrode.jpg'
        ]);

        Producto::create([
            'nombre' => 'Canasto de Basura Estándar para Vereda',
            'descripcion' => 'Canasto reforzado con metal desplegado y base para cementar.',
            'precio' => 45000.00,
            'stock' => 5,
            'unidad_medida' => 'unidad',
            'categoria_id' => $catEstructuras->id,
            'marca_id' => $generico->id,
            'imagen_url' => 'https://metalpoint-front.vercel.app/productos/canasto.svg'
        ]);
    }
}
