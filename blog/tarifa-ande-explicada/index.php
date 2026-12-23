<?php
/**
 * /blog/tarifa-ande-explicada/ — content lives in content/blog.php (index
 * record) y en $sections/$faq/$toolLink/$sources aquí. Prices come from the ANDE's
 * published tariff; recheck them when the ANDE publishes a new version.
 */

require __DIR__ . '/../../lib/bootstrap.php';

$slug = 'tarifa-ande-explicada';

$sections = [
    [
        'h2'    => 'Precio del kWh residencial',
        'body'  => [
            'La tarifa para viviendas en baja tensión, categoría 142, tiene seis fajas. Los precios son sin IVA y salen del Pliego de Tarifas N° 21, en la versión de noviembre de 2024 que publica la ANDE.',
        ],
        'table' => [
            'head' => ['Consumo del mes', 'Precio por kWh, sin IVA'],
            'rows' => [
                ['0 a 50 kWh', 'G. 311,55'],
                ['51 a 150 kWh', 'G. 349,89'],
                ['151 a 300 kWh', 'G. 365,45'],
                ['301 a 500 kWh', 'G. 403,82'],
                ['501 a 1.000 kWh', 'G. 420,27'],
                ['Más de 1.000 kWh', 'G. 435,51'],
            ],
            'note' => 'Consultado el 23 de diciembre de 2026. Según la prensa, en noviembre de 2026 la ANDE anunció que no reajustará la tarifa durante un año.',
        ],
    ],
    [
        'h2'   => 'La ANDE no cobra por escalones',
        'body' => [
            'Mucha gente cree que los primeros 50 kWh se cobran a un precio, los siguientes a otro, y así. No es así. El pliego dice que todo el consumo del mes se factura a un solo precio: el de la faja en la que cae el total.',
            'Por eso el último kWh puede salir caro. Con 300 kWh, la energía cuesta G. 109.635. Con 301 kWh, todo pasa a G. 403,82 y la cuenta sube a G. 121.550. Son casi G. 12.000 más por un solo kWh.',
        ],
    ],
    [
        'h2'    => 'Cuánto se paga según el consumo',
        'body'  => ['Estos ejemplos muestran solo el cargo por energía, sin IVA ni alumbrado público.'],
        'table' => [
            'head' => ['Consumo', 'Cuenta', 'Cargo por energía'],
            'rows' => [
                ['100 kWh', '100 × 349,89', 'G. 34.989'],
                ['150 kWh', '150 × 349,89', 'G. 52.484'],
                ['300 kWh', '300 × 365,45', 'G. 109.635'],
                ['500 kWh', '500 × 403,82', 'G. 201.910'],
                ['800 kWh', '800 × 420,27', 'G. 336.216'],
            ],
        ],
    ],
    [
        'h2'   => 'Qué más aparece en la factura',
        'body' => [
            'Al cargo por energía se suman el IVA y el alumbrado público. El alumbrado se calcula por metro de frente del inmueble: G. 427,14 o G. 482,88 por metro, según la potencia de las lámparas de la calle.',
            'También hay un consumo mínimo. Si gasta muy poco, la ANDE factura igual entre 15 y 240 kWh, según la carga contratada. Una casa con carga de hasta 3 kW paga al menos 15 kWh.',
        ],
    ],
    [
        'h2'    => 'Tarifa social: quién paga menos',
        'body'  => [
            'La Ley 3480/2008 fija descuentos para hogares que cumplen sus requisitos y consumen hasta 300 kWh por mes. La conexión debe tener una llave limitadora de hasta 16 amperes. Se gestiona en la ANDE.',
        ],
        'table' => [
            'head' => ['Consumo del mes', 'Descuento sobre la tarifa'],
            'rows' => [
                ['0 a 100 kWh', '75 %'],
                ['101 a 200 kWh', '50 %'],
                ['201 a 300 kWh', '25 %'],
            ],
        ],
    ],
    [
        'h2'   => 'Cómo bajar de faja',
        'body' => [
            'Mire cuántos kWh gastó y cuánto le falta para la faja de abajo. Si está en 320, reducir 20 kWh abarata los otros 300. Una hora menos por día de aire acondicionado puede alcanzar.',
            'Los comercios y las industrias tienen otras categorías, con una tarifa única o con precios distintos según el horario. La categoría figura en su factura.',
            'Si piensa en paneles solares, calcule el ahorro con el precio de su faja actual y con el de la faja a la que pasaría.',
        ],
    ],
];

$faq = [
    [
        'q' => '¿Cuánto cuesta el kWh en Paraguay?',
        'a' => 'Para una vivienda, entre G. 311,55 y G. 435,51 sin IVA, según el consumo total del mes. Un hogar que gasta entre 151 y 300 kWh paga G. 365,45 por cada uno.',
    ],
    [
        'q' => '¿Por qué subió tanto mi factura si consumí casi lo mismo?',
        'a' => 'Puede haber pasado de faja. Al superar 150, 300 o 500 kWh, el precio más alto se aplica a todo el consumo del mes. Compare también cuántos días cubre cada factura.',
    ],
    [
        'q' => '¿Los precios de la tabla incluyen IVA?',
        'a' => 'No. El IVA se suma en la factura, junto con el alumbrado público y los otros conceptos.',
    ],
];

$toolLink = [
    [
        'path'  => '/guias/factura-ande-consulta-nis/',
        'label' => 'Consulte su factura con el NIS',
        'text'  => 'Dónde encontrar el número y qué canales oficiales de la ANDE usar.',
    ],
    [
        'path'  => '/herramientas/consumo-electrico/',
        'label' => 'Estime su consumo mensual',
        'text'  => 'Sume los artefactos de su casa y vea en qué faja cae.',
    ],
];

$sources = [
    ['label' => 'ANDE, Pliego de Tarifas N° 21, versión actualizada de noviembre de 2024 (PDF)', 'url' => 'https://www.ande.gov.py/docs/tarifas/Pliego%20de%20Tarifas%20Nro%2021%20-%20Version%20Actualizada%2027-11-2024.pdf'],
    ['label' => 'Ahendu: factura de la ANDE y anuncio de tarifa sin reajuste (noviembre de 2026)', 'url' => 'https://ahendu.com.py/economia/factura-ande'],
];

require ROOT_DIR . '/templates/article.php';
