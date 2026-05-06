# Interfaz Gráfica PHP — PsiquiatriaAPI

## Archivos incluidos
- `index.php` — Interfaz completa (un solo archivo)

## Instalación rápida

### Opción A: XAMPP / WAMP / Laragon
1. Copia `index.php` en `htdocs/psiquiatria/`
2. Abre `http://localhost/psiquiatria/`

### Opción B: PHP built-in server
```bash
php -S localhost:8080
```
Abre `http://localhost:8080`

## Configurar la URL de la API

### Opción 1 (recomendada): Desde el navegador
Usa el banner amarillo en la parte superior de la interfaz para pegar tu URL de Railway y haz clic en **Conectar**.

### Opción 2: Editar el archivo
En `index.php`, línea 3:
```php
$API_BASE = 'https://TU-APP.up.railway.app';
```

## Módulos disponibles

| Módulo        | GET | POST | DELETE |
|---------------|-----|------|--------|
| Citas         | ✓   | ✓    | ✓ (anular) |
| Consultas     | ✓   | ✓    | —      |
| Tratamientos  | ✓   | ✓    | —      |
| Recetas       | ✓   | ✓    | —      |
| Derivaciones  | ✓   | ✓    | —      |
| Reporte JOIN2 | ✓   | —    | —      |
| Reporte JOIN3 | ✓   | —    | —      |

## Nota CORS
La API ya tiene `AllowAll` configurado en `Program.cs`, así que no necesitas configuración adicional.
