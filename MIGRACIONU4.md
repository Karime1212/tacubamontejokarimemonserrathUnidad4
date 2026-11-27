# Datos de la copia local y de la nube

El ZIP contiene el código y el catálogo inicial. No contiene tu volumen de MySQL de Docker ni la base de XAMPP. La publicación gratuita crea una base nueva llamada db_crud_pdo en TiDB. El administrador se crea con las variables privadas de Render.

Conserva tu Docker local y sus volúmenes. No ejecutes `docker compose down -v` para preparar esta publicación.

Si necesitas trasladar productos o cuentas que ya cambiaste, exporta únicamente las tablas dulceusuarios, dulcecategorias, dulceproductos, dulcefavoritos y dulceintentos desde tu base local y guarda ese respaldo fuera de GitHub. Revisa la importación con las herramientas de TiDB antes de reemplazar datos de la nube. Las fotos locales de uploads/productos también deben transferirse; las nuevas de esta versión se guardan en dulcefotos.

No importes toda db_crud_pdo si contiene tablas de otros proyectos. Los respaldos de usuarios pueden contener correos y hashes: no forman parte del repositorio público.
