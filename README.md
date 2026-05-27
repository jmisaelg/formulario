# Formulario de Solicitud — PHP 8 + SQL Server 2022

## Estructura de archivos

```
formulario/
├── index.php                   ← Formulario principal (3 tabs Bootstrap 5)
├── includes/
│   ├── db.php                  ← Configuración y conexión PDO a SQL Server
│   └── helpers.php             ← Funciones de validación y sanitización
├── ajax/
│   ├── buscar_dui.php          ← Busca DUI en crd_cartera vía AJAX
│   ├── departamentos.php       ← Lista de departamentos
│   ├── municipios.php          ← Municipios por departamento (cascada)
│   ├── profesiones.php         ← Ocupaciones/profesiones
│   ├── actividades.php         ← Actividades económicas
│   └── guardar.php             ← Valida e inserta en [dbo].[formulario]
└── assets/
    ├── css/
    │   └── formulario.css      ← Estilos personalizados
    └── js/
        └── formulario.js       ← AJAX, cascadas, campos condicionales
```

## Requisitos del servidor

- PHP 8.0+
- Extensión `pdo_sqlsrv` o `sqlsrv` instalada
  - En Windows: Microsoft ODBC Driver 17/18 + PHP drivers de Microsoft
  - En Linux: `apt install php-sqlsrv` o similar
- SQL Server 2022 accesible en red

## Configuración rápida

### 1. Ajustar credenciales de base de datos

Editar `includes/db.php`:

```php
define('DB_SERVER',   'SERVIDOR\INSTANCIA');  // o IP
define('DB_NAME',     'tu_base_datos');
define('DB_USER',     'tu_usuario');
define('DB_PASSWORD', 'tu_contraseña');
```

### 2. Tablas requeridas en la base de datos

El formulario consulta las siguientes tablas que deben existir:

| Tabla | Uso |
|-------|-----|
| `[dbo].[formulario]` | Destino de los datos capturados |
| `[dbo].[gral_vi_municipios_MH]` | Catálogo departamentos/municipios |
| `[dbo].[gral_profesiones_oficios]` | Catálogo de profesiones |
| `[dbo].[gral_actividades_economicas]` | Catálogo de actividades económicas |
| `[dbo].[crd_cartera]` | Búsqueda de solicitudes por DUI |
| `[dbo].[sol_expediente]` | JOIN para búsqueda de DUI |

### 3. Despliegue

Copiar la carpeta `formulario/` al root de tu servidor web (IIS, Apache, nginx) y acceder a:

```
http://tu-servidor/formulario/index.php
```

## Funcionalidades implementadas

### Tab 1 — Datos Personales
- Campo DUI con validación de formato `########-#`
- Búsqueda AJAX al salir del campo o al presionar "Buscar"
- Muestra `sol_numero_sig` si existe registro previo
- Cascada Departamento → Municipio (AJAX)
- Estado familiar con sección de cónyuge condicional (solo si Casado)
- Select de ocupaciones cargado desde base de datos

### Tab 2 — Situación Laboral/Económica
- Radio Sí/No para empleado formal
- Si Sí: campos para empresa, cargo, dirección, distrito de trabajo, salario, actividad económica
- Si No: campos para negocio propio con los mismos campos relevantes
- Sección de otros ingresos condicional

### Tab 3 — Referencias y Cargos Públicos
- Referencia familiar y personal (nombre + teléfono)
- Cargo público propio (condicional)
- Familiar en cargo público (condicional)

### Validación
- **Cliente**: campos required resaltados por tab antes de avanzar
- **Servidor**: validación completa en `ajax/guardar.php`
- **Prepared statements**: todas las consultas usan PDO con parámetros nombrados

## Seguridad
- Todas las entradas sanitizadas con `htmlspecialchars` y `trim`
- Prepared statements en todas las consultas SQL
- Validación de formato en DUI, teléfonos y correo
- `http_response_code` apropiado en errores

## Notas adicionales

- El campo `sol_numero_sig` es de solo lectura y se llena automáticamente si existe registro.
- En Tab 2, el campo `name="centro_trabajo"` se reutiliza tanto para empresa como negocio propio (solo uno está visible). Si ambos pudieran enviarse, usa JS para limpiar el campo oculto antes de enviar.
- El campo `act_economica` también se maneja por separado para empleado vs. negocio propio mediante `act_economica_neg`; el backend recibe el correcto según el estado visible.
