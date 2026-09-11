<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Actualización de Datos</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Flatpickr date picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="assets/css/formulario.css">
</head>

<body>

    <!-- ── Spinner overlay ── -->
    <div id="spinner-overlay">
        <div class="spinner-box">
            <div class="spinner-border text-primary" style="width:2.5rem;height:2.5rem;" role="status"></div>
            <p>Guardando información...</p>
        </div>
    </div>

    <!-- ── Toast container ── -->
    <div id="toast-container"></div>

    <!-- ══════════════════════════════════════════
     FORMULARIO PRINCIPAL
══════════════════════════════════════════ -->
    <div class="container py-4" style="max-width:960px;">
        <form id="formulario-principal" novalidate autocomplete="off" enctype="multipart/form-data">

            <!-- HEADER -->
            <div class="form-header">
                <img src="logo_fosaffi02.png" alt="logo" width="300" height="50" />
                <h1>
                    <i class="fa-solid fa-file-lines me-2"></i>Formulario de Actualización de Datos
                </h1>
                <p>Complete todos los datos requeridos en cada pestaña.</p>
            </div>

            <div class="form-card">

                <!-- ── TABS NAV ── -->
                <ul class="nav nav-tabs" id="formTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="link-tab1" data-bs-toggle="tab"
                            data-bs-target="#tab-personal" href="#tab-personal" role="tab">
                            <i class="fa-solid fa-user"></i>
                            <span>Datos Personales</span>
                            <span class="badge-tab">1</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="link-tab2" data-bs-toggle="tab"
                            data-bs-target="#tab-laboral" href="#tab-laboral" role="tab">
                            <i class="fa-solid fa-briefcase"></i>
                            <span>Situación Laboral</span>
                            <span class="badge-tab">2</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="link-tab3" data-bs-toggle="tab"
                            data-bs-target="#tab-referencias" href="#tab-referencias" role="tab">
                            <i class="fa-solid fa-users"></i>
                            <span>Referencias</span>
                            <span class="badge-tab">3</span>
                        </a>
                    </li>
                </ul>

                <!-- ═══════════════════════════════════════
             TAB 1: DATOS PERSONALES
        ═══════════════════════════════════════ -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tab-personal" role="tabpanel">

                        <!-- DUI -->
                        <p class="section-title"><i class="fa-solid fa-id-card"></i>Identificación</p>

                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label class="form-label" for="dui">DUI <span class="text-danger">*</span></label>
                                <div class="input-group dui-group">
                                    <input type="text" class="form-control" id="dui" name="dui"
                                        placeholder="00000000-0" maxlength="10" required
                                        pattern="\d{8}-\d">
                                    <button hidden type="button" class="btn-buscar-dui" id="btn-buscar-dui">
                                        <i class="fa-solid fa-magnifying-glass me-1"></i>Buscar
                                    </button>
                                </div>
                                <div class="invalid-feedback">Ingrese el DUI en formato 00000000-0.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="fecha_vencimiento">Vencimiento DUI</label>
                                <input type="text" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento"
                                    placeholder="DD/MM/YYYY" pattern="\d{2}/\d{2}/\d{4}" maxlength="10">
                                <div class="invalid-feedback">Ingrese la fecha en formato DD/MM/YYYY (ejemplo: 25/12/2030)</div>
                                <div class="form-text small">Formato: <strong>DD/MM/YYYY</strong></div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="sol_numero_sig">Ref. Crédito</label>
                                <input type="text" class="form-control" id="sol_numero_sig" name="sol_numero_sig"
                                    readonly placeholder="—" tabindex="-1">
                            </div>
                        </div>

                        <!-- Alerta resultado búsqueda DUI -->
                        <div id="dui-resultado" class="mb-3"></div>

                        <!-- NOMBRE -->
                        <p class="section-title mt-4"><i class="fa-solid fa-person"></i>Información Personal</p>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="nombre">Nombre(s) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                    maxlength="50" required placeholder="Ej. María Fernanda">
                                <div class="invalid-feedback">El nombre es obligatorio.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="apellido">Apellido(s) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="apellido" name="apellido"
                                    maxlength="50" required placeholder="Ej. García Molina">
                                <div class="invalid-feedback">El apellido es obligatorio.</div>
                            </div>
                        </div>

                        <!-- DIRECCIÓN -->
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="form-label" for="direccion">Dirección de Residencia <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="direccion" name="direccion"
                                    rows="2" maxlength="250" required
                                    placeholder="Colonia, calle, pasaje, número de casa..."></textarea>
                                <div class="invalid-feedback">La dirección es obligatoria.</div>
                            </div>
                        </div>

                        <!-- CASCADA DEPARTAMENTO / MUNICIPIO RESIDENCIA -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="depto_residencia">Departamento <span class="text-danger">*</span></label>
                                <select class="form-select" id="depto_residencia" name="depto_residencia">
                                    <option value="">Cargando...</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="coddistrito">Municipio / Distrito <span class="text-danger">*</span></label>
                                <select class="form-select" id="coddistrito" name="coddistrito" required>
                                    <option value="">-- Seleccione depto. primero --</option>
                                </select>
                                <div class="invalid-feedback">Seleccione un municipio.</div>
                            </div>
                        </div>

                        <!-- CONTACTO -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="celular">Celular <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="celular" name="celular"
                                    maxlength="12" required placeholder="0000-0000">
                                <div class="invalid-feedback">Celular obligatorio.</div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label" for="correo">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo"
                                    maxlength="50" placeholder="ejemplo@correo.com">
                                <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                            </div>
                        </div>

                        <!-- ESTADO FAMILIAR -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="estado_familiar">Estado Familiar <span class="text-danger">*</span></label>
                                <select class="form-select" id="estado_familiar" name="estado_familiar" required>
                                    <option value="">-- Seleccione --</option>
                                    <option value="1">Soltero/a</option>
                                    <option value="2">Acompañado/a</option>
                                    <option value="3">Casado/a</option>
                                    <option value="4">Divorciado/a</option>
                                </select>
                                <div class="invalid-feedback">Seleccione el estado familiar.</div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label" for="ocupacion">Ocupación / Profesión</label>
                                <select class="form-select" id="ocupacion" name="ocupacion">
                                    <option value="">Cargando...</option>
                                </select>
                            </div>
                        </div>

                        <!-- CÓNYUGE (condicional: casado) -->
                        <div id="seccion-conyuge" class="campo-condicional" style="display:none;">
                            <p class="section-title mt-3"><i class="fa-solid fa-heart"></i>Datos del Cónyuge</p>
                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label" for="conyugue">Nombre Completo del Cónyuge <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="conyugue" name="conyugue"
                                        maxlength="100" data-req-casado placeholder="Nombre completo">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label" for="telconyugue">Teléfono del Cónyuge</label>
                                    <input type="tel" class="form-control" id="telconyugue" name="telconyugue"
                                        maxlength="12" placeholder="0000-0000">
                                </div>
                            </div>
                        </div>

                        <p class="section-title mt-4"><i class="fa-solid fa-id-card-clip"></i>Imágenes del DUI</p>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label" for="dui_frontal">Frente del DUI</label>
                                <input type="file" class="form-control" id="dui_frontal" name="dui_frontal"
                                    accept="image/png, image/jpeg">
                                <div class="form-text">Formato JPG/PNG. Máximo 5 MB.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="dui_reverso">Reverso del DUI</label>
                                <input type="file" class="form-control" id="dui_reverso" name="dui_reverso"
                                    accept="image/png, image/jpeg">
                                <div class="form-text">Formato JPG/PNG. Máximo 5 MB.</div>
                            </div>
                        </div>
                    </div><!-- /tab-personal -->

                    <!-- ═══════════════════════════════════════
             TAB 2: SITUACIÓN LABORAL / ECONÓMICA
        ═══════════════════════════════════════ -->
                    <div class="tab-pane fade" id="tab-laboral" role="tabpanel">

                        <p class="section-title"><i class="fa-solid fa-building"></i>Situación de Ingresos</p>

                        <!-- ¿Es empleado formal? -->
                        <div class="mb-4">
                            <label class="form-label d-block">¿Es empleado formal? <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="empleado" id="emp-si" value="1">
                                    <label class="form-check-label fw-medium" for="emp-si">
                                        <i class="fa-solid fa-circle-check text-success me-1"></i>Sí
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="empleado" id="emp-no" value="0">
                                    <label class="form-check-label fw-medium" for="emp-no">
                                        <i class="fa-solid fa-circle-xmark text-danger me-1"></i>No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- ── SI ES EMPLEADO ── -->
                        <div id="seccion-empleado-si" class="campo-condicional" style="display:none;">
                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label" for="centro_trabajo_emp">Centro de Trabajo / Empresa</label>
                                    <input type="text" class="form-control" id="centro_trabajo_emp" name="centro_trabajo"
                                        maxlength="200" required placeholder="Nombre de la empresa">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label" for="cargo">Cargo</label>
                                    <input type="text" class="form-control" id="cargo" name="cargo"
                                        maxlength="60" placeholder="Ej. ASESOR">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-5">
                                    <label class="form-label" for="tel_trabajo">Teléfono de Trabajo</label>
                                    <input type="tel" class="form-control" id="tel_trabajo" name="tel_trabajo"
                                        maxlength="12" placeholder="0000-0000">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="salario">Salario Mensual ($)</label>
                                    <input type="number" class="form-control" id="salario" name="salario"
                                        min="0" step="0.01" placeholder="0.00">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-12">
                                    <label class="form-label" for="act_economica">Actividad Económica</label>
                                    <select class="form-select" id="act_economica" name="act_economica">
                                        <option value="">Cargando...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-12">
                                    <label class="form-label" for="dirtrabajo">Dirección del Trabajo</label>
                                    <textarea class="form-control" id="dirtrabajo" name="dirtrabajo"
                                        rows="2" maxlength="250" placeholder="Colonia, calle, pasaje, número de casa..."></textarea>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="depto_trabajo">Departamento (trabajo)</label>
                                    <select class="form-select" id="depto_trabajo" name="depto_trabajo">
                                        <option value="">Cargando...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="coddistrito2">Municipio / Distrito</label>
                                    <select class="form-select" id="coddistrito2" name="coddistrito2">
                                        <option value="">-- Seleccione depto. primero --</option>
                                    </select>
                                </div>
                            </div>

                        </div><!-- /seccion-empleado-si -->

                        <!-- ── SI NO ES EMPLEADO (negocio propio) ── -->
                        <div id="seccion-empleado-no" class="campo-condicional" style="display:none;">
                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label" for="nombre_negocio">Profesión, ocupación u oficio</label>
                                    <input type="text" class="form-control" id="nombre_negocio" name="nombre_negocio"
                                        maxlength="200" required placeholder="Nombre del negocio o actividad">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="ingreso_negocio">Ingreso Promedio Mensual ($)</label>
                                    <input type="number" class="form-control" id="ingreso_negocio" name="salario"
                                        min="0" step="0.01" placeholder="0.00">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-12">
                                    <label class="form-label" for="dir_negocio">Dirección donde realiza la actividad</label>
                                    <textarea class="form-control" id="dir_negocio" name="dirtrabajo"
                                        rows="2" maxlength="250" placeholder="Colonia, calle, pasaje, número de casa..."></textarea>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="depto_negocio">Departamento </label>
                                    <select class="form-select" id="depto_negocio" name="depto_trabajo">
                                        <option value="">Cargando...</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="coddistrito_neg">Municipio / distrito</label>
                                    <select class="form-select" id="coddistrito_neg" name="coddistrito2">
                                        <option value="">-- Seleccione depto. primero --</option>
                                    </select>
                                </div>
                            </div>

                        </div><!-- /seccion-empleado-no -->

                        <!-- OTROS INGRESOS -->
                        <p class="section-title mt-4"><i class="fa-solid fa-coins"></i>Otros Ingresos</p>
                        <div class="mb-3">
                            <label class="form-label d-block">¿Tiene otros ingresos adicionales?</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="otro_ingreso" id="oi-si" value="1">
                                    <label class="form-check-label fw-medium" for="oi-si">Sí</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="otro_ingreso" id="oi-no" value="0" checked>
                                    <label class="form-check-label fw-medium" for="oi-no">No</label>
                                </div>
                            </div>
                        </div>

                        <div id="seccion-otro-ingreso" class="campo-condicional" style="display:none;">
                            <div class="row g-3 mb-3">
                                <div class="col-md-5">
                                    <label class="form-label" for="valor_ingreso">Valor Estimado Mensual ($)</label>
                                    <input type="number" class="form-control" id="valor_ingreso" name="valor_ingreso"
                                        min="0" step="0.01" placeholder="0.00">
                                </div>

                                <div class="col-md-7">
                                    <label class="form-label" for="fuente_ingreso">Fuente del Ingreso<span class="text-danger">*</span></label>
                                    <select class="form-select" id="fuente_ingreso" name="fuente_ingreso" required>
                                        <option value="">-- Seleccione --</option>
                                        <option value="1">Pensión</option>
                                        <option value="2">Remesas</option>
                                        <option value="3">Otros</option>
                                    </select>
                                    <div class="invalid-feedback">Seleccione la fuente de ingresos.</div>
                                </div>

                            </div>

                        </div><!-- /seccion-otro-ingreso -->
                    </div><!-- /tab-laboral -->

                    <!-- ═══════════════════════════════════════
             TAB 3: REFERENCIAS Y CARGOS PÚBLICOS
        ═══════════════════════════════════════ -->
                    <div class="tab-pane fade" id="tab-referencias" role="tabpanel">

                        <!-- REFERENCIAS -->
                        <p class="section-title"><i class="fa-solid fa-address-book"></i>Referencias</p>

                        <div class="row g-3 mb-4">
                            <div class="col-md-7">
                                <label class="form-label" for="ref_familiar">Referencia Familiar (nombre completo)</label>
                                <input type="text" class="form-control" id="ref_familiar" name="ref_familiar"
                                    maxlength="100" placeholder="Nombre completo">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="tel_reffamiliar">Teléfono Referencia Familiar</label>
                                <input type="tel" class="form-control" id="tel_reffamiliar" name="tel_reffamiliar"
                                    maxlength="12" placeholder="0000-0000">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-7">
                                <label class="form-label" for="ref_personal">Referencia Personal (nombre completo)</label>
                                <input type="text" class="form-control" id="ref_personal" name="ref_personal"
                                    maxlength="100" placeholder="Nombre completo">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="tel_refpersonal">Teléfono Referencia Personal</label>
                                <input type="tel" class="form-control" id="tel_refpersonal" name="tel_refpersonal"
                                    maxlength="12" placeholder="0000-0000">
                            </div>
                        </div>

                        <!-- CARGOS PÚBLICOS -->
                        <p class="section-title mt-4"><i class="fa-solid fa-landmark"></i>Vinculación con Cargos Públicos</p>

                        <!-- ¿Ha ocupado cargo público? -->
                        <div class="mb-3">
                            <label class="form-label d-block">¿Ha ocupado o ejerce actualmente un cargo público?</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="cargo_publico" id="cp-si" value="1">
                                    <label class="form-check-label fw-medium" for="cp-si">Sí</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="cargo_publico" id="cp-no" value="0" checked>
                                    <label class="form-check-label fw-medium" for="cp-no">No</label>
                                </div>
                            </div>
                        </div>

                        <div id="seccion-cargo-pub" class="campo-condicional" style="display:none;">
                            <div class="row g-3 mb-4">
                                <div class="col-md-7">
                                    <label class="form-label" for="nom_cargo">Nombre del Cargo</label>
                                    <input type="text" class="form-control" id="nom_cargo" name="nom_cargo"
                                        maxlength="100" placeholder="Ej. Alcalde, Diputado, Director...">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label" for="periodo">Período</label>
                                    <input type="text" class="form-control" id="periodo" name="periodo"
                                        maxlength="50" placeholder="Ej. 2021-2024">
                                </div>
                            </div>
                        </div>

                        <!-- ¿Familiar en cargo público? -->
                        <div class="mb-3">
                            <label class="form-label d-block">¿Tiene un familiar en cargo público?</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="familar_en_cargopublico" id="fc-si" value="1">
                                    <label class="form-check-label fw-medium" for="fc-si">Sí</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="familar_en_cargopublico" id="fc-no" value="0" checked>
                                    <label class="form-check-label fw-medium" for="fc-no">No</label>
                                </div>
                            </div>
                        </div>

                        <div id="seccion-familiar-cargo" class="campo-condicional" style="display:none;">
                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label" for="nom_cargo2">Nombre del Cargo del Familiar</label>
                                    <input type="text" class="form-control" id="nom_cargo2" name="nom_cargo2"
                                        maxlength="100" placeholder="Ej. Concejal, Secretario...">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label" for="periodo2">Período</label>
                                    <input type="text" class="form-control" id="periodo2" name="periodo2"
                                        maxlength="50" placeholder="Ej. 2022-2025">
                                </div>
                            </div>
                        </div>



                    </div><!-- /tab-referencias -->
                </div><!-- /tab-content -->

                <!-- ══════════════════════════════════════════
             FOOTER NAVEGACIÓN
        ══════════════════════════════════════════ -->
                <div class="form-footer">
                    <!-- Anterior -->
                    <div>
                        <button type="button" class="btn btn-outline-secondary btn-nav-tab d-none" id="btn-anterior-2">
                            <i class="fa-solid fa-arrow-left"></i> Anterior
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-nav-tab d-none" id="btn-anterior-3">
                            <i class="fa-solid fa-arrow-left"></i> Anterior
                        </button>
                    </div>
                    <!-- Siguiente / Guardar -->
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary btn-nav-tab" id="btn-siguiente-1">
                            Siguiente <i class="fa-solid fa-arrow-right"></i>
                        </button>
                        <button type="button" class="btn btn-primary btn-nav-tab d-none" id="btn-siguiente-2">
                            Siguiente <i class="fa-solid fa-arrow-right"></i>
                        </button>
                        <button type="button" class="btn-submit-main d-none" id="btn-enviar">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Solicitud
                        </button>
                    </div>
                </div>

            </div><!-- /form-card -->
        </form>
    </div><!-- /container -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
    <!-- Script del formulario -->
    <script src="assets/js/formulario.js"></script>
    <script>
        /**
         * Gestión de botones de navegación según la pestaña activa.
         * Esto va inline para poder acceder fácilmente al DOM después de Bootstrap.
         */
        document.addEventListener('DOMContentLoaded', () => {
            const tabBtns = {
                'tab-personal': {
                    ant: null,
                    sig: 'btn-siguiente-1',
                    guardar: false
                },
                'tab-laboral': {
                    ant: 'btn-anterior-2',
                    sig: 'btn-siguiente-2',
                    guardar: false
                },
                'tab-referencias': {
                    ant: 'btn-anterior-3',
                    sig: null,
                    guardar: true
                },
            };

            function actualizarBotones(tabId) {
                const cfg = tabBtns[tabId];
                if (!cfg) return;
                // Ocultar todos
                ['btn-anterior-2', 'btn-anterior-3', 'btn-siguiente-1', 'btn-siguiente-2', 'btn-enviar']
                .forEach(id => document.getElementById(id).classList.add('d-none'));
                // Mostrar los que aplican
                if (cfg.ant) document.getElementById(cfg.ant).classList.remove('d-none');
                if (cfg.sig) document.getElementById(cfg.sig).classList.remove('d-none');
                if (cfg.guardar) document.getElementById('btn-enviar').classList.remove('d-none');
            }

            // Escuchar cambio de tab
            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
                tab.addEventListener('shown.bs.tab', e => {
                    const paneId = e.target.getAttribute('data-bs-target').replace('#', '');
                    actualizarBotones(paneId);
                });
            });

            // Cargar actividades en el select de negocio también
            async function cargarActividadesNeg() {
                const sel = document.getElementById('act_economica_neg');
                if (!sel) return;
                const res = await fetch('ajax/actividades.php');
                const data = await res.json();
                sel.innerHTML = '<option value="">-- Seleccione --</option>';
                data.forEach(row => {
                    const opt = document.createElement('option');
                    opt.value = row['gral_codigo_actividad'];
                    opt.textContent = row['gral_descripcion_actividad'];
                    sel.appendChild(opt);
                });
            }
            cargarActividadesNeg();

            // Estado inicial: mostrar sólo btn-siguiente-1
            actualizarBotones('tab-personal');
        });
    </script>
</body>

</html>