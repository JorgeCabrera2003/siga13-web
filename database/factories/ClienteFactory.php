<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;

return new class {
    public function definition(int $index = 0, array $overrides = []): array
    {
        $faker = FakerFactory::create('es_VE');
        $esFlota = ($index % 5 === 0);
        $prefCed = $esFlota ? 'J' : 'V';
        $numCed = $esFlota ? $faker->numberBetween(30000000, 49999999) : $faker->numberBetween(10000000, 29999999);

        return array_merge([
            'id_cliente'           => generarIdEntidad('cliente', 'ADMI', $index),
            'id_persona'           => generarIdEntidad('persona', 'ADMI', $index),
            'cedula_rif'           => "{$prefCed}-{$numCed}",
            'nombre_completo'      => $esFlota ? $faker->company() : $faker->name(),
            'telefono'             => '04' . $faker->randomElement(['12', '14', '16', '24', '26']) . '-' . $faker->numerify('#######'),
            'tipo'                 => $esFlota ? 'Flota' : 'Particular',
            'es_confianza_credito' => $esFlota ? 1 : 0,
            'estado'               => 1,
        ], $overrides);
    }
};
