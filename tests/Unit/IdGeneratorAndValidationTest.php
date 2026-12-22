<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Traits\IdGeneratorTrait;
use App\Traits\ValidationTrait;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class IdGeneratorAndValidationTest extends TestCase
{
    use IdGeneratorTrait;
    use ValidationTrait;

    public function testGenerarIdCumpleNomenclaturaYLongitud(): void
    {
        $id1 = self::generarId('CATR', 'admin', 0);
        $id2 = self::generarId('CATR', 'admin', 1);

        $this->assertStringStartsWith('CATR-ADMI-', $id1);
        $this->assertLessThanOrEqual(35, strlen($id1));
        $this->assertNotSame($id1, $id2);

        $meta = self::descomponerId($id1);
        $this->assertNotNull($meta);
        $this->assertSame('CATR', $meta['prefijo']);
        $this->assertSame('ADMI', $meta['usuario_tag']);
    }

    public function testGenerarIdPorEntidadResuelveConfiguradoYDinamico(): void
    {
        $idMapeado = self::generarIdPorEntidad('orden_trabajo', null, 0);
        $idDinamico = self::generarIdPorEntidad('garantia_taller', null, 1);

        $this->assertStringStartsWith('ORDE', $idMapeado);
        $this->assertStringStartsWith('GARA', $idDinamico);
        $this->assertLessThanOrEqual(35, strlen($idDinamico));
    }

    public function testValidarPatronAceptaYRechazaCorrectamente(): void
    {
        $ok = $this->validarPatron('Filtros y Lubricantes', 'nombre_objeto', 'Nombre');
        $this->assertSame('Filtros y Lubricantes', $ok);

        $this->assertSame('V-12345678', $this->normalizarCedulaRif('v', '12345678'));
        $this->assertSame('E-12345678', $this->normalizarCedulaRif('e', '12345678'));
        $this->assertNotSame(
            $this->normalizarCedulaRif('V', '12345678'),
            $this->normalizarCedulaRif('E', '12345678')
        );
        $this->assertSame('V-12345678', $this->validarPatron('V-12345678', 'cedula_rif', 'Cédula / RIF'));
        $this->assertSame('J-40248906-4', $this->validarPatron('J-40248906-4', 'cedula_rif', 'Cédula / RIF'));
        $this->assertSame('AB123CD', $this->validarPatron('AB123CD', 'placa', 'Placa'));
        $this->assertSame('Carlos Pérez', $this->capitalizarTexto('  carlos PÉREZ  '));
        $this->assertSame('CR-V', $this->capitalizarTexto('CR-V', false));

        $this->expectException(InvalidArgumentException::class);
        $this->validarPatron('ab', 'nombre_persona', 'Nombre');
    }
}
