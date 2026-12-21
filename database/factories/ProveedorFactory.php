<?php

declare(strict_types=1);

use Faker\Factory as FakerFactory;

return new class {
    public function definition(int $index = 0, array $overrides = []): array
    {
        $faker = FakerFactory::create('es_VE');

        return array_merge([
            'id_proveedor' => generarIdEntidad('proveedor', 'ADMI', $index),
            'rif'          => 'J-' . $faker->numberBetween(30000000, 49999999) . '-' . $faker->numberBetween(0, 9),
            'razon_social' => 'Distribuidora ' . $faker->lastName() . ' Autopartes C.A.',
            'telefono'     => '0251-' . $faker->numerify('#######'),
            'correo'       => $faker->companyEmail(),
            'direccion'    => 'Zona Industrial ' . $faker->randomElement(['I', 'II', 'III']) . ', Barquisimeto',
            'estado'       => 1,
        ], $overrides);
    }
};
