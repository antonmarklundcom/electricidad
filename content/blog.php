<?php
/**
 * Article index. The body of each article lives in its own
 * /blog/<slug>/index.php, rendered through templates/article.php; this file is
 * the index that the blog listing, the sitemap and the route contract read.
 *
 *   slug         string   directory name under /blog/
 *   title        string   H1 and card title — may run longer than the <title>
 *   seoTitle     string   <title>, <= 41 chars so it fits the 60-char budget
 *                         with the ' | <site name>' suffix; '' falls back to title
 *   description  string   meta description, 120–155 chars, unique site-wide
 *   date         string   YYYY-MM-DD, publication date
 *   updated      ?string  YYYY-MM-DD, when meaningfully revised
 *   tags         string[] free-form
 *   service      ?string  slug of the service this article links to — it also
 *                         decides the article's WhatsApp prefill and tier
 *   example      bool     seed record only — see content/services.php
 */

declare(strict_types=1);

return [
    [
        'slug'        => 'temporada-de-cortes-como-preparar-su-casa',
        'title'       => 'Temporada de cortes: cómo preparar su casa antes del verano',
        'seoTitle'    => 'Preparar la casa para cortes de luz',
        'description' => 'Qué revisar en el tablero y en la instalación antes de que empiecen los '
                       . 'cortes de verano, y cuándo conviene sumar un generador de respaldo.',
        'date'        => '2026-08-24',
        'updated'     => null,
        'tags'        => ['Cortes de luz', 'Verano', 'Prevención'],
        'service'     => 'generadores',
    ],
    [
        'slug'        => 'aire-acondicionado-y-tablero-electrico',
        'title'       => 'Aire acondicionado y tablero eléctrico: lo que hay que revisar antes de instalar',
        'seoTitle'    => 'Aire acondicionado y su tablero',
        'description' => 'Por qué un split nuevo puede hacer saltar el disyuntor y qué revisa el '
                       . 'electricista en el tablero antes de conectar un equipo de aire acondicionado.',
        'date'        => '2026-08-29',
        'updated'     => null,
        'tags'        => ['Aire acondicionado', 'Tablero eléctrico'],
        'service'     => 'instalacion-aire-acondicionado',
    ],
    [
        'slug'        => 'paneles-solares-cuando-se-pagan',
        'title'       => 'Paneles solares: cuándo se pagan solos',
        'seoTitle'    => 'Paneles solares: cuándo se pagan',
        'description' => 'Cómo se calcula el retorno de una instalación solar: ahorro mensual, '
                       . 'plazo de recupero y un ejemplo ilustrativo con números redondos.',
        'date'        => '2026-09-02',
        'updated'     => null,
        'tags'        => ['Paneles solares', 'Ahorro', 'Autogeneración'],
        'service'     => 'paneles-solares',
    ],
    [
        'slug'        => 'mantenimiento-del-generador',
        'title'       => 'Mantenimiento del generador: lo que evita que falle cuando más se lo necesita',
        'seoTitle'    => 'Mantenimiento del generador',
        'description' => 'La revisión periódica que mantiene un generador listo para el corte: '
                       . 'aceite, batería, combustible y la prueba de arranque bajo carga.',
        'date'        => '2026-09-07',
        'updated'     => null,
        'tags'        => ['Generadores', 'Mantenimiento'],
        'service'     => 'generadores',
    ],
    [
        'slug'        => 'led-vs-incandescente-cuanto-ahorra',
        'title'       => 'LED contra incandescente: cuánto cambia en la factura',
        'seoTitle'    => 'LED vs incandescente: el ahorro',
        'description' => 'Por qué el LED consume menos vatios para la misma luz y cómo estimar '
                       . 'cuánto baja el consumo de un hogar al cambiar la iluminación.',
        'date'        => '2026-09-10',
        'updated'     => null,
        'tags'        => ['Iluminación LED', 'Ahorro'],
        'service'     => 'iluminacion-led',
    ],
    [
        'slug'        => 'tarifa-ande-explicada',
        'title'       => 'Tarifa de la ANDE: cuánto cuesta el kWh en Paraguay',
        'seoTitle'    => 'Tarifa ANDE 2026: precio por kWh',
        'description' => 'Precio del kWh residencial de la ANDE por faja de consumo, con ejemplos en '
                       . 'guaraníes, tarifa social y por qué un kWh de más encarece toda la factura.',
        'date'        => '2026-09-14',
        'updated'     => '2026-12-23',
        'tags'        => ['ANDE', 'Factura'],
        'service'     => 'medidor-ande-tramites',
    ],
    [
        'slug'        => 'cargar-auto-electrico-en-casa',
        'title'       => 'Cargar el auto eléctrico en casa: qué necesita la instalación',
        'seoTitle'    => 'Cargar el auto eléctrico en casa',
        'description' => 'Qué exige un cargador doméstico de la instalación existente y por qué '
                       . 'conviene una evaluación antes de comprar el equipo.',
        'date'        => '2026-09-18',
        'updated'     => null,
        'tags'        => ['Autos eléctricos', 'Cargadores'],
        'service'     => 'cargadores-vehiculos-electricos',
    ],
    [
        'slug'        => 'como-se-arma-el-presupuesto-de-un-electricista',
        'title'       => 'Cómo se arma el presupuesto de un electricista',
        'seoTitle'    => 'Cómo se arma un presupuesto eléctrico',
        'description' => 'Las partes que componen una cotización eléctrica: visita, materiales, '
                       . 'mano de obra e imprevistos, y por qué conviene pedirla detallada.',
        'date'        => '2026-09-22',
        'updated'     => null,
        'tags'        => ['Presupuesto', 'Electricista'],
        'service'     => 'instalacion-electrica-residencial',
    ],
    [
        'slug'        => 'on-grid-hibrido-u-off-grid',
        'title'       => 'Paneles solares on-grid, híbrido u off-grid: cuál conviene en Paraguay',
        'seoTitle'    => 'Solar on-grid, híbrido u off-grid',
        'description' => 'Las diferencias entre un sistema solar on-grid, híbrido y off-grid: cuál '
                       . 'sigue dando luz en un corte, cuál necesita baterías y cuál conviene según '
                       . 'el caso.',
        'date'        => '2026-09-24',
        'updated'     => null,
        'tags'        => ['Paneles solares', 'Autogeneración'],
        'service'     => 'paneles-solares',
    ],
    [
        'slug'        => 'generador-nafta-o-diesel',
        'title'       => 'Generador a nafta o diésel: cuál elegir para su casa o negocio',
        'seoTitle'    => 'Generador a nafta o a diésel',
        'description' => 'En qué se diferencian un generador a nafta y uno a diésel: consumo, '
                       . 'ruido, vida útil y mantenimiento, para elegir según el uso que le va a '
                       . 'dar.',
        'date'        => '2026-09-24',
        'updated'     => null,
        'tags'        => ['Generadores', 'Comparativa'],
        'service'     => 'generadores',
    ],
    [
        'slug'        => 'ups-estabilizador-o-inversor',
        'title'       => 'UPS, estabilizador o inversor con baterías: diferencias y cuál necesita',
        'seoTitle'    => 'UPS, estabilizador o inversor',
        'description' => 'Qué protege un estabilizador, qué sostiene un UPS en un corte y cuándo '
                       . 'conviene un inversor con baterías, para no comprar lo que no resuelve el '
                       . 'problema.',
        'date'        => '2026-09-24',
        'updated'     => null,
        'tags'        => ['UPS', 'Estabilizadores', 'Comparativa'],
        'service'     => 'ups-estabilizadores',
    ],
    [
        'slug'        => 'tormentas-de-verano-como-proteger-sus-equipos',
        'title'       => 'Tormentas de verano: cómo proteger sus equipos',
        'seoTitle'    => 'Proteger equipos de tormentas de verano',
        'description' => 'Qué le hace una sobretensión de tormenta a la instalación, qué protege un '
                       . 'DPS en el tablero y qué puede hacer usted mientras dura el temporal.',
        'date'        => '2026-09-25',
        'updated'     => null,
        'tags'        => ['Tormentas', 'Verano', 'Protección'],
        'service'     => 'puesta-a-tierra',
    ],
    [
        'slug'        => 'que-hacer-cuando-vuelve-la-luz',
        'title'       => 'Qué hacer cuando vuelve la luz después de un corte',
        'seoTitle'    => 'Qué hacer cuando vuelve la luz',
        'description' => 'Por qué vuelve la luz con riesgo de picos, qué conviene desconectar antes '
                       . 'del corte y cuándo un disyuntor que vuelve a saltar exige un electricista.',
        'date'        => '2026-09-25',
        'updated'     => null,
        'tags'        => ['Cortes de luz', 'Verano', 'Tablero eléctrico'],
        'service'     => 'ups-estabilizadores',
    ],
    [
        'slug'        => 'ups-y-baterias-revision-antes-del-verano',
        'title'       => 'UPS y baterías de respaldo: la revisión antes del verano',
        'seoTitle'    => 'UPS y baterías antes del verano',
        'description' => 'Por qué una prueba de autonomía con carga real dice más que la luz '
                       . 'encendida del UPS, y qué anotar en cada revisión antes de la temporada de '
                       . 'cortes.',
        'date'        => '2026-09-25',
        'updated'     => null,
        'tags'        => ['UPS', 'Baterías', 'Mantenimiento'],
        'service'     => 'baterias-respaldo',
    ],
];
