<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ViewComponentsTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__, 2) . '/app/Core/helpers.php';
        require_once dirname(__DIR__, 2) . '/app/Core/http.php';
        if (!defined('DS')) {
            define('DS', DIRECTORY_SEPARATOR);
        }
        if (!defined('BASE_PATH')) {
            define('BASE_PATH', dirname(__DIR__, 2));
        }
        if (!defined('BASE_URL')) {
            define('BASE_URL', '/');
        }
    }

    public function testTodosLosModalesRenderizanSinWarningsNiBloquesFaltantes(): void
    {
        $GLOBALS['__s13_view_context'] = [
            'canCreate'       => true,
            'canEdit'         => true,
            'canDelete'       => true,
            'canWrite'        => true,
            'fotoUsuarioUrl'  => '',
            'fotoEmpleadoUrl' => '',
        ];

        $modales = glob(BASE_PATH . '/resources/views/modals/*/*.php') ?: [];
        $this->assertGreaterThanOrEqual(18, count($modales));

        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            throw new \ErrorException($message, 0, $severity, $file, $line);
        });

        try {
            foreach ($modales as $archivo) {
                $area = basename(dirname($archivo));
                $nombre = basename($archivo, '.php');

                ob_start();
                renderModal("{$area}/{$nombre}");
                $html = (string) ob_get_clean();

                $this->assertStringContainsString('class="modal fade"', $html, "Modal {$area}/{$nombre} inválido.");
                $this->assertStringContainsString('<h', $html, "Modal {$area}/{$nombre} sin cabecera válida.");
                $this->assertStringNotContainsString('Bloque no encontrado', $html);
            }
        } finally {
            restore_error_handler();
            unset($GLOBALS['__s13_view_context']);
        }
    }

    public function testComponentesPartialsRenderizanSinWarnings(): void
    {
        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            throw new \ErrorException($message, 0, $severity, $file, $line);
        });

        try {
            ob_start();
            renderBlock('partials/modal_header', ['idTitulo' => 't1', 'titulo' => 'Prueba']);
            renderBlock('partials/modal_footer', ['btnGuardarId' => 'b1', 'textoGuardar' => 'Guardar']);
            renderBlock('partials/modal_footer', ['soloCerrar' => true]);
            renderBlock('partials/kpi_mini', ['label' => 'KPI', 'valHtml' => '<strong>10</strong>']);
            $html = (string) ob_get_clean();

            $this->assertStringContainsString('<h5 class="modal-title fw-bold" id="t1">Prueba</h5>', $html);
            $this->assertStringContainsString('id="b1"', $html);
            $this->assertStringContainsString('Cerrar', $html);
            $this->assertStringContainsString('<strong>10</strong>', $html);
        } finally {
            restore_error_handler();
        }
    }
}
