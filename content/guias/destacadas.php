<?php
/**
 * Guides written for the most searched household questions in Paraguay (Google
 * Keyword Planner export, 2026). Same shape as content/guias.php, which merges this
 * file, plus:
 *   sections  array  explanatory blocks: ['h2', 'body' => string[], 'table'? =>
 *                    ['head' => string[], 'rows' => string[][], 'note'?]]
 *   sources   array  [['label' => ..., 'url' => ...], ...] shown under the text
 *   note      string replaces the generic safety note
 * 'steps' may be empty: then no numbered list and no HowTo data.
 */

declare(strict_types=1);

$pliego = [
    'label' => 'ANDE, Pliego de Tarifas N° 21, versión actualizada de noviembre de 2024 (PDF)',
    'url'   => 'https://www.ande.gov.py/docs/tarifas/Pliego%20de%20Tarifas%20Nro%2021%20-%20Version%20Actualizada%2027-11-2024.pdf',
];

return [

    'factura-ande-consulta-nis' => [
        'path'            => '/guias/factura-ande-consulta-nis/',
        'title'           => 'Factura de la ANDE: cómo consultarla con el NIS',
        'navLabel'        => 'Factura ANDE: consulta con NIS',
        'seoTitle'        => 'Factura ANDE: cómo consultar con el NIS',
        'metaDescription' => 'Cómo ver su factura de la ANDE con el número de NIS: dónde encontrarlo, por qué canales oficiales consultar y qué hacer si el monto no le cierra.',
        'lastReviewed'    => '2026-12-23',
        'note'            => 'Electricidad PY es un sitio independiente: no es la ANDE, no cobra facturas y nunca le pide su NIS. La consulta se hace en los canales de la ANDE.',
        'hero' => [
            'eyebrow' => 'ANDE',
            'h1'      => 'Factura de la ANDE: cómo consultarla con el NIS',
            'lead'    => 'Con el NIS puede ver cuánto debe aunque no le haya llegado el papel. Estos son los pasos y los canales oficiales.',
        ],
        'intro' => [
            'El NIS es el Número de Identificación del Suministro: identifica su conexión ante la ANDE. No es el número del medidor ni su cédula. Lo necesita para consultar la factura, pagar sin el papel, reclamar por un corte o iniciar un trámite.',
        ],
        'steps' => [
            ['title' => 'Busque el NIS en una factura anterior', 'body' => ['Está junto a los datos del suministro. Si alquila o se acaba de mudar, pídale una factura al propietario o consulte en una oficina de la ANDE. Guarde el NIS en su teléfono: lo va a usar cada vez que se corte la luz.']],
            ['title' => 'Entre a un canal oficial', 'body' => ['Puede usar la sección Mi ANDE del sitio ande.gov.py o la aplicación Mi ANDE para celulares. Escriba usted la dirección o entre desde la página de la ANDE. Hay sitios con nombres parecidos que no pertenecen a la empresa.']],
            ['title' => 'Escriba el NIS y consulte', 'body' => ['La aplicación muestra y permite descargar la última factura pendiente con el NIS. Para ver más datos de su cuenta puede hacer falta registrarse como titular.']],
            ['title' => 'Revise tres datos antes de pagar', 'body' => ['Mire el período, el consumo en kWh y la fecha de vencimiento. Si el consumo subió mucho sin un cambio de hábitos, compare la lectura de la factura con la que marca hoy su medidor.']],
            ['title' => 'Si algo no coincide, reclame con el NIS a mano', 'body' => ['Los reclamos por facturación o por un pago que no figura van por Reclamos Comerciales, en el sitio de la ANDE, o en una oficina de atención al cliente. Lleve el comprobante de pago o una foto del medidor.']],
        ],
        'sections' => [
            [
                'h2'    => 'Qué canal usar según el problema',
                'body'  => [],
                'table' => [
                    'head' => ['Necesita', 'Canal de la ANDE', 'Tenga a mano'],
                    'rows' => [
                        ['Ver o descargar la factura', 'Mi ANDE, en el sitio o en la aplicación', 'NIS'],
                        ['Avisar que no tiene luz', 'Teléfono 160, WhatsApp 0962 160 160, Mi ANDE o el sitio', 'NIS y dirección'],
                        ['Reclamar un monto o un pago', 'Reclamos Comerciales en el sitio, o una oficina', 'NIS, factura y comprobante'],
                        ['Reclamar un aparato dañado', 'Atención al cliente o agencia regional', 'Formulario y presupuesto técnico'],
                    ],
                ],
            ],
            [
                'h2'   => 'Por qué la factura puede saltar de un mes a otro',
                'body' => [
                    'La ANDE no cobra la energía por escalones. Aplica a todo el consumo del mes el precio de la faja en la que cae el total. Por eso pasar de 300 a 301 kWh encarece también los primeros 300.',
                    'En verano el aire acondicionado suele explicar el aumento. Si no lo explica, puede haber un equipo defectuoso o una fuga en la instalación.',
                ],
            ],
        ],
        'faq' => [
            ['q' => '¿Puedo ver la factura de la ANDE sin registrarme?', 'a' => 'Sí. La última factura pendiente se puede consultar con el NIS. Para gestiones del titular se necesita una cuenta en Mi ANDE.'],
            ['q' => '¿El NIS es lo mismo que el número de medidor?', 'a' => 'No. El NIS identifica la conexión; el número de medidor, el aparato instalado.'],
            ['q' => '¿Puedo consultar mi factura en esta página?', 'a' => 'No. Este sitio no tiene acceso a los datos de la ANDE. Aquí encuentra cómo hacerlo y calculadoras para entender su consumo.'],
            ['q' => '¿Qué hago si pagué y la factura sigue pendiente?', 'a' => 'Guarde el comprobante y presente el caso en Reclamos Comerciales de la ANDE, por el sitio o en una oficina.'],
        ],
        'relatedService' => null,
        'toolLink' => ['path' => '/herramientas/consumo-electrico/', 'label' => '¿Qué equipo le sube la factura?', 'text' => 'Marque sus equipos y las horas de uso: la calculadora estima los kWh de cada uno.'],
        'related' => ['como-leer-la-factura-de-ande', 'reclamo-ande-electrodomesticos-quemados', 'que-hacer-cuando-se-corta-la-luz'],
        'sources' => [
            ['label' => 'ANDE, sitio oficial', 'url' => 'https://www.ande.gov.py/'],
            ['label' => 'Última Hora: aplicación Mi ANDE', 'url' => 'https://www.ultimahora.com/ande-ya-cuenta-una-app-reclamos-n1304751'],
            ['label' => 'ABC Color: atención de la ANDE por WhatsApp (junio de 2025)', 'url' => 'https://www.abc.com.py/economia/2025/06/19/ande-ahora-atiende-tambien-por-whatsapp-luz-es-la-asistente-virtual/'],
            $pliego,
        ],
    ],

    'reclamo-ande-electrodomesticos-quemados' => [
        'path'            => '/guias/reclamo-ande-electrodomesticos-quemados/',
        'title'           => 'Se quemó un electrodoméstico por la luz: cómo reclamar a la ANDE',
        'navLabel'        => 'Reclamo por electrodomésticos quemados',
        'seoTitle'        => 'Electrodomésticos quemados: reclamo ANDE',
        'metaDescription' => 'Se quemó la heladera o la tele por un problema de tensión: qué documentos pide la ANDE, qué casos no cubre y cómo preparar el reclamo paso a paso.',
        'lastReviewed'    => '2026-12-23',
        'note'            => 'Resumen del formulario oficial de la ANDE. Confirme los requisitos vigentes antes de presentar el reclamo: pueden cambiar.',
        'hero' => [
            'eyebrow' => 'ANDE',
            'h1'      => 'Se quemó un electrodoméstico por la luz: cómo reclamar a la ANDE',
            'lead'    => 'La ANDE tiene un formulario para comunicar averías de electrodomésticos por problemas en su red. Esto es lo que pide.',
        ],
        'intro' => [
            'Una subida de tensión o una luz que va y viene puede dañar la heladera, el aire o la televisión. Si cree que el origen fue la red, puede presentar una Comunicación de Avería de Electrodomésticos. Que la presente no asegura el pago: la ANDE evalúa cada caso.',
        ],
        'steps' => [
            ['title' => 'Anote la fecha y la hora, y avise del problema', 'body' => ['El primer requisito es haber hecho el reclamo por el inconveniente en la red. Hágalo apenas ocurre y guarde el número de reclamo o una captura.']],
            ['title' => 'No tire ni repare el aparato todavía', 'body' => ['Desenchúfelo, sáquele fotos y anote marca y modelo. Lo tiene que revisar un técnico.']],
            ['title' => 'Pida un presupuesto técnico', 'body' => ['Un técnico debe verificar el equipo y presupuestar la reparación con IVA incluido. Si no tiene arreglo, el formulario pide el informe del técnico y tres presupuestos por un aparato igual o similar.']],
            ['title' => 'Reúna los demás papeles', 'body' => ['Fotocopia de la cédula del titular del suministro, fotocopia de la factura de la ANDE pagada al día y, si compró el aparato en los últimos dos años, fotocopia del comprobante de compra.']],
            ['title' => 'Verifique su carga declarada', 'body' => ['La ANDE pide que la carga del suministro esté actualizada en sus registros. Si sumó aires o un termocalefón y nunca lo informó, puede ser un obstáculo.']],
            ['title' => 'Presente todo en la ANDE', 'body' => ['Se entrega en Atención al Cliente, avenida España y Padre Cardozo, Asunción, o en la agencia regional que le corresponde. Pida una copia con sello de recepción.']],
        ],
        'sections' => [
            [
                'h2'   => 'Qué casos no cubre la ANDE',
                'body' => [
                    'El formulario aclara que la empresa no se responsabiliza por daños debidos a tormentas, rayos o lluvias torrenciales. Tampoco por daños de terceros a la red, como un choque contra una columna o una poda ajena a la ANDE.',
                    'También señala que no trabaja con gestores. Desconfíe de quien le ofrezca hacer el trámite en nombre de la empresa.',
                ],
            ],
            [
                'h2'   => 'Cómo evitar que vuelva a pasar',
                'body' => [
                    'Desenchufe los equipos sensibles cuando empieza una tormenta o apenas se corta la luz. Es la misma recomendación que hace la ANDE.',
                    'Para una protección permanente, consulte por un protector contra sobretensiones en el tablero. Solo funciona bien con una puesta a tierra en buen estado. Un estabilizador ayuda con las variaciones de tensión, no con un rayo.',
                ],
            ],
        ],
        'faq' => [
            ['q' => '¿La ANDE paga los electrodomésticos quemados?', 'a' => 'Puede hacerlo si acepta que el daño vino de su red. ABC Color informó en marzo de 2025 pagos por más de G. 1.563 millones por averías de electrodomésticos.'],
            ['q' => '¿Qué pasa si fue durante una tormenta?', 'a' => 'El formulario excluye los daños por condiciones climáticas adversas, como tormentas y descargas atmosféricas.'],
            ['q' => '¿Puedo reclamar si debo una factura?', 'a' => 'Entre los requisitos figura la fotocopia de la factura pagada al día. Regularice la deuda antes de presentar el reclamo.'],
        ],
        'relatedService' => null,
        'toolLink' => ['path' => '/herramientas/que-ups-necesito/', 'label' => '¿Le conviene una UPS?', 'text' => 'Calcule la potencia y la batería para proteger computadora, internet y cámaras.'],
        'related' => ['factura-ande-consulta-nis', 'disyuntor-diferencial-y-llave-termica', 'que-hacer-cuando-se-corta-la-luz'],
        'sources' => [
            ['label' => 'ANDE, Comunicación de Avería de Electrodomésticos (formulario y requisitos, PDF)', 'url' => 'https://www.ande.gov.py/documentos/solicitudes/Averia%20electrodomesticos.pdf'],
            ['label' => 'ABC Color: pagos de la ANDE por averías (marzo de 2025)', 'url' => 'https://www.abc.com.py/economia/2025/03/17/ande-pago-mas-de-g-1563-millones-por-averias-de-electrodomesticos/'],
        ],
    ],

    'disyuntor-diferencial-y-llave-termica' => [
        'path'            => '/guias/disyuntor-diferencial-y-llave-termica/',
        'title'           => 'Disyuntor diferencial y llave térmica: diferencias',
        'navLabel'        => 'Disyuntor diferencial y llave térmica',
        'seoTitle'        => 'Disyuntor diferencial y llave térmica',
        'metaDescription' => 'Para qué sirve el disyuntor diferencial y para qué la llave térmica, cómo reconocerlos en el tablero, cuántos watts soporta cada una y cuándo saltan.',
        'lastReviewed'    => '2026-12-23',
        'hero' => [
            'eyebrow' => 'Tablero eléctrico',
            'h1'      => 'Disyuntor diferencial y llave térmica: qué protege cada uno',
            'lead'    => 'La llave térmica cuida los cables. El disyuntor diferencial cuida a las personas. Un tablero necesita los dos.',
        ],
        'intro' => [
            'En la ferretería y en la obra se mezclan los nombres: llave térmica, llave TM, termomagnética, disyuntor, diferencial. Son dos aparatos distintos y uno no reemplaza al otro.',
        ],
        'steps' => [],
        'sections' => [
            [
                'h2'    => 'Las diferencias en una tabla',
                'body'  => [],
                'table' => [
                    'head' => ['', 'Llave térmica', 'Disyuntor diferencial'],
                    'rows' => [
                        ['Qué detecta', 'Demasiada corriente o un cortocircuito', 'Corriente que se escapa a tierra'],
                        ['Qué protege', 'Los cables y la instalación', 'A las personas, ante una descarga'],
                        ['Cómo reconocerlo', 'Una palanca y un número con la letra C, por ejemplo C20', 'Un botón de prueba, marcado T o Test'],
                        ['Cuántos hay', 'Una por circuito, más la general', 'Uno o más por tablero, antes de las térmicas'],
                        ['Dato principal', 'Amperes: 10, 16, 20, 25, 32', 'Sensibilidad: 30 mA para proteger personas'],
                    ],
                ],
            ],
            [
                'h2'    => 'Cuántos watts soporta cada llave térmica',
                'body'  => ['En 220 V, la potencia máxima sale de multiplicar los amperes por 220. Sirve para entender por qué salta una llave, no para elegir una más grande.'],
                'table' => [
                    'head' => ['Llave', 'Potencia máxima en 220 V', 'Ejemplo de carga'],
                    'rows' => [
                        ['10 A', '2.200 W', 'Iluminación'],
                        ['16 A', '3.520 W', 'Tomacorrientes'],
                        ['20 A', '4.400 W', 'Tomacorrientes o un aire'],
                        ['25 A', '5.500 W', 'Una carga dedicada'],
                        ['32 A', '7.040 W', 'Ducha eléctrica de 5.500 W'],
                    ],
                    'note' => 'La llave se elige según la sección del cable que protege. Los ejemplos son orientativos.',
                ],
            ],
            [
                'h2'   => 'Por qué no hay que poner una llave más grande',
                'body' => [
                    'Si la térmica salta seguido, cambiarla por una de más amperes parece la solución. Es peligroso: el cable sigue siendo el mismo, se calienta y la llave ya no corta a tiempo.',
                    'Lo correcto es repartir la carga en otro circuito, o cambiar el cable y la llave juntos. Ese trabajo le corresponde a un electricista.',
                ],
            ],
            [
                'h2'   => 'Monofásico, trifásico, bipolar: qué significa',
                'body' => [
                    'En una casa con 220 V se usa un diferencial monofásico, de dos polos: pasan la fase y el neutro. Con suministro de 380 V se usa uno trifásico, de cuatro polos.',
                    'Una llave térmica bipolar corta los dos conductores a la vez. La unipolar corta solo la fase.',
                ],
            ],
            [
                'h2'   => 'Cómo probar el diferencial',
                'body' => [
                    'Apriete el botón de prueba una vez por mes. Tiene que saltar en el momento. Si no salta, no lo está protegiendo: llame a un electricista.',
                    'La prueba deja la casa sin luz unos segundos. Avise antes y apague la computadora.',
                ],
            ],
        ],
        'faq' => [
            ['q' => '¿Para qué sirve el disyuntor diferencial?', 'a' => 'Corta la luz cuando detecta que parte de la corriente se escapa a tierra, por ejemplo a través de una persona. Con 30 mA de sensibilidad protege contra descargas.'],
            ['q' => '¿El diferencial reemplaza a la puesta a tierra?', 'a' => 'No. Trabajan juntos. Con una buena jabalina, la fuga se va a tierra y el diferencial corta antes de que alguien toque el aparato.'],
            ['q' => 'El diferencial salta cuando llueve, ¿por qué?', 'a' => 'Suele ser humedad en un tomacorriente exterior, una luminaria o una caja de paso. Un electricista puede ubicar el circuito con la falla.'],
            ['q' => '¿Qué llave térmica lleva un aire acondicionado?', 'a' => 'Depende de la corriente que indica la placa del equipo y de la sección del cable. Lo recomendable es un circuito propio, con su propia llave.'],
        ],
        'relatedService' => 'tablero-electrico-disyuntores',
        'toolLink' => ['path' => '/herramientas/consumo-electrico/', 'label' => 'Sume los watts de sus equipos', 'text' => 'Vea cuánto consume cada equipo y cuáles conviene separar en otro circuito.'],
        'related' => ['por-que-salta-el-disyuntor', 'ducha-electrica-consumo-y-proteccion', 'senales-de-una-instalacion-electrica-peligrosa'],
        'sources' => [],
    ],

    'ducha-electrica-consumo-y-proteccion' => [
        'path'            => '/guias/ducha-electrica-consumo-y-proteccion/',
        'title'           => 'Ducha eléctrica: cuánto consume y qué protección necesita',
        'navLabel'        => 'Ducha eléctrica: consumo',
        'seoTitle'        => 'Ducha eléctrica: consumo y llave térmica',
        'metaDescription' => 'Cuánto consume una ducha eléctrica por baño y por mes en guaraníes, qué llave térmica necesita y qué revisar para que no dé descargas ni caliente el cable.',
        'lastReviewed'    => '2026-12-23',
        'hero' => [
            'eyebrow' => 'Consumo en casa',
            'h1'      => 'Ducha eléctrica: cuánto consume y qué protección necesita',
            'lead'    => 'Gasta mucho por minuto, pero pocos minutos por día. Lo delicado es la instalación: agua, metal y 25 amperes en el mismo lugar.',
        ],
        'intro' => [
            'Una ducha eléctrica calienta el agua al instante, por eso necesita tanta potencia. La cifra está en la etiqueta. Muchos modelos rondan los 5.500 W, más que varios aires acondicionados chicos juntos.',
        ],
        'steps' => [],
        'sections' => [
            [
                'h2'    => 'Cuánto consume una ducha eléctrica',
                'body'  => ['El consumo es la potencia por el tiempo. La tabla supone el uso a máxima potencia y cuatro baños de 10 minutos por día, durante 30 días.'],
                'table' => [
                    'head' => ['Potencia', 'Corriente en 220 V', 'Un baño de 10 minutos', 'Cuatro baños por día, al mes', 'Costo al mes*'],
                    'rows' => [
                        ['4.000 W', '18 A', '0,67 kWh', '80 kWh', 'G. 29.236'],
                        ['5.500 W', '25 A', '0,92 kWh', '110 kWh', 'G. 40.200'],
                        ['7.500 W', '34 A', '1,25 kWh', '150 kWh', 'G. 54.818'],
                    ],
                    'note' => '* A G. 365,45 por kWh, sin IVA: el precio de la ANDE para hogares que gastan entre 151 y 300 kWh en total por mes. En la posición verano consume menos.',
                ],
            ],
            [
                'h2'   => 'Qué debe tener la instalación',
                'body' => [
                    'Un circuito propio desde el tablero. La ducha no debe compartir cable con los tomacorrientes ni con la luz del baño.',
                    'Una llave térmica acorde a la potencia y al cable. Una ducha de 5.500 W toma 25 A en forma continua, así que una llave de 20 A va a saltar. La llave y la sección del cable se eligen juntas, según la distancia al tablero.',
                    'Un disyuntor diferencial y el cable de tierra conectado. Son los que cortan la luz si el agua entra en contacto con una parte con tensión.',
                    'Una conexión firme, con bornera adecuada. Nada de enchufe común ni de empalmes con cinta: ahí es donde se derrite.',
                ],
            ],
            [
                'h2'   => 'Señales de que algo está mal',
                'body' => [
                    'Hormigueo al tocar la canilla, olor a quemado, cable caliente o luces que bajan cuando alguien se baña. En cualquiera de esos casos deje de usar la ducha, baje su llave en el tablero y llame a un electricista.',
                ],
            ],
            [
                'h2'   => '¿Ducha, calefón o termotanque?',
                'body' => [
                    'La ducha eléctrica cuesta poco de comprar y solo gasta mientras corre el agua, pero exige un cable y una llave importantes. El termotanque trabaja con menos potencia durante más tiempo y pierde algo de calor mientras guarda el agua.',
                    'Para comparar, mire los watts de la etiqueta y calcule las horas reales de uso. La calculadora de consumo hace la cuenta.',
                ],
            ],
        ],
        'faq' => [
            ['q' => '¿Qué llave térmica lleva una ducha eléctrica de 5.500 W?', 'a' => 'Toma 25 A en 220 V, por lo que se suele usar una de 32 A con un cable de sección acorde. Lo define el electricista según el recorrido y el tipo de instalación.'],
            ['q' => '¿Por qué la ducha eléctrica da descargas?', 'a' => 'En general falta la conexión a tierra o hay una fuga en la resistencia o en el cable. No la use hasta que la revise un electricista.'],
            ['q' => '¿Cómo gasto menos con la ducha eléctrica?', 'a' => 'Use la posición de menor potencia cuando no hace frío y acorte el baño. Reducir de 10 a 7 minutos baja el consumo un 30 %.'],
        ],
        'relatedService' => 'instalacion-electrica-residencial',
        'toolLink' => ['path' => '/herramientas/consumo-electrico/', 'label' => 'Calcule el consumo de su casa', 'text' => 'Compare la ducha con el aire, la heladera y el resto de sus equipos.'],
        'related' => ['disyuntor-diferencial-y-llave-termica', 'factura-ande-consulta-nis', 'senales-de-una-instalacion-electrica-peligrosa'],
        'sources' => [$pliego],
    ],

    'inversor-12v-a-220v' => [
        'path'            => '/guias/inversor-12v-a-220v/',
        'title'           => 'Inversor de 12V a 220V: para qué sirve y cuánto dura la batería',
        'navLabel'        => 'Inversor de 12V a 220V',
        'seoTitle'        => 'Inversor 12V a 220V: para qué sirve',
        'metaDescription' => 'Qué hace un inversor de 12V a 220V, qué puede conectar en el auto o en casa, cuánto dura la batería según los watts y cuándo pedir onda senoidal pura.',
        'lastReviewed'    => '2026-12-23',
        'hero' => [
            'eyebrow' => 'Energía de respaldo',
            'h1'      => 'Inversor de 12V a 220V: para qué sirve y cuánto dura la batería',
            'lead'    => 'Convierte la energía de una batería en corriente de enchufe. El límite casi nunca es el inversor: es la batería.',
        ],
        'intro' => [
            'Un inversor de corriente toma los 12 V de una batería y entrega 220 V. Sirve para usar equipos en el auto, en el campo o durante un corte de luz. Antes de comprar por los watts de la caja, conviene hacer dos cuentas.',
        ],
        'steps' => [],
        'sections' => [
            [
                'h2'    => 'Cuánto dura la batería según lo que conecte',
                'body'  => ['En 12 V las corrientes son muy altas. La tabla toma un inversor con 90 % de rendimiento y una batería de plomo de 12 V y 100 Ah, usando la mitad de su carga para no dañarla.'],
                'table' => [
                    'head' => ['Carga', 'Corriente que sale de la batería', 'Duración aproximada'],
                    'rows' => [
                        ['50 W (router y luces LED)', '5 A', '10 horas'],
                        ['150 W (televisor y luces)', '14 A', '3 horas y media'],
                        ['300 W (computadora y monitor)', '28 A', 'Menos de 2 horas'],
                        ['500 W', '46 A', 'Alrededor de 1 hora'],
                        ['1.000 W', '93 A', 'Menos de media hora'],
                    ],
                    'note' => 'Con cargas altas las baterías de plomo rinden todavía menos. Una de litio permite usar una parte mayor de su capacidad.',
                ],
            ],
            [
                'h2'   => 'Onda pura o modificada',
                'body' => [
                    'La onda modificada alcanza para cargadores, luces y equipos simples. Es más barata.',
                    'La onda senoidal pura es la indicada para motores y electrónica delicada: heladera, bomba, ventilador, equipos médicos o de audio. Con onda modificada pueden calentar, hacer ruido o fallar.',
                ],
            ],
            [
                'h2'   => 'El pico de arranque',
                'body' => [
                    'Una heladera puede pedir varias veces su potencia al arrancar. El inversor tiene que soportar ese pico además de la potencia continua. Mire los dos números: el continuo es el que importa para el uso normal.',
                ],
            ],
            [
                'h2'   => 'En el auto',
                'body' => [
                    'La toma de 12 V tiene un fusible y solo sirve para cargas chicas, como una notebook. Los inversores más grandes se conectan directo a la batería, con cable grueso, corto y con su propio fusible.',
                    'Con el motor apagado, cualquier carga descarga la batería de arranque. Puede quedarse sin poder encender el auto.',
                ],
            ],
            [
                'h2'   => 'En casa: lo que nunca hay que hacer',
                'body' => [
                    'No enchufe la salida del inversor en un tomacorriente para dar luz a la casa. Puede enviar tensión a la red y electrocutar a alguien, o destruir el inversor cuando vuelve la luz.',
                    'Conecte los equipos directo al inversor. Para alimentar circuitos de la casa hace falta una transferencia instalada por un electricista. Las baterías de plomo necesitan un lugar ventilado, lejos de llamas.',
                ],
            ],
        ],
        'faq' => [
            ['q' => '¿Qué es un inversor de voltaje?', 'a' => 'Es un equipo que convierte corriente continua, como la de una batería de 12 V, en corriente alterna de 220 V como la del enchufe.'],
            ['q' => '¿Un inversor de 3.000 W sirve para toda la casa?', 'a' => 'No con una sola batería. A plena carga pediría unos 280 A en 12 V. Para ese uso se arman sistemas de 24 o 48 V con un banco de baterías.'],
            ['q' => '¿Qué es un inversor híbrido?', 'a' => 'Es el que maneja paneles solares, baterías y la red de la ANDE en un mismo equipo. Se usa en instalaciones fijas, no en el auto.'],
            ['q' => '¿Inversor o UPS?', 'a' => 'La UPS ya trae batería y cambia sola en un instante, ideal para la computadora. El inversor con batería grande sirve para sostener horas.'],
        ],
        'relatedService' => 'baterias-respaldo',
        'toolLink' => ['path' => '/herramientas/que-ups-necesito/', 'label' => 'Calcule la batería que necesita', 'text' => 'Marque los equipos y los minutos de respaldo para estimar la potencia y la batería.'],
        'related' => ['como-elegir-un-generador', 'que-hacer-cuando-se-corta-la-luz', 'cuanto-cuesta-instalar-paneles-solares-en-paraguay'],
        'sources' => [],
    ],
];
