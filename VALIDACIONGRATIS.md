# Validación de la alternativa gratuita

## Comprobado aquí

- Sintaxis de todos los archivos PHP con PHP 8.2 y del script de arranque con sh.
- Configuración Caddy válida y render.yaml contrastado con el esquema JSON oficial actual de Render: un servicio Docker Free, sin base ni discos de pago de Render.
- Inicialización de una base nueva con PHP y PDO, catálogo inicial, primer administrador único y reejecución sin duplicarlo. Un producto eliminado se mantuvo eliminado al ejecutar de nuevo el inicializador con administrador existente.
- Dos procesos Apache/PHP reales y Caddy, utilizando las configuraciones de este paquete con rutas adaptadas al entorno de pruebas: respuestas de appa y appb y continuidad tras detener appa.
- Pruebas HTTP sobre esa arquitectura: registro, acceso y salida, aislamiento por roles y usuario, favoritos, CSRF, duplicados y límite de intentos.
- Alta, edición, ocultamiento y eliminación de productos. Fotos nuevas recodificadas en JPEG, guardadas en BLOB y entregadas por foto.php; limpieza de la foto al eliminar el producto. Rechazo de scripts disfrazados de imágenes.
- Chromium: carrusel, filtros, vista rápida, menú móvil, favoritos y panel, sin errores JavaScript. Se conservaron las imágenes, estilos y tipografía. La validación de rutas en JavaScript se amplió para las imágenes de foto.php y se comprobó su visualización real en una tarjeta del catálogo.
- Supervisor arrancó los dos Apache y Caddy y permitió detener y recuperar appa sin detener appb. El control local de esa prueba usó TCP en loopback porque este entorno no permite sockets UNIX; el contenedor está configurado con un socket UNIX privado.
- Apache bloqueó las carpetas internas y los archivos de configuración.
- Conexión PDO mediante TLS a una base de prueba con certificado confiable y rechazo de certificado sin confianza.
- Simulación de git add: código, esquema y archivos de despliegue incluidos; .env, configuración privada y respaldos SQL excluidos.

## Lo que todavía falta comprobar

No se creó una cuenta, recurso o despliegue en Render ni en TiDB Cloud. No hay URL real, dominio configurado ni certificado público emitido por este ZIP. La base de pruebas local fue MariaDB, no una instancia real de TiDB Cloud.

Las pruebas de ejecución aquí usaron PHP 8.4 nativo; la sintaxis se revisó también con PHP 8.2. No hay motor Docker en este entorno: no se construyó ni arrancó nube/Dockerfile aquí. Sus dependencias e integración final deben comprobarse durante el build de Render o en tu Docker. Tampoco se realizó validación autenticada del Blueprint con Render CLI; se validó su esquema público.

Queda pendiente probar TiDB Cloud Starter real y sus permisos/TLS, el build de Render Free, el consumo de recursos, la persistencia al redesplegar, las cookies Secure por HTTPS, la configuración DNS y el certificado público. PRUEBASGRATIS.md indica las evidencias necesarias.

Es una arquitectura con dos procesos de aplicación en un contenedor: si cae el contenedor completo, ambas instancias se detienen. El balanceo entre procesos no equivale a redundancia de máquinas virtuales. El plan gratuito de Render puede suspender y reiniciar el servicio.
