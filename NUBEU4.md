# Render Free y TiDB Cloud Starter Free

La publicación conserva PHP y PDO. El nombre de base será `db_crud_pdo`. La copia local que ya utilizas sigue aparte.

## 1. Repositorio

Completa GITHUB.md primero. Render necesita leer el código desde el repositorio; esta copia local por sí sola no publica la página.

## 2. Base en TiDB Cloud

1. Regístrate en https://tidbcloud.com/.
2. Crea una instancia **Starter**, **MySQL-compatible**, **Free**. No elijas Essential, Dedicated, Premium ni una instancia Scalable de pago.
3. En **Connect**, obtén el host, puerto, usuario completo con su prefijo y contraseña. Usa exactamente el usuario mostrado, incluido el prefijo anterior a `.root` si aparece. No uses el usuario local `root` de XAMPP.
4. Selecciona, si está disponible, una región próxima al servicio de Render. Los valores de conexión se guardan en Render, no en GitHub.

La conexión usa TLS con comprobación del certificado del servidor. El contenedor incluye las autoridades de certificación del sistema. El primer arranque crea la base, sus seis tablas y el catálogo inicial. Si ya existe el catálogo, lo conserva. Esta copia no transfiere automáticamente los datos actuales de tu Docker local.

## 3. Servicio en Render

1. Regístrate en https://dashboard.render.com/ con tu GitHub o conecta tu cuenta desde el panel.
2. Crea un **Blueprint** desde el repositorio U4, rama main, archivo `render.yaml` de la raíz.
3. Revisa que únicamente propone el servicio web `ladulceesquinakarimeu4`, con runtime Docker y plan **Free**. No agrega una base de Render ni un disco de pago.
4. Completa las variables que solicita:

| Variable | Qué colocar |
|---|---|
| DB_HOST | Host de Connect de TiDB, sin https:// |
| DB_USER | Usuario completo de TiDB con su prefijo |
| DB_PASSWORD | Contraseña de conexión de TiDB |
| ADMIN_EMAIL | Correo con el que quieres entrar al panel de esta copia |
| ADMIN_PASSWORD | Tu contraseña administrativa: al menos 8 caracteres, un número y un símbolo |

El archivo ya define DB_NAME=db_crud_pdo, DB_PORT=4000 y DB_TLS=1. Si Connect indica otro puerto, ajusta DB_PORT en render.yaml antes de subirlo. El nombre inicial del administrador es admin.

5. Confirma que el plan sigue siendo Free y aplica la configuración desde el panel. Espera a que termine el build y el estado sea **Live**. Abre la URL real que te asigne, terminada en `.onrender.com`. No hay una URL pública asignada de antemano.
6. Entra en `/admin/ingreso.php` con el correo y contraseña que acabas de configurar. La clave queda con hash en la base. No se incluye una contraseña predeterminada en el código.

Los campos privados `sync: false` se solicitan durante la primera creación del Blueprint. En despliegues posteriores, cambia sus valores desde Environment del servicio y aplica un despliegue para activarlos. El inicializador conserva un administrador existente: cambiar ADMIN_PASSWORD no restablece su contraseña. Después de crearlo puedes retirar ADMIN_PASSWORD de Environment y desplegar de nuevo; el arranque utiliza la cuenta existente.

Render usa `nube/Dockerfile`, no el Dockerfile del Compose local. Instala PHP/Apache, Caddy y Supervisor. Solo Caddy escucha en el puerto público de Render; reparte hacia appa y appb en puertos locales privados. Render entrega HTTPS y Caddy informa a PHP de ese protocolo para emitir cookies Secure. Las sesiones se comparten en el contenedor; al reemplazarlo se cierran, por lo que se vuelve a iniciar sesión. Usuarios, productos, favoritos y fotos nuevas permanecen en TiDB.

## 4. Cuotas gratuitas

Render publica 750 horas de instancia Free por workspace y mes. La página se suspende por inactividad y puede reiniciarse. Sin método de pago, al agotar ancho de banda se suspende y al agotar minutos de construcción se detienen nuevos builds hasta el siguiente periodo. No se agregan servicios adicionales de pago.

TiDB Starter MySQL-compatible Free publica por instancia 5 GiB de almacenamiento de filas y 50 millones de Request Units mensuales, dentro de sus condiciones. Al agotar la cuota, restringe conexiones hasta la renovación o un cambio voluntario de plan. No actives facturación por consumo para esta entrega.

Es una alternativa para la demostración escolar, con recursos limitados. No garantiza servicio continuo ni redundancia de contenedor. Los planes pueden cambiar: comprueba las condiciones visibles al registrarte.

## 5. Verificación y entrega

Sigue PRUEBASGRATIS.md y DOMINIO.md. El despliegue no está comprobado hasta acceder a la URL desde Internet, probar la base real y confirmar HTTPS. Completa el PDF con evidencias reales.

Referencias oficiales:
- https://render.com/hosting/docker
- https://render.com/docs/free
- https://render.com/docs/blueprint-spec
- https://render.com/docs/tls
- https://docs.pingcap.com/tidbcloud/select-cluster-tier/
- https://docs.pingcap.com/tidbcloud/serverless-limitations/
