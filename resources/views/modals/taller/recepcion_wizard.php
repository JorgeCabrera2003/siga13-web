<!-- Wizard de 3 Pasos: Recepción de Vehículos (CUN-05) -->
<div class="modal fade" id="modalRecepcionWizard" tabindex="-1" aria-labelledby="modalRecepcionWizardTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="formRecepcionWizard" class="modal-content" enctype="multipart/form-data" novalidate>
            <div class="modal-header border-bottom">
                <div class="min-w-0">
                    <h5 class="modal-title fw-bold" id="modalRecepcionWizardTitulo">Recibir Vehículo en Taller</h5>
                    <div class="small s13-muted">Completa los 3 pasos rápidos para dejar constancia física y ubicación del carro.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <!-- Stepper visual de 3 pasos -->
                <div class="s13-wizard-steps mb-4" role="tablist" aria-label="Pasos de recepción">
                    <button type="button" class="s13-wizard-step active" data-step="1">
                        <span class="s13-step-num">1</span>
                        <span class="s13-step-label">Vehículo y Falla</span>
                    </button>
                    <button type="button" class="s13-wizard-step" data-step="2">
                        <span class="s13-step-num">2</span>
                        <span class="s13-step-label">Inspección y Daños</span>
                    </button>
                    <button type="button" class="s13-wizard-step" data-step="3">
                        <span class="s13-step-num">3</span>
                        <span class="s13-step-label">Fotos y Bahía</span>
                    </button>
                </div>

                <!-- PASO 1: CLIENTE, VEHÍCULO Y MOTIVO -->
                <div class="s13-wizard-pane" data-step-pane="1">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="s13-segmented" role="group" aria-label="Modo de selección de vehículo">
                            <button type="button" class="s13-seg-btn active js-rec-modo" data-modo="0" aria-pressed="true">
                                <i class="bi bi-car-front" aria-hidden="true"></i><span>Vehículo Registrado</span>
                            </button>
                            <button type="button" class="s13-seg-btn js-rec-modo" data-modo="1" aria-pressed="false">
                                <i class="bi bi-plus-circle" aria-hidden="true"></i><span>Cliente y Carro Nuevo</span>
                            </button>
                        </div>
                        <span class="small s13-muted">(<span class="s13-req">*</span> obligatorios)</span>
                    </div>
                    <input type="hidden" id="rec_modo_rapido" name="modo_rapido" value="0">

                    <div id="recBloqueExistente" class="mb-3">
                        <label for="rec_id_vehiculo" class="form-label fw-semibold small">Vehículo a recibir <span class="s13-req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-car-front" aria-hidden="true"></i></span>
                            <select id="rec_id_vehiculo" name="id_vehiculo" class="form-select">
                                <option value="">Selecciona un vehículo...</option>
                            </select>
                            <div class="invalid-feedback">Selecciona el vehículo o cámbialo a Cliente y Carro Nuevo.</div>
                        </div>
                    </div>

                    <div id="recBloqueNuevo" class="d-none mb-3">
                        <div class="row g-2">
                            <div class="col-12 col-sm-5">
                                <label for="rec_rap_cedula_num" class="form-label fw-semibold small">Cédula / RIF <span class="s13-req">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-person-vcard" aria-hidden="true"></i></span>
                                    <select id="rec_rap_cedula_tipo" name="rap_cedula_tipo" class="form-select s13-doc-type-select" aria-label="Tipo de documento">
                                        <option value="V">V-</option>
                                        <option value="E">E-</option>
                                        <option value="J">J-</option>
                                        <option value="G">G-</option>
                                        <option value="P">P-</option>
                                    </select>
                                    <input type="text" id="rec_rap_cedula_num" name="rap_cedula_num" class="form-control" placeholder="12345678" maxlength="12" inputmode="numeric">
                                    <div class="invalid-feedback">Ingresa entre 6 y 10 dígitos.</div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-7">
                                <label for="rec_rap_cliente" class="form-label fw-semibold small">Nombre del Cliente <span class="s13-req">*</span></label>
                                <input type="text" id="rec_rap_cliente" name="rap_cliente" class="form-control" placeholder="Ej. Carlos Pérez" maxlength="80">
                                <div class="invalid-feedback">Escribe un nombre válido (3 a 80 caracteres).</div>
                            </div>

                            <div class="col-12 col-sm-4">
                                <label for="rec_rap_tel" class="form-label fw-semibold small">Teléfono <span class="s13-muted fw-normal">(opc.)</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                                    <input type="text" id="rec_rap_tel" name="rap_telefono" class="form-control" placeholder="0414-0000000" maxlength="20" inputmode="tel">
                                    <div class="invalid-feedback">Teléfono inválido (ej. 0414-1234567).</div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-4">
                                <label for="rec_rap_placa" class="form-label fw-semibold small">Placa <span class="s13-req">*</span></label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-123" aria-hidden="true"></i></span>
                                    <input type="text" id="rec_rap_placa" name="rap_placa" class="form-control text-uppercase" placeholder="AB123CD" maxlength="10">
                                    <div class="invalid-feedback">Ingresa placa válida.</div>
                                </div>
                            </div>

                            <div class="col-6 col-sm-4">
                                <label for="rec_rap_color" class="form-label fw-semibold small">Color <span class="s13-req">*</span></label>
                                <select id="rec_rap_color" name="rap_color" class="form-select">
                                    <option value="Blanco">Blanco</option>
                                    <option value="Plata">Plata</option>
                                    <option value="Gris">Gris</option>
                                    <option value="Negro">Negro</option>
                                    <option value="Azul">Azul</option>
                                    <option value="Rojo">Rojo</option>
                                    <option value="Verde">Verde</option>
                                    <option value="Vinotinto">Vinotinto</option>
                                    <option value="Dorado">Dorado</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-5">
                                <label for="rec_rap_marca" class="form-label fw-semibold small">Marca <span class="s13-req">*</span></label>
                                <div class="input-group">
                                    <select id="rec_rap_marca" class="form-select"><option value="">Selecciona...</option></select>
                                    <button type="button" id="btnRecAtajoMarca" class="btn s13-btn-secondary px-3 flex-shrink-0"
                                            title="Crear nueva marca sin salir" aria-label="Crear nueva marca">
                                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 col-sm-5">
                                <label for="rec_rap_modelo" class="form-label fw-semibold small">Modelo <span class="s13-req">*</span></label>
                                <div class="input-group">
                                    <select id="rec_rap_modelo" name="rap_id_modelo" class="form-select"><option value="">Elige marca...</option></select>
                                    <button type="button" id="btnRecAtajoModelo" class="btn s13-btn-secondary px-3 flex-shrink-0"
                                            title="Crear nuevo modelo sin salir" aria-label="Crear nuevo modelo">
                                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 col-sm-2">
                                <label for="rec_rap_anio" class="form-label fw-semibold small">Año</label>
                                <input type="number" id="rec_rap_anio" name="rap_anio" class="form-control" min="1970" max="<?= (int) date('Y') + 1 ?>" value="<?= (int) date('Y') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="rec_receptor" class="form-label fw-semibold small">Recibido por</label>
                            <select id="rec_receptor" name="recibido_por_trabajador" class="form-select">
                                <option value="">Selecciona trabajador...</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="rec_fecha" class="form-label fw-semibold small">Fecha de ingreso <span class="s13-req">*</span></label>
                            <input type="date" id="rec_fecha" name="fecha_ingreso" class="form-control" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-12">
                            <label for="rec_falla" class="form-label fw-semibold small">¿Por qué viene el vehículo? (Falla o servicio solicitado) <span class="s13-req">*</span></label>
                            <textarea id="rec_falla" name="falla_reportada" class="form-control" rows="2" maxlength="400"
                                      placeholder="Ej. Ruido fuerte al frenar en rueda delantera derecha y revisión de aceite." required></textarea>
                            <div class="invalid-feedback">Describe brevemente el motivo o falla (mínimo 3 caracteres).</div>
                        </div>
                    </div>
                </div>

                <!-- PASO 2: COMBUSTIBLE, KILOMETRAJE, CHECKLIST Y MAPA DE DAÑOS -->
                <div class="s13-wizard-pane d-none" data-step-pane="2">
                    <div class="row g-3">
                        <div class="col-12 col-sm-5">
                            <label for="rec_km" class="form-label fw-semibold small">Kilometraje al ingresar <span class="s13-req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                                <input type="number" id="rec_km" name="kilometraje_ingreso" class="form-control" min="0" value="0" required>
                                <span class="input-group-text small">km</span>
                            </div>
                        </div>

                        <div class="col-12 col-sm-7">
                            <label class="form-label fw-semibold small d-block">Nivel de combustible actual</label>
                            <input type="hidden" id="rec_combustible" name="nivel_combustible" value="1/4">
                            <div class="s13-fuel-bar" role="group" aria-label="Nivel de gasolina">
                                <?php foreach (['Reserva', '1/4', '1/2', '3/4', 'Lleno'] as $lvl): ?>
                                <button type="button" class="s13-fuel-btn<?= $lvl === '1/4' ? ' active' : '' ?>"
                                        data-fuel="<?= e($lvl) ?>" aria-pressed="<?= $lvl === '1/4' ? 'true' : 'false' ?>">
                                    <?= e($lvl) ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Mapa interactivo táctil de zonas del carro -->
                        <div class="col-12 col-lg-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="form-label fw-semibold small mb-0">Golpes, rayones o detalles externos</span>
                                <span class="badge s13-badge-neutral s13-tabular" id="recDaniosBadge">Sin daños</span>
                            </div>
                            <div class="s13-car-inspect-box">
                                <div class="s13-car-silhouette" aria-hidden="true">
                                    <svg viewBox="0 0 180 300" width="120" height="200">
                                        <rect x="34" y="18" width="112" height="264" rx="34" fill="none" stroke="currentColor" stroke-width="2.5" opacity="0.45"/>
                                        <path d="M46 84 Q90 66 134 84 L128 122 L52 122 Z" fill="currentColor" opacity="0.12"/>
                                        <rect x="52" y="128" width="76" height="82" rx="10" fill="currentColor" opacity="0.08"/>
                                        <path d="M52 218 L128 218 L132 246 Q90 258 48 246 Z" fill="currentColor" opacity="0.12"/>
                                    </svg>
                                </div>
                                <div class="s13-zone-grid">
                                    <?php
                                    $zonasUi = [
                                        ['id' => 'frontal',     'txt' => 'Defensa Frontal'],
                                        ['id' => 'capo',        'txt' => 'Capó'],
                                        ['id' => 'parabrisas',  'txt' => 'Parabrisas'],
                                        ['id' => 'techo',       'txt' => 'Techo'],
                                        ['id' => 'lateral_izq', 'txt' => 'Lado Izquierdo'],
                                        ['id' => 'lateral_der', 'txt' => 'Lado Derecho'],
                                        ['id' => 'maleta',      'txt' => 'Maleta / Atrás'],
                                        ['id' => 'llantas',     'txt' => 'Cauchos / Rines'],
                                    ];
                                    foreach ($zonasUi as $z):
                                    ?>
                                    <button type="button" class="s13-damage-zone-btn" data-zone="<?= e($z['id']) ?>" aria-pressed="false">
                                        <i class="bi bi-exclamation-diamond" aria-hidden="true"></i>
                                        <span><?= e($z['txt']) ?></span>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Checklist rápido de pertenencias y estado -->
                        <div class="col-12 col-lg-6">
                            <span class="form-label fw-semibold small d-block mb-1">Lo que trae el vehículo (toca para marcar)</span>
                            <div class="s13-checklist-grid mb-3">
                                <?php
                                $itemsChk = [
                                    ['id' => 'gato',            'txt' => 'Gato hidráulico',   'def' => true],
                                    ['id' => 'caucho_repuesto', 'txt' => 'Caucho repuesto',   'def' => true],
                                    ['id' => 'triangulo',       'txt' => 'Triángulo',         'def' => true],
                                    ['id' => 'llave_cruz',      'txt' => 'Llave de cruz',     'def' => true],
                                    ['id' => 'reproductor',     'txt' => 'Radio / Pantalla',  'def' => true],
                                    ['id' => 'documentos',      'txt' => 'Documentos / Carnet','def' => true],
                                    ['id' => 'luces',           'txt' => 'Luces buenas',      'def' => true],
                                    ['id' => 'herramientas',    'txt' => 'Herramientas',      'def' => false],
                                ];
                                foreach ($itemsChk as $chk):
                                ?>
                                <label class="s13-check-chip">
                                    <input type="checkbox" name="checklist[<?= e($chk['id']) ?>]" value="1" <?= $chk['def'] ? 'checked' : '' ?>>
                                    <span><?= e($chk['txt']) ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>

                            <label for="rec_accesorios" class="form-label fw-semibold small">Pertenencias o notas de carrocería <span class="s13-muted fw-normal">(opc.)</span></label>
                            <input type="text" id="rec_accesorios" name="accesorios_notas" class="form-control" maxlength="280"
                                   placeholder="Ej. Rayón leve en puerta derecha, deja llaves originales.">
                        </div>
                    </div>
                </div>

                <!-- PASO 3: FOTOS DE EVIDENCIA Y BAHÍA INICIAL -->
                <div class="s13-wizard-pane d-none" data-step-pane="3">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="rec_id_puesto" class="form-label fw-semibold small">Bahía o espacio asignado</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i></span>
                                <select id="rec_id_puesto" name="id_puesto" class="form-select">
                                    <option value="">Dejar en espera (sin bahía todavía)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="rec_mecanico" class="form-label fw-semibold small">Mecánico asignado <span class="s13-muted fw-normal">(opc.)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-wrench-adjustable" aria-hidden="true"></i></span>
                                <select id="rec_mecanico" name="id_trabajador_jefe" class="form-select">
                                    <option value="">Sin asignar todavía</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded border" style="background: var(--s13-bg-subtle);">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <div>
                                        <div class="fw-semibold small"><i class="bi bi-camera me-1" aria-hidden="true"></i>Fotos de respaldo al ingresar <span class="s13-muted fw-normal">(opc.)</span></div>
                                        <div class="small s13-muted">Se guardan optimizadas en Galería / ImgProxy asociadas a esta recepción.</div>
                                    </div>
                                    <label for="rec_fotos" class="btn btn-sm s13-btn-secondary mb-0" style="cursor: pointer;">
                                        <i class="bi bi-images" aria-hidden="true"></i><span>Seleccionar fotos</span>
                                    </label>
                                    <input type="file" id="rec_fotos" class="d-none" accept="image/jpeg,image/png,image/webp" multiple>
                                </div>

                                <div id="recFotosPreviewGrid" class="row g-2 mt-1">
                                    <div class="col-12 text-center py-2 small s13-muted" id="recFotosEmptyMsg">
                                        Aún no has agregado fotografías de recepción.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="rec_observaciones" class="form-label fw-semibold small">Observaciones adicionales del cliente <span class="s13-muted fw-normal">(opc.)</span></label>
                            <input type="text" id="rec_observaciones" name="observaciones_cliente" class="form-control" maxlength="280"
                                   placeholder="Ej. Llamar por teléfono antes de cambiar repuestos.">
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top d-flex justify-content-between">
                <button type="button" id="btnRecPasoAnterior" class="btn s13-btn-secondary d-none">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i><span>Anterior</span>
                </button>
                <div class="d-flex gap-2 ms-auto">
                    <button type="button" class="btn s13-btn-ghost" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" id="btnRecPasoSiguiente" class="btn s13-btn-primary">
                        <span>Siguiente</span><i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                    <button type="submit" id="btnConfirmarRecepcion" class="btn s13-btn-primary d-none">
                        <i class="bi bi-check2-circle" aria-hidden="true"></i><span class="s13-btn-label">Confirmar Recepción</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
