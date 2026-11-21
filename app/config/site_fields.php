<?php
declare(strict_types=1);

/**
 * Campos editables de Configuración, agrupados.
 * clave => [etiqueta, tipo, reglas de validación, ayuda opcional]
 */
return [
    'Datos institucionales' => [
        'nombre_escuela' => ['Nombre de la escuela', 'text', 'required|max:150'],
        'lema'           => ['Lema o frase institucional', 'text', 'max:200'],
        'clave_cct'      => ['Clave del centro de trabajo (CCT)', 'text', 'max:30'],
        'turno'          => ['Turno', 'text', 'max:60'],
        'texto_inicio'   => ['Texto de presentación (página de inicio)', 'textarea', 'max:1500', 'Se muestra en la portada. Separa párrafos con una línea en blanco.'],
    ],
    'Contacto y dirección' => [
        'direccion'  => ['Calle y número', 'text', 'required|max:200'],
        'colonia'    => ['Barrio / colonia', 'text', 'max:100'],
        'localidad'  => ['Localidad', 'text', 'max:100'],
        'estado'     => ['Estado', 'text', 'max:60'],
        'pais'       => ['País', 'text', 'max:60'],
        'cp'         => ['Código postal', 'text', 'max:10'],
        'telefono'   => ['Teléfono', 'text', 'phone|max:20'],
        'correo'     => ['Correo electrónico', 'email', 'email|max:150'],
        'horario'    => ['Horario de atención', 'text', 'max:150'],
        'facebook'   => ['Facebook (URL completa)', 'text', 'url|max:255'],
    ],
    'Mapa' => [
        'mapa_lat'        => ['Latitud', 'text', 'required|num', 'Valor de referencia del municipio. Ajústalo a la ubicación exacta de la escuela.'],
        'mapa_lng'        => ['Longitud', 'text', 'required|num'],
        'mapa_zoom'       => ['Zoom del mapa (1 a 19)', 'text', 'required|int'],
        'mapa_referencia' => ['Referencia geográfica', 'textarea', 'max:500', 'Ej. “A una cuadra de…”. Se muestra junto al mapa.'],
    ],
    'Página Nosotros' => [
        'historia' => ['Historia de la institución', 'textarea', 'max:6000', 'Separa párrafos con una línea en blanco.'],
        'mision'   => ['Misión', 'textarea', 'max:2000'],
        'vision'   => ['Visión', 'textarea', 'max:2000'],
        'valores'  => ['Valores', 'textarea', 'max:2000', 'Escribe un valor por línea.'],
    ],
];
