# Instalación Manual de PHP PDF Service

## Problema: Composer no está instalado

Ya que Composer no está disponible, aquí hay dos soluciones:

## Opción 1: Instalar Composer (Recomendado)

### Windows:
1. Descarga el instalador: https://getcomposer.org/Composer-Setup.exe
2. Ejecuta el instalador
3. Reinicia la terminal
4. Ejecuta: `composer install` en `php-pdf-service/`

## Opción 2: Instalación Manual de Dompdf (Sin Composer)

Si no quieres instalar Composer, sigue estos pasos:

### 1. Descargar Dompdf manualmente

```bash
cd c:/Users/carlo/OneDrive/Desktop/superLunatico/php-pdf-service

# Crear directorio vendor
mkdir -p vendor/dompdf

# Descargar usando PowerShell
powershell -Command "Invoke-WebRequest -Uri 'https://github.com/dompdf/dompdf/archive/refs/tags/v2.0.4.zip' -OutFile 'dompdf.zip'"
powershell -Command "Expand-Archive -Path 'dompdf.zip' -DestinationPath 'vendor/dompdf' -Force"
```

### 2. Actualizar autoloader

Crea el archivo `vendor/autoload.php` manualmente (ya lo crearé para ti).

---

## Mientras tanto: Prueba el módulo de reportes

El módulo de reportes ahora debería funcionar correctamente para **ver** los reportes existentes. 

La funcionalidad de **generar PDFs** solo estará disponible cuando:
1. Instales Composer + dependencias, O
2. Completes la instalación manual de Dompdf

### Verificar que el error de promesas está resuelto:

1. Ve a la sección "Reportes" en tu aplicación
2. Debería cargar sin errores
3. Podrás ver las estadísticas (aunque no hay datos aún)
