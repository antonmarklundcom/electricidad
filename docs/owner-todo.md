# Confirmaciones antes de publicar — 2026-10-05

La web ya está publicada. Anton confirmó el **+595 992 279599** para contacto y
WhatsApp. Los enlaces identifican sitio, página y tema. Abrir WhatsApp no envía
el mensaje ni confirma una visita. No se cambió producción en esta revisión.

Prioridad:

1. Identificar operador legal y confirmar ejecución propia o mediación,
   prestadores, matrícula cuando corresponda, ciudades efectivamente atendidas,
   disponibilidad y canal de privacidad.
2. Probar recepción del WhatsApp confirmado. Definir quién responde y qué puede
   atender. No se promete urgencia ni 24 horas.
3. Para abrir el formulario: cuenta propia en Responde con su clave (solo `contacts:write`), nombre
   del operador que verá el visitante y visto bueno del texto de `/privacidad/` (recepción, copia
   local, conservación y borrado). Pasos en `README.md`, "Opening the form".
4. Revisar tarifas, autogeneración, precios y supuestos en `facts-to-verify.md`.
   No hay financiación ni suscripción confirmada.
5. Backup y staging Hostinger: Apache/.htaccess, privados, SSL, redirecciones,
   extensiones PHP, logs, proxy y CRM. El límite usa `REMOTE_ADDR`; confirmar
   proxy antes de confiar en cabeceras reenviadas.
6. Indexación abierta el 2026-12-23 por decisión de Anton (`published` en
   `content/site.php`). Ciudades y `/profesionales/` siguen noindex; las ciudades quedan
   fuera del sitemap hasta añadir cobertura confirmada en `content/site.php`.

PR normal por instrucción expresa de Anton, no draft. **El merge a `main` publica la web** y puede
reemplazar todo el directorio: la configuración y el registro de consultas van en `private/`, fuera de él.
