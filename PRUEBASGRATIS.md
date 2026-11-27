# Pruebas reales del despliegue gratuito

Realízalas después de que Render indique Live. Sustituye TU-URL por la dirección HTTPS asignada; no copies los marcadores literalmente.

| Prueba | Resultado esperado |
|---|---|
| Abrir TU-URL | Catálogo con diseño y fotos |
| Registro público | Crea cuenta, rechaza correo duplicado |
| Iniciar y cerrar sesión | Acceso correcto y sesión cerrada |
| Acceso del cliente a /admin/index.php | Bloqueado |
| Administrador en /admin/ingreso.php | Panel separado |
| Alta, edición y eliminación | Catálogo actualizado |
| Subir PNG/JPG/WebP válido | Imagen recodificada y visible |
| Subir un archivo de texto como imagen | Rechazado |
| Favoritos | Se guardan solo en la cuenta correspondiente |
| Varias visitas a /salud.php | estado listo con appa y appb |
| Reiniciar o redesplegar el servicio | Usuarios, productos, favoritos y fotos nuevas conservados en TiDB; inicia sesión otra vez |
| /nube/iniciar.php, /config/conexion.php, /database/postres.sql | HTTP 403 |
| HTTP del dominio | Redirige a HTTPS |
| HTTPS del dominio | Certificado válido y cookies de sesión Secure/HttpOnly |

En CMD, después de sustituir TU-URL:

```cmd
powershell -NoProfile -Command "1..6 | ForEach-Object { Invoke-RestMethod 'TU-URL/salud.php' }"
```

Las visitas y los controles de salud pueden intercalarse: comprueba que aparecen ambas instancias, no que el orden sea siempre idéntico.

El plan Free no ofrece shell remoto. La parada de appa que ya probaste en el Compose local es evidencia local. En la copia gratuita ambos servidores están dentro de un contenedor supervisado. No afirmes haber detenido un contenedor independiente en Render si no lo hiciste.

Para cada prueba anota fecha, acción, resultado esperado, observado y evidencia. Captura estados de Render, base en TiDB sin claves, catálogo, registro, panel, balanceo, dominio/DNS, certificado y repositorio U4. No uses imágenes de prueba como si fueran capturas de tu publicación.

PDF final: U4-SH-DWI-TacubaMontejoKarimeMonserrath.pdf. Portada con tus datos, introducción y conclusión de al menos media cuartilla, desarrollo y pruebas con capturas, URL pública, enlace GitHub y referencias APA. Arial 12, interlineado 1.5, márgenes 2.5 cm y texto justificado.
