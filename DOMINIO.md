# Dominio y certificado para U4

Render asigna una URL `.onrender.com` con HTTPS. Úsala para comprobar primero la aplicación publicada. Para demostrar una configuración DNS propia, agrega un subdominio gratuito que permita registros CNAME.

Una opción es FreeDNS: https://freedns.afraid.org/signup/. Su lista de funciones incluye subdominios gratuitos y registros CNAME. Elige una cuenta gratuita y un dominio compartido que admita ese tipo de registro; algunos nombres pueden restringirlo. No necesitas comprar un dominio para esta ruta.

1. Con el servicio ya publicado, copia su hostname real, por ejemplo `NOMBRE-ASIGNADO.onrender.com`, sin https:// ni rutas.
2. En FreeDNS, Subdomains, crea un registro **CNAME**, elige un nombre disponible y coloca ese hostname como Destination. No uses redirección de URL ni crees registros A/AAAA para el mismo nombre. Si el dominio compartido restringe CNAME, utiliza otro que lo permita.
3. En Render, abre tu servicio, Settings, Custom Domains, Add Custom Domain. Agrega el nombre completo que registraste.
4. Espera la propagación DNS y pulsa Verify. Solo cuando indique que está verificado y tenga certificado emitido, comprueba la nueva dirección HTTPS.
5. En CMD, comprueba el DNS con `nslookup -type=CNAME TU-NOMBRE-COMPLETO`. Sustituye el marcador por el dominio real.
6. Captura el registro DNS, el dominio verificado en Render y el sitio con certificado válido. Comprueba también que http://TU-NOMBRE redirija a https://TU-NOMBRE.

No hay un nombre reservado ni un certificado público emitido por este ZIP. La disponibilidad de subdominios y la validación se comprueban con tus cuentas. No marques este apartado como terminado si todavía usas solo localhost o no se verificó el dominio.

Referencias:
- https://freedns.afraid.org/signup/features/
- https://render.com/docs/custom-domains
- https://render.com/docs/configure-other-dns
- https://render.com/docs/tls
