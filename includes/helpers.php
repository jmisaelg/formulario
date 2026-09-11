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
    $v = trim($value);
    // Intentar varios formatos comunes: d/m/Y (DD/MM/YYYY) y Y-m-d (ISO)
    $d = DateTime::createFromFormat('d/m/Y', $v);
    if ($d) return $d->format('Y-m-d');
    $d = DateTime::createFromFormat('Y-m-d', $v);
    return $d ? $d->format('Y-m-d') : null;
}

function sanitizeFileName(string $value): string
{
    return preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $value);
}

function isValidImageUpload(array $file, ?string &$error = null): bool
{
    $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    $maxBytes = 10 * 1024 * 1024;

    if (!isset($file['error'])) {
        $error = 'Archivo inválido.';
        return false;
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return true;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error al subir el archivo.';
        return false;
    }
    if ($file['size'] > $maxBytes) {
        $error = 'El archivo no debe exceder 5 MB.';
        return false;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowedTypes[$mime])) {
        $error = 'Formato no válido. Use JPG o PNG.';
        return false;
    }
    return true;
}

function getImageExtension(array $file): string
{
    $mime = mime_content_type($file['tmp_name']);
    return $mime === 'image/png' ? 'png' : 'jpg';
}
