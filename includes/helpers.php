<?php
/**
 * Funciones de validación y sanitización compartidas.
 */

/**
 * Limpia y devuelve string seguro. Devuelve null si está vacío.
 */
function clean(?string $value, int $maxLen = 255): ?string
{
    if ($value === null || trim($value) === '') return null;
    $value = trim($value);
    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    return mb_substr($value, 0, $maxLen);
}

/**
 * Valida formato DUI salvadoreño (########-#).
 */
function validarDUI(string $dui): bool
{
    return (bool) preg_match('/^\d{8}-\d$/', $dui);
}

/**
 * Valida teléfono: 4 u 8 dígitos, puede tener guiones/espacios.
 * Ajusta según tu realidad.
 */
function validarTelefono(?string $tel): bool
{
    if ($tel === null) return true;
    return (bool) preg_match('/^[\d\s\-]{7,12}$/', $tel);
}

/**
 * Valida correo electrónico.
 */
function validarCorreo(?string $correo): bool
{
    if ($correo === null) return true;
    return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Devuelve valor money limpio o null.
 */
function cleanMoney(?string $value): ?float
{
    if ($value === null || trim($value) === '') return null;
    $value = str_replace([',', ' '], '', $value);
    return is_numeric($value) ? (float) $value : null;
}

/**
 * Convierte "1"/"0"/"" a tinyint o null.
 */
function cleanTinyint(?string $value): ?int
{
    if ($value === null || $value === '') return null;
    return (int) $value;
}

/**
 * Convierte fecha "Y-m-d" a formato SQL Server o null.
 */
function cleanDate(?string $value): ?string
{
    if ($value === null || trim($value) === '') return null;
    $d = DateTime::createFromFormat('Y-m-d', trim($value));
    return $d ? $d->format('Y-m-d') : null;
}
