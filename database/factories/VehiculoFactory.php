<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;

return new class {
    public function definition(int $index = 0, array $overrides = []): array
    {
        $faker = FakerFactory::create('es_VE');
        $modelos = ['MODV-001', 'MODV-002', 'MODV-003', 'MODV-004', 'MODV-005', 'MODV-006'];
        $idModelo = $overrides['id_modelo'] ?? $faker->randomElement($modelos);
        $placa = strtoupper($faker->lexify('??') . $faker->numerify('###') . $faker->lexify('??'));

        return array_merge([
            'id_vehiculo'        => generarIdEntidad('vehiculo', 'ADMI', $index),
            'id_cliente'         => $overrides['id_cliente'] ?? '',
            'placa'              => $placa,
            'id_modelo'          => $idModelo,
            'anio'               => $faker->numberBetween(2005, 2024),
            'color'              => $faker->randomElement(['Blanco', 'Plata', 'Gris', 'Negro', 'Azul', 'Rojo', 'Vinotinto']),
            'serial_carroceria'  => strtoupper($faker->bothify('9FB########??????')),
            'tipo_combustible'   => 'Gasolina',
            'kilometraje_actual' => $faker->numberBetween(35000, 240000),
            'estado'             => 1,
        ], $overrides);
    }
};
