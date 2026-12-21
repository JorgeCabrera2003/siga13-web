<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;

return new class {
    public function definition(int $index = 0, array $overrides = []): array
    {
        $faker = FakerFactory::create('es_VE');
        $modelos = [
            ['Toyota', 'Corolla'], ['Toyota', 'Hilux'], ['Chevrolet', 'Aveo'],
            ['Chevrolet', 'Optra'], ['Ford', 'Fiesta'], ['Ford', 'EcoSport'],
            ['Hyundai', 'Accent'], ['Hyundai', 'Tucson'], ['Mitsubishi', 'Lancer'],
            ['Kia', 'Rio'], ['Nissan', 'Sentra'], ['Chery', 'Orinoco'],
        ];
        [$marca, $modelo] = $faker->randomElement($modelos);
        $placa = strtoupper($faker->lexify('??') . $faker->numerify('###') . $faker->lexify('??'));

        return array_merge([
            'id_vehiculo'        => generarIdEntidad('vehiculo', 'ADMI', $index),
            'id_cliente'         => $overrides['id_cliente'] ?? '',
            'placa'              => $placa,
            'marca'              => $marca,
            'modelo'             => $modelo,
            'anio'               => $faker->numberBetween(2005, 2024),
            'color'              => $faker->randomElement(['Blanco', 'Plata', 'Gris', 'Negro', 'Azul', 'Rojo', 'Vinotinto']),
            'serial_carroceria'  => strtoupper($faker->bothify('9FB########??????')),
            'tipo_combustible'   => 'Gasolina',
            'kilometraje_actual' => $faker->numberBetween(35000, 240000),
            'estado'             => 1,
        ], $overrides);
    }
};
