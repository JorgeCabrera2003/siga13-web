<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\System\DashboardStats;
use App\Traits\AuthSessionTrait;

final class DashboardController
{
    use AuthSessionTrait;

    public function handle(): void
    {
        $this->verificarSesion();
        $resumen = (new DashboardStats())->obtenerResumen();
        $activePage = 'Dashboard';
        $pageTitle = 'Dashboard General';
        require BASE_PATH . DS . 'resources' . DS . 'views' . DS . 'dashboard' . DS . 'index.php';
    }
}
