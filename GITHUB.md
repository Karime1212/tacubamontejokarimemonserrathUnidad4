# Subir la copia gratuita a GitHub

Crea un repositorio vacío en https://github.com/new con el nombre `tacubamontejokarimemonserrathUnidad4`, dentro de tu cuenta Karime1212. Puedes elegir público para facilitar el acceso del docente. Si eliges privado, agrega al docente como colaborador. Deja sin marcar README, licencia y .gitignore.

Extrae este ZIP en una carpeta separada y verifica que la carpeta interior contiene `render.yaml`, `nube` e `index.php`. Abre CMD y ejecuta una línea a la vez; ajusta el primer comando si elegiste otra ubicación:

```cmd
cd /d "C:\xampp\htdocs\Gabriel 9\LaDulceEsquinaGratis\LaDulceEsquina"
git init
git add .
git status --short
git commit -m "Prepara La Dulce Esquina para Docker y despliegue gratuito U4"
git branch -M main
git remote add origin https://github.com/Karime1212/tacubamontejokarimemonserrathUnidad4.git
git push -u origin main
```

Git puede abrir el navegador para iniciar sesión. Si informa otro error, revisa ese mensaje antes de seguir. Estos pasos son para un repositorio vacío; no fuerces un push sobre otro proyecto.

Comprueba en GitHub que aparecen `render.yaml`, `nube/Dockerfile`, `database/postres.sql` y las carpetas de la aplicación en la raíz. `.gitignore` excluye .env, configuraciones locales con claves y las fotos subidas durante la ejecución. Las fotografías nuevas de la nube se guardarán en TiDB. No subas respaldos de usuarios ni capturas con claves.

Realiza commits adicionales para las correcciones y pruebas que vayas completando. Guarda el enlace del repositorio para el PDF.

Si clonas el repositorio para ejecutarlo directamente en XAMPP, crea tu configuración local con `copy config\conexionejemplo.php config\conexion.php` y ajusta esa copia. Para Render no se usa ese archivo: se usan las variables privadas.
