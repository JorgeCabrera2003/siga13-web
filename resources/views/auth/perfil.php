<?php
renderBlock('layouts/app_top', ['activePage' => 'Perfil', 'pageTitle' => 'Mi Perfil de Usuario']);

$iniciales = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) ($perfil['username'] ?? 'US')) ?: 'US', 0, 2));
$fotoUsuarioUrl = !empty($perfil['foto_url']) ? (BASE_URL . ltrim((string) $perfil['foto_url'], '/')) : '';
$fotoEmpleadoUrl = !empty($empleado['foto_url']) ? (BASE_URL . ltrim((string) $empleado['foto_url'], '/')) : '';
$esActivo = (int) ($perfil['estado'] ?? 1) === 1;
$esquemaPago = match ($empleado['tipo_pago'] ?? '') {
    'gerencia'     => 'Gerencia',
    '50_porciento' => 'Comisión 50% por servicio',
    'sueldo_fijo'  => 'Sueldo fijo semanal',
    default        => 'No especificado',
};

$perfilVars = compact('iniciales', 'fotoUsuarioUrl', 'fotoEmpleadoUrl', 'esActivo', 'esquemaPago');

renderBlock('auth/partials/perfil_portada', $perfilVars);
?>

<div class="tab-content s13-fade-in" id="perfilTabContent">
    <?php
    renderBlock('auth/partials/perfil_tab_resumen', $perfilVars);
    renderBlock('auth/partials/perfil_tab_datos');
    renderBlock('auth/partials/perfil_tab_rol');
    renderBlock('auth/partials/perfil_tab_seguridad');
    renderBlock('auth/partials/perfil_tab_apariencia');
    ?>
</div>

<?php renderModal('auth/foto_perfil', $perfilVars); ?>

<script type="module" src="<?= assetUrl('js/Handlers/PerfilHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
