# Pruebas y capturas de liberación

Realiza estas pruebas en tu Docker y repítelas en la URL pública. No uses capturas simuladas ni muestres claves.

| Prueba | Resultado esperado |
|---|---|
| docker compose ps | Cuatro servicios activos; aplicaciones y base saludables |
| Abrir /salud.php varias veces | estado listo e instancias appa y appb alternadas |
| Registro y acceso público | Cuenta creada, duplicados rechazados, favoritos guardados |
| Acceso de cliente a /admin/index.php | Acceso bloqueado |
| Acceso administrador | Panel separado sin enlace en navegación pública |
| Alta, edición y eliminación | Catálogo actualizado y fotos visibles en ambas instancias |
| Sesión al cambiar instancia | Usuario sigue conectado, comparte favoritos |
| docker compose restart | Productos y fotos conservados |
| docker compose stop appa | Tras el control de salud, appb sigue atendiendo |
| docker compose start appa | appa vuelve a participar |
| URL pública HTTP | Redirección a HTTPS |
| URL pública HTTPS | Certificado válido, acceso y formularios funcionales |
| /config/conexion.php y /infra/admin.php | Acceso HTTP denegado |
| docker compose ps | Ningún puerto MySQL publicado |

En PowerShell, para observar el balanceo:

```powershell
1..6 | ForEach-Object { Invoke-RestMethod http://localhost:8086/salud.php }
```

Espera al menos 10 segundos tras detener appa y repite. Restáurala al terminar. La parada completa de MySQL afecta ambas aplicaciones; no es una base redundante.

Captura: contenedores activos, catálogo, registro/acceso, panel y cambio de producto, respuestas de ambas instancias, prueba con una instancia detenida, dominio HTTPS con certificado y repositorio U4. Anota fecha, acción, resultado esperado y observado. Incluye la URL real del despliegue en tu PDF.
