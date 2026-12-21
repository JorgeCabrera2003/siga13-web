<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;

return new class {
    public function definition(int $index = 0, array $overrides = []): array
    {
        $faker = FakerFactory::create('es_VE');
        $marcas = ['Bosch', 'ACDelco', 'Denso', 'NGK', 'Monroe', 'Brembo', 'Inca', 'Motorcraft'];
        $costo = $faker->randomFloat(2, 6, 95);
        $precio = round($costo * $faker->randomFloat(2, 1.30, 1.55), 2);

        return array_merge([
            'id_repuesto'       => generarIdEntidad('repuesto', 'ADMI', $index),
            'id_categoria'      => $overrides['id_categoria'] ?? 'CATR-001',
            'id_proveedor'      => $overrides['id_proveedor'] ?? null,
            'codigo_sku'        => strtoupper($faker->bothify('REP-####-??')),
            'nombre'            => $overrides['nombre'] ?? ('Repuesto ' . $faker->word() . ' Automotriz'),
            'marca_repuesto'    => $faker->randomElement($marcas),
            'es_consumible'     => 0,
            'stock_actual'      => $faker->numberBetween(4, 30),
            'stock_minimo'      => 3,
            'precio_compra_usd' => $costo,
            'precio_venta_usd'  => $precio,
            'ubicacion_estante' => 'E-' . $faker->numberBetween(1, 6) . '-' . $faker->randomElement(['A', 'B', 'C']),
            'estado'            => 1,
        ], $overrides);
    }
};
