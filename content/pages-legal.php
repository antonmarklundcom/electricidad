<?php
/** Editorial review 2026-10-05. Scope for consultation, not an unverified offer. */
declare(strict_types=1);

$analytics = [
    'h2' => 'Medición y registros técnicos',
    'body' => [
        'Google Analytics y Google Ads solo se cargan si el sitio tiene configurados sus identificadores. El sitio puede guardar una cookie local de atribución de la primera visita con parámetros de campaña.',
        'El alojamiento puede registrar solicitudes técnicas, como dirección IP y páginas visitadas.',
    ],
];

/* Shown only while the form can send. Each line describes what enviar.php does. */
$openPrivacy = [
    [
        'h2' => 'Qué datos pide el formulario',
        'body' => [
            'Para responderle pedimos su nombre y un teléfono. El correo, el barrio, la ciudad, el tipo de inmueble y el mensaje son opcionales. No envíe documentos ni contraseñas.',
            'Con la consulta se guardan la página desde la que escribió, el sitio desde el que llegó y, si vino por un anuncio, los datos de esa campaña. Si usó una calculadora y eligió adjuntar el resultado, también se envía.',
        ],
    ],
    [
        'h2' => 'Quién recibe su consulta',
        'body' => [
            'La recibe ' . cfg('OPERATOR_NAME', '') . ', responsable de sus datos en este sitio. Los usa para responder su consulta y darle seguimiento.',
            'Las consultas se leen y se contestan en Responde (responde.com.py), el sistema de mensajes que usamos. El sitio guarda además una copia en un registro privado de su alojamiento, por si la entrega falla. Para frenar envíos automáticos guarda también un código derivado de su dirección IP.',
        ],
    ],
    [
        'h2' => 'Cuánto tiempo se guardan y cómo pedir que se borren',
        'body' => [
            'Los datos se conservan mientras sirvan para atender su consulta, o hasta que usted pida que los borremos.',
            'Para ver, corregir o borrar sus datos, envíe el formulario de contacto con el mismo teléfono y escriba «Mis datos» en el mensaje.',
        ],
    ],
    [
        'h2' => 'Calculadoras',
        'body' => [
            'Las calculadoras funcionan en su navegador. Si comparte un resultado por WhatsApp, usted elige a quién y confirma el envío en ese servicio.',
        ],
    ],
    $analytics,
];
if (contact_ready() && !form_only()) {
    $openPrivacy[] = [
        'h2' => 'WhatsApp',
        'body' => [
            'Los botones de WhatsApp abren un mensaje al número ' . site('whatsapp') . ' que usted puede editar antes de enviarlo. WhatsApp trata el mensaje según sus propias condiciones.',
        ],
    ];
}

return [
    '/privacidad/' => [
        'sections' => contact_ready() ? $openPrivacy : [
            [
                'h2' => 'Resumen de consulta y WhatsApp',
                'body' => [
                    'El resumen de consulta se genera en su navegador. No solicita nombre, teléfono, documentos ni dirección exacta, y no envía el contenido del resumen. El texto se pierde al recargar la página salvo que usted lo copie.',
                    'Las calculadoras funcionan en el navegador. Si elige compartir un resultado por WhatsApp, usted decide el destinatario y confirma el envío en ese servicio.',
                    'Los botones de contacto abren WhatsApp con el número +595 992 279599 y un texto que identifica electricidad.com.py, la página y el tema elegido. Abrir el enlace no envía el mensaje: usted puede editarlo y decide si lo envía. WhatsApp trata el mensaje según sus propias condiciones.',
                ],
            ],
            [
                'h2' => 'Formulario de solicitudes',
                'body' => [
                    'El envío de solicitudes por formulario está deshabilitado: este sitio no recibe ni guarda solicitudes por esa vía.',
                    'Si se habilita, esta política indicará antes quién recibe la consulta, qué datos se piden, por cuánto tiempo se conservan y cómo solicitar el acceso o la eliminación.',
                ],
            ],
            $analytics,
            [
                'h2' => 'Responsable de los datos',
                'body' => [
                    'Todavía no se publicó un responsable ni un canal de privacidad propio, y por eso el envío de solicitudes está deshabilitado. No ingrese datos personales en el resumen de preparación.',
                ],
            ],
        ],
    ],
    '/terminos/' => [
        'sections' => [
            [
                'h2' => 'Alcance del sitio',
                'body' => [
                    'Electricidad PY ofrece orientación, guías y calculadoras para preparar consultas. No hay una tienda, pagos, reservas, servicio de urgencias ni una red de prestadores confirmada.',
                    'Las páginas de servicio describen temas y alcances para consultar, no una oferta de ejecución. Las páginas por ciudad no acreditan cobertura.',
                ],
            ],
            [
                'h2' => 'Estimaciones y consultas',
                'body' => [
                    'Las calculadoras producen estimaciones a partir de los datos introducidos y de supuestos indicados. No confirman la idoneidad de equipos, el ahorro, el precio ni el dimensionamiento final.',
                    'Preparar o enviar una consulta no confirma una visita ni un contrato. Todo trabajo requiere acordar identidad del prestador, alcance, costo, fecha y condiciones.',
                ],
            ],
            [
                'h2' => 'Intervenciones eléctricas',
                'body' => [
                    'Las guías no son instrucciones para manipular una instalación energizada. No abra tableros ni manipule conductores o infraestructura de la ANDE para obtener información. Consulte a un profesional.',
                ],
            ],
            [
                'h2' => 'Financiación y mantenimiento',
                'body' => [
                    'No se ofrecen préstamos, cuotas, entidades financieras asociadas ni contratos de mantenimiento con condiciones confirmadas. La información de esas páginas sirve para preparar preguntas sobre una propuesta que exista y pueda verificarse.',
                ],
            ],
        ],
    ],
    '/precios/' => [
        'sections' => [
            [
                'h2' => 'Qué debe incluir una cotización',
                'body' => [
                    'Identificación del prestador, alcance del trabajo y exclusiones. Solicite materiales y mano de obra por separado, y aclare los costos de evaluación o traslado.',
                    'Confirme fecha, forma de pago y condiciones por escrito. No hay precios, garantías ni visitas sin cargo establecidos por Electricidad PY.',
                ],
            ],
            [
                'h2' => 'Una estimación no es un presupuesto',
                'body' => [
                    'Las calculadoras ayudan a ordenar el consumo y los equipos. La cotización requiere evaluar el caso; esta web no confirma una reserva ni cobra un trabajo.',
                ],
            ],
        ],
    ],
    '/profesionales/' => [
        'sections' => [
            [
                'h2' => 'Una futura recepción de consultas',
                'body' => [
                    'La propuesta del sitio contempla recibir consultas sobre electricidad y energía. Todavía no hay una red de prestadores, una tarifa por contactos ni un sistema de asignación confirmado.',
                    'El sitio no publica perfiles, matrículas ni promesas de trabajos. Las condiciones de una eventual colaboración deberán definirse antes de habilitar solicitudes.',
                ],
            ],
        ],
    ],
    '/electricista/' => [
        'sections' => [
            [
                'h2' => 'Pida el carnet de matrícula',
                'body' => [
                    'La ANDE matricula a los electricistas por categorías, de la A a la E. Para obtenerla rinden un examen que incluye el reglamento de baja tensión. La categoría A exige un título de ingeniero electricista, electrotécnico o electromecánico.',
                    'Quien aprueba recibe un carnet. Pídalo antes de contratar, sobre todo para un tablero, un aumento de carga o una obra nueva.',
                ],
            ],
            [
                'h2' => 'Cinco preguntas antes de contratar',
                'body' => [
                    '¿Está matriculado y en qué categoría? ¿La visita tiene costo y se descuenta del trabajo? ¿Quién compra los materiales y de qué marca son?',
                    '¿Qué garantía da y la pone por escrito? ¿Qué pasa si al abrir la pared aparece algo que no estaba previsto?',
                    'Con las respuestas compare dos o tres presupuestos por el mismo trabajo. El más barato suele dejar algo afuera.',
                ],
            ],
            [
                'h2' => 'Ubicaciones de referencia',
                'body' => [
                    'Las ciudades listadas ayudan a ubicar el tema de su consulta. No hay una red, agenda ni costos de traslado confirmados para estos lugares.',
                    'Antes de coordinar con un prestador, confirme si cubre su zona, el alcance y cualquier costo de evaluación o traslado.',
                ],
            ],
        ],
    ],
];
