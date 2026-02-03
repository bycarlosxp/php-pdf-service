# PHP PDF Microservice

Microservicio para generación de reportes PDF del Taller Zambrano.

## Instalación

```bash
# Instalar dependencias
composer install

# Crear directorio para PDFs generados
mkdir generated
```

## Ejecución

```bash
# Servidor de desarrollo
php -S localhost:8080

# O con un servidor web (Apache/Nginx)
```

## Endpoints

- `GET /health` - Health check del servicio
- `POST /generate` - Generar reporte PDF mensual
- `GET /download/{filename}` - Descargar PDF generado
- `GET /list` - Listar reportes generados

## Ejemplo de uso

```bash
# Generar reporte
curl -X POST http://localhost:8080/generate \
  -H "Content-Type: application/json" \
  -d '{"mes": 1, "anio": 2026}'

# Descargar reporte
curl http://localhost:8080/download/reporte_2026_01.pdf --output reporte.pdf
```
