# La Dulce Esquina — Unidad 4

Aplicación PHP, PDO y catálogo de postres con registro, favoritos y panel administrativo separado. Base: `db_crud_pdo`.

Empieza en **LEEMEGRATIS.txt** y **GITHUB.md**. La publicación propuesta usa **Render Free** y **TiDB Cloud Starter Free compatible con MySQL**, dentro de sus cuotas gratuitas y sin tarjeta. **NUBEU4.md** explica la configuración y **DOMINIO.md** el DNS y HTTPS.

El despliegue gratuito reúne Caddy y dos procesos Apache/PHP en un contenedor; TiDB es el servidor externo de base de datos. Las fotos nuevas se guardan en la base. Esta arquitectura no ofrece redundancia del contenedor completo.

La alternativa local `compose.yaml` conserva cuatro contenedores con el nombre de proyecto independiente dulcegratislocal; sus puertos previstos son 8086 y 8444. **PRUEBASGRATIS.md** y **VALIDACIONGRATIS.md** separan las pruebas realizadas de las que faltan en tu publicación real. Este repositorio y el ZIP por sí solos no significan que el sitio ya esté publicado.
